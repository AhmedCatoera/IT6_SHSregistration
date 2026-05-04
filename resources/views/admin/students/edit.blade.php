@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold">Edit student</h1>

    <form method="POST" action="{{ route('admin.students.update', $student) }}" class="mt-6 max-w-xl space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="text-sm font-medium">First name *</label>
                <input name="first_name" value="{{ old('first_name', $student->person->first_name) }}" required class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">Middle name</label>
                <input name="middle_name" value="{{ old('middle_name', $student->person->middle_name) }}" class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">Last name *</label>
                <input name="last_name" value="{{ old('last_name', $student->person->last_name) }}" required class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">Suffix</label>
                <input name="suffix" value="{{ old('suffix', $student->person->suffix) }}" class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">Birthdate *</label>
                <input type="date" name="birthdate" value="{{ old('birthdate', $student->person->birthdate?->format('Y-m-d')) }}" required class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">Gender *</label>
                <input name="gender" value="{{ old('gender', $student->person->gender) }}" required class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">LRN *</label>
                <input name="lrn" value="{{ old('lrn', $student->lrn) }}" required class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="text-sm font-medium">Contact</label>
                <input name="contact_number" value="{{ old('contact_number', $student->person->contact_number) }}" class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $student->person->email) }}" class="mt-1 w-full rounded border px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">Address</label>
                <textarea name="address" rows="2" class="mt-1 w-full rounded border px-3 py-2">{{ old('address', $student->person->address) }}</textarea>
            </div>
        </div>

        @if($registration && !$lockAcademic)
            <div class="border-t border-slate-200 pt-4">
                <p class="text-sm font-medium text-slate-700">Active registration (academic)</p>
                <div class="mt-2 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm">Track *</label>
                        <select name="track" required class="mt-1 w-full rounded border px-3 py-2">
                            @foreach(config('shs.tracks') as $t)
                                <option value="{{ $t }}" @selected(old('track', $registration->track) === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm">Strand *</label>
                        <select name="strand" required class="mt-1 w-full rounded border px-3 py-2">
                            @foreach(config('shs.strands') as $s)
                                <option value="{{ $s }}" @selected(old('strand', $registration->strand) === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        @elseif($lockAcademic)
            <p class="text-sm text-amber-800">Track/strand cannot be changed for Grade 12 returning students.</p>
        @endif

        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Save</button>
    </form>
@endsection
