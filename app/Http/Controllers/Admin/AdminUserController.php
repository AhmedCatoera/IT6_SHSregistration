<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Employee;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = Account::query()->with(['person', 'employee'])->whereIn('role', ['admin', 'registrar']);

        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $users = $query->orderBy('account_id')->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('accounts', 'username')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'registrar'])],
        ]);

        DB::transaction(function () use ($data) {
            $person = Person::query()->create([
                'first_name' => $data['first_name'],
                'middle_name' => null,
                'last_name' => $data['last_name'],
                'suffix' => null,
                'birthdate' => now()->toDateString(),
                'gender' => 'Male',
                'contact_number' => null,
                'email' => $data['email'] ?? null,
                'address' => null,
                'status' => 'active',
            ]);

            Employee::query()->create([
                'person_id' => $person->person_id,
                'position' => $data['position'] ?? null,
                'date_hired' => now()->toDateString(),
            ]);

            Account::query()->create([
                'person_id' => $person->person_id,
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'status' => 'active',
            ]);
        });

        return redirect()->route('admin.users.index')->with('status', 'Employee account created.');
    }

    public function edit(Account $user): View
    {
        abort_unless(in_array($user->role, ['admin', 'registrar'], true), 404);
        $user->load('person', 'employee');

        return view('admin.users.edit', ['account' => $user]);
    }

    public function update(Request $request, Account $user): RedirectResponse
    {
        abort_unless(in_array($user->role, ['admin', 'registrar'], true), 404);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('accounts', 'username')->ignore($user->account_id, 'account_id')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'registrar'])],
            'status' => ['required', Rule::in(['active', 'disabled'])],
        ]);

        $authId = auth()->id();

        if ((int) $user->account_id === (int) $authId && ($data['role'] !== $user->role || $data['status'] !== $user->status)) {
            throw ValidationException::withMessages(['role' => 'You cannot change your own role or status.']);
        }

        if ($user->role === 'admin' && $user->status === 'active'
            && ($data['role'] !== 'admin' || $data['status'] !== 'active')) {
            $others = Account::query()->where('role', 'admin')->where('status', 'active')->where('account_id', '<>', $user->account_id)->count();
            if ($others === 0) {
                throw ValidationException::withMessages(['role' => 'Cannot remove the last active administrator.']);
            }
        }

        DB::transaction(function () use ($user, $data) {
            $user->person->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'] ?? null,
            ]);

            if ($user->employee) {
                $user->employee->update([
                    'position' => $data['position'] ?? null,
                ]);
            }

            $user->username = $data['username'];
            $user->role = $data['role'];
            $user->status = $data['status'];
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();
        });

        return redirect()->route('admin.users.index')->with('status', 'Employee updated.');
    }

    public function destroy(Account $user): RedirectResponse
    {
        abort_unless(in_array($user->role, ['admin', 'registrar'], true), 404);

        if ((int) $user->account_id === (int) auth()->id()) {
            throw ValidationException::withMessages(['account' => 'You cannot delete your own account.']);
        }

        if ($user->role === 'admin' && $user->status === 'active') {
            $others = Account::query()->where('role', 'admin')->where('status', 'active')->where('account_id', '<>', $user->account_id)->count();
            if ($others === 0) {
                throw ValidationException::withMessages(['account' => 'Cannot delete the last active administrator.']);
            }
        }

        $person = $user->person;
        abort_if(! $person, 404);

        DB::transaction(function () use ($person) {
            $person->delete();
        });

        return redirect()->route('admin.users.index')->with('status', 'Employee removed.');
    }
}
