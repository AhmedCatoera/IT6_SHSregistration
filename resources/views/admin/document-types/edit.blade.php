@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold">Edit document type</h1>

    <form method="POST" action="{{ route('admin.document-types.update', $documentType) }}" class="mt-6 max-w-xl space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-medium">Name *</label>
            <input name="name" value="{{ old('name', $documentType->name) }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Description</label>
            <textarea name="description" rows="2" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $documentType->description) }}</textarea>
        </div>
        <div>
            <label class="text-sm font-medium">Allowed formats *</label>
            <input name="allowed_format" value="{{ old('allowed_format', $documentType->allowed_format) }}" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Max file size (bytes) *</label>
            <input type="number" name="max_file_size" value="{{ old('max_file_size', $documentType->max_file_size) }}" required min="1024" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-medium">Required *</label>
            <select name="is_required" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                <option value="1" @selected(old('is_required', $documentType->is_required) == true)>Yes</option>
                <option value="0" @selected(old('is_required', $documentType->is_required) == false)>No</option>
            </select>
        </div>
        <div>
            <label class="text-sm font-medium">Active *</label>
            <select name="is_active" required class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                <option value="1" @selected(old('is_active', $documentType->is_active) == true)>Yes</option>
                <option value="0" @selected(old('is_active', $documentType->is_active) == false)>No</option>
            </select>
        </div>
        <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">Update</button>
    </form>
@endsection
