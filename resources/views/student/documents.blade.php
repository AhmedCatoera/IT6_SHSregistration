@extends('layouts.app')

@section('pageTitle', 'Documents')

@section('content')
    <x-page-header
        title="Documents"
        subtitle="View requirements, see registrar remarks, and upload replacements when a document is marked for resubmission."
    />

    @if(!$registration)
        <x-empty-state title="No active registration" description="You need an active registration to manage documents." />
    @else
        <x-alert variant="info" class="mb-6">
            School year <strong>{{ $registration->sy_year_start }}–{{ $registration->sy_year_end }}</strong> — status:
            @php
                $regTone = match ($registration->status) {
                    'pending' => 'pending',
                    'for_revision' => 'for_revision',
                    'approved' => 'approved',
                    'rejected' => 'rejected',
                    default => 'neutral',
                };
            @endphp
            <x-badge :tone="$regTone">{{ str_replace('_', ' ', $registration->status) }}</x-badge>
        </x-alert>

        <div class="space-y-4">
            @foreach($documents as $d)
                @php
                    $vs = $d->validation_status ?? 'pending';
                    $tone = match ($vs) {
                        'approved' => 'approved',
                        'rejected' => 'rejected',
                        'resubmit' => 'resubmit',
                        default => 'pending',
                    };
                    $hint = $documentTypeHints[$d->document_type_id] ?? null;
                @endphp
                <x-card class="!p-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base font-semibold text-slate-900">{{ $d->document_type_name }}</h2>
                                <x-badge :tone="$tone">{{ str_replace('_', ' ', $vs) }}</x-badge>
                                @if($d->version_no)
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">v{{ $d->version_no }}</span>
                                @endif
                            </div>
                            @if($hint)
                                <p class="mt-2 text-xs text-slate-500">Allowed: {{ $hint->allowed_format }} — max {{ number_format($hint->max_file_size / 1024 / 1024, 1) }} MB @if($hint->is_required)<span class="font-semibold text-amber-700">(required)</span>@endif</p>
                            @endif
                            @if($d->remarks)
                                <p class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-900 ring-1 ring-amber-100"><span class="font-semibold">Registrar remarks:</span> {{ $d->remarks }}</p>
                            @endif
                            @if($d->file_path)
                                <x-button href="{{ route('student.documents.view', $d->document_id) }}" variant="link" size="sm" class="mt-2 !px-0" target="_blank">{{ __('View current file') }}</x-button>
                            @endif
                        </div>
                        @if($vs === 'resubmit')
                            <div class="w-full max-w-sm shrink-0 space-y-2">
                                <x-confirm-modal
                                    title="{{ __('Replace this document?') }}"
                                    message="{{ __('Your new file becomes the active version and validation resets to pending.') }}"
                                    :action="route('student.documents.resubmit', $d->document_id)"
                                    enctype="multipart/form-data"
                                    confirmVariant="primary">
                                    <x-button type="button" variant="primary" size="sm" class="w-full">{{ __('Upload replacement…') }}</x-button>
                                    <x-slot:fields>
                                        <div>
                                            <label class="text-xs font-medium text-slate-600">{{ __('Replacement file') }} *</label>
                                            <input type="file" name="file" required class="mt-1 block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700">
                                        </div>
                                    </x-slot:fields>
                                </x-confirm-modal>
                            </div>
                        @endif
                    </div>
                </x-card>
            @endforeach
        </div>
    @endif
@endsection
