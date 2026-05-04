@extends('layouts.app')

@section('content')
    <div class="flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold">Edit employee</h1>
        @if((int) $account->account_id === (int) auth()->id())
            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200" title="{{ __('You cannot change your own role or status from this screen.') }}">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                {{ __('Self-edit locked') }}
            </span>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.users.update', $account) }}" class="mt-6 max-w-xl space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-medium">First name *</label>
            <input name="first_name" value="{{ old('first_name', $account->person->first_name) }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Last name *</label>
            <input name="last_name" value="{{ old('last_name', $account->person->last_name) }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email', $account->person->email) }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Position</label>
            <input name="position" value="{{ old('position', $account->employee?->position) }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Username *</label>
            <input name="username" value="{{ old('username', $account->username) }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">New password</label>
            <input type="password" name="password" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Confirm password</label>
            <input type="password" name="password_confirmation" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Role *</label>
            <select name="role" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2"
                    @if((int)$account->account_id === (int)auth()->id()) disabled @endif>
                <option value="registrar" @selected(old('role', $account->role)==='registrar')>Registrar</option>
                <option value="admin" @selected(old('role', $account->role)==='admin')>Admin</option>
            </select>
            @if((int)$account->account_id === (int)auth()->id())
                <input type="hidden" name="role" value="{{ $account->role }}">
            @endif
        </div>
        <div>
            <label class="text-sm font-medium">Status *</label>
            <select name="status" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2"
                    @if((int)$account->account_id === (int)auth()->id()) disabled @endif>
                <option value="active" @selected(old('status', $account->status)==='active')>Active</option>
                <option value="disabled" @selected(old('status', $account->status)==='disabled')>Disabled</option>
            </select>
            @if((int)$account->account_id === (int)auth()->id())
                <input type="hidden" name="status" value="{{ $account->status }}">
            @endif
        </div>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Update</button>
    </form>
@endsection
