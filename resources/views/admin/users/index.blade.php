@extends('layouts.app')

@section('pageTitle', __('Employees'))

@section('content')
    <x-page-header title="{{ __('Employees') }}" subtitle="{{ __('Registrar and admin accounts.') }}">
        <x-slot:actions>
            <x-button href="{{ route('admin.users.create') }}" variant="primary" size="sm">{{ __('Add employee') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET"
          class="mb-6 flex flex-wrap gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
          @change="$event.currentTarget.requestSubmit()">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Role') }}</label>
            <select name="role" class="mt-1 rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">{{ __('All roles') }}</option>
                <option value="admin" @selected(request('role') === 'admin')>{{ __('Admin') }}</option>
                <option value="registrar" @selected(request('role') === 'registrar')>{{ __('Registrar') }}</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Status') }}</label>
            <select name="status" class="mt-1 rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">{{ __('All statuses') }}</option>
                <option value="active" @selected(request('status') === 'active')>{{ __('Active') }}</option>
                <option value="disabled" @selected(request('status') === 'disabled')>{{ __('Disabled') }}</option>
            </select>
        </div>
    </form>

    <x-card class="!overflow-hidden !p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2">{{ __('Name') }}</th>
                        <th class="px-4 py-2">{{ __('Username') }}</th>
                        <th class="px-4 py-2">{{ __('Role') }}</th>
                        <th class="px-4 py-2">{{ __('Status') }}</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr>
                            <td class="px-4 py-2 font-medium text-slate-900">{{ $u->person->first_name }} {{ $u->person->last_name }}</td>
                            <td class="px-4 py-2 text-slate-600">{{ $u->username }}</td>
                            <td class="px-4 py-2"><x-badge tone="neutral">{{ $u->role }}</x-badge></td>
                            <td class="px-4 py-2">
                                <x-badge :tone="$u->status === 'active' ? 'active' : 'disabled'">{{ $u->status }}</x-badge>
                            </td>
                            <td class="px-4 py-2 text-right">
                                <x-button href="{{ route('admin.users.edit', $u) }}" variant="link" size="sm">{{ __('Edit') }}</x-button>
                                <x-confirm-modal title="{{ __('Delete employee?') }}" message="{{ __('Removes person record and linked account.') }}" :action="route('admin.users.destroy', $u)" method="DELETE">
                                    <x-button type="button" variant="link" size="sm" class="!text-red-600">{{ __('Delete') }}</x-button>
                                </x-confirm-modal>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
