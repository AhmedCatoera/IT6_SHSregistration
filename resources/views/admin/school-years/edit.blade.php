@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold">Edit school year</h1>

    <form method="POST" action="{{ route('admin.school-years.update', $schoolYear) }}" class="mt-6 max-w-xl space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="text-sm font-medium">Year start *</label>
                <input type="number" name="year_start" value="{{ old('year_start', $schoolYear->year_start) }}" required min="2000" max="2100" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">Year end *</label>
                <input type="number" name="year_end" value="{{ old('year_end', $schoolYear->year_end) }}" required min="2000" max="2100" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div>
            <label class="text-sm font-medium">Registration start *</label>
            <input type="datetime-local" name="registration_start" value="{{ old('registration_start', $schoolYear->registration_start?->format('Y-m-d\TH:i')) }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Registration end *</label>
            <input type="datetime-local" name="registration_end" value="{{ old('registration_end', $schoolYear->registration_end?->format('Y-m-d\TH:i')) }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Active *</label>
            <select name="is_active" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                <option value="1" @selected(old('is_active', $schoolYear->is_active) == true)>Yes</option>
                <option value="0" @selected(old('is_active', $schoolYear->is_active) == false)>No</option>
            </select>
        </div>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Update</button>
    </form>
@endsection
