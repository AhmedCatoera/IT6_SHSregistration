@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold">New employee</h1>

    <form method="POST" action="{{ route('admin.users.store') }}" class="mt-6 max-w-xl space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label class="text-sm font-medium">First name *</label>
            <input name="first_name" value="{{ old('first_name') }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Last name *</label>
            <input name="last_name" value="{{ old('last_name') }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Position</label>
            <input name="position" value="{{ old('position') }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Username *</label>
            <input name="username" value="{{ old('username') }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Password *</label>
            <input type="password" name="password" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Confirm password *</label>
            <input type="password" name="password_confirmation" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Role *</label>
            <select name="role" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                <option value="registrar" @selected(old('role')==='registrar')>Registrar</option>
                <option value="admin" @selected(old('role')==='admin')>Admin</option>
            </select>
        </div>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Save</button>
    </form>
@endsection
