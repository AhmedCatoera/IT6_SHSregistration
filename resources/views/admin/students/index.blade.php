@extends('layouts.app')

@section('pageTitle', __('Students'))

@section('content')
    <x-page-header title="{{ __('Students') }}" subtitle="{{ __('Search and maintain student records.') }}" />

    <form method="GET"
          class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
          x-data
          @change="$event.currentTarget.requestSubmit()"
          @input.debounce.400ms="$event.currentTarget.requestSubmit()">
        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Search') }}</label>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Name, email, LRN…') }}"
               class="mt-1 w-full max-w-lg rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
    </form>

    <x-card class="!overflow-hidden !p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2">{{ __('Name') }}</th>
                        <th class="px-4 py-2">{{ __('LRN') }}</th>
                        <th class="px-4 py-2">{{ __('Email') }}</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($students as $s)
                        <tr>
                            <td class="px-4 py-2 font-medium text-slate-900">{{ $s->person->first_name }} {{ $s->person->last_name }}</td>
                            <td class="px-4 py-2 text-slate-600">{{ $s->lrn }}</td>
                            <td class="px-4 py-2 text-slate-600">{{ $s->person->email }}</td>
                            <td class="px-4 py-2 text-right">
                                <x-button href="{{ route('admin.students.edit', $s) }}" variant="link" size="sm">{{ __('Edit') }}</x-button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-4">{{ $students->links() }}</div>
@endsection
