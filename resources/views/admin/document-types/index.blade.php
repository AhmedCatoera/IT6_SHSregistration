@extends('layouts.app')

@section('pageTitle', __('Document types'))

@section('content')
    <x-page-header title="{{ __('Document types') }}" subtitle="{{ __('Formats, size limits, and whether each document is required.') }}">
        <x-slot:actions>
            <x-button href="{{ route('admin.document-types.create') }}" variant="primary" size="sm">{{ __('Add type') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card class="!overflow-hidden !p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2">{{ __('Name') }}</th>
                        <th class="px-4 py-2">{{ __('Formats') }}</th>
                        <th class="px-4 py-2">{{ __('Max size') }}</th>
                        <th class="px-4 py-2">{{ __('Required') }}</th>
                        <th class="px-4 py-2">{{ __('Active') }}</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($documentTypes as $dt)
                        <tr>
                            <td class="px-4 py-2 font-medium text-slate-900">{{ $dt->name }}</td>
                            <td class="px-4 py-2 text-slate-600">{{ $dt->allowed_format }}</td>
                            <td class="px-4 py-2 text-slate-600">{{ number_format($dt->max_file_size) }} B</td>
                            <td class="px-4 py-2">{{ $dt->is_required ? __('Yes') : __('No') }}</td>
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('admin.document-types.toggle', $dt) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    <label class="relative inline-flex cursor-pointer items-center gap-2">
                                        <input type="checkbox"
                                               id="dt-toggle-{{ $dt->document_type_id }}"
                                               class="peer sr-only"
                                               onchange="this.form.requestSubmit()"
                                               @checked($dt->is_active)>
                                        <span class="relative h-6 w-11 shrink-0 rounded-full bg-slate-200 transition peer-checked:bg-brand-600 after:pointer-events-none after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"
                                              aria-hidden="true"></span>
                                        <span class="text-xs font-medium text-slate-600">{{ $dt->is_active ? __('Active') : __('Inactive') }}</span>
                                    </label>
                                </form>
                            </td>
                            <td class="px-4 py-2 text-right whitespace-nowrap">
                                <x-button href="{{ route('admin.document-types.edit', $dt) }}" variant="link" size="sm">{{ __('Edit') }}</x-button>
                                <x-confirm-modal title="{{ __('Delete document type?') }}" message="{{ __('This cannot be undone if documents reference it.') }}" :action="route('admin.document-types.destroy', $dt)" method="DELETE">
                                    <x-button type="button" variant="link" size="sm" class="!text-red-600">{{ __('Delete') }}</x-button>
                                </x-confirm-modal>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-4">{{ $documentTypes->links() }}</div>
@endsection
