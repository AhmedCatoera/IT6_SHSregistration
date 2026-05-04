@extends('layouts.app')

@section('pageTitle', 'My registration')

@section('content')
    <x-page-header title="My registration" subtitle="Track your current school year enrollment and document feedback." />

    <div class="space-y-6">
        @if($carriedFromLabel)
            <x-alert variant="info">
                <strong>Carried-over documents.</strong> Files from your previous school year ({{ $carriedFromLabel }}) were copied forward for this registration.
            </x-alert>
        @endif

        @if(!$registration)
            <x-empty-state title="No active registration" description="When you complete a registration, your status and documents will appear here." />
        @else
            @php
                $statusTone = match ($registration->status) {
                    'pending' => 'pending',
                    'for_revision' => 'for_revision',
                    'approved' => 'approved',
                    'rejected' => 'rejected',
                    default => 'neutral',
                };
                $step = match ($registration->status) {
                    'approved', 'rejected' => 3,
                    'for_revision' => 2,
                    default => 1,
                };
            @endphp
            <x-card>
                <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Current school year</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">{{ $registration->sy_year_start }}–{{ $registration->sy_year_end }}</p>
                        <dl class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                            <div><span class="text-slate-500">Grade:</span> <span class="font-medium">{{ $registration->grade_level }}</span></div>
                            <div><span class="text-slate-500">Track / Strand:</span> <span class="font-medium">{{ $registration->track }} / {{ $registration->strand }}</span></div>
                            <div><span class="text-slate-500">Type:</span> <span class="font-medium capitalize">{{ $registration->student_type }}</span></div>
                            <div class="flex items-center gap-2">
                                <span class="text-slate-500">Status:</span>
                                <x-badge :tone="$statusTone">{{ str_replace('_', ' ', $registration->status) }}</x-badge>
                            </div>
                        </dl>
                    </div>
                    <div class="w-full max-w-md rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Progress</p>
                        <ol class="mt-3 space-y-3">
                            @foreach ([1 => 'Submitted', 2 => 'Under review', 3 => 'Decision'] as $n => $label)
                                <li class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $step >= $n ? 'bg-brand-600 text-white' : 'bg-slate-200 text-slate-500' }}">{{ $n }}</span>
                                    <span class="text-sm font-medium {{ $step >= $n ? 'text-slate-900' : 'text-slate-500' }}">{{ $label }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                @if($registration->status === 'approved' && (int) $registration->grade_level < 12)
                    <div class="mt-8 border-t border-slate-100 pt-6">
                        <p class="text-sm font-semibold text-slate-800">Next school year</p>
                        <p class="mt-1 text-sm text-slate-600">Let the registrar know you intend to continue to the next grade level.</p>
                        <x-confirm-modal
                            class="mt-4"
                            title="{{ __('Record intent to progress?') }}"
                            message="{{ __('The registrar will see this on your registration. You can only indicate this once per active registration context.') }}"
                            :action="route('student.intent-progress')"
                            method="POST"
                            confirmVariant="primary"
                        >
                            <x-button type="button" variant="primary">{{ __('Intent to progress') }}</x-button>
                        </x-confirm-modal>
                    </div>
                @endif
            </x-card>

            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-slate-900">Documents</h2>
                    <x-button href="{{ route('student.documents.index') }}" variant="secondary" size="sm">{{ __('Manage documents') }}</x-button>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="py-2 pr-4">Type</th>
                                <th class="py-2 pr-4">Validation</th>
                                <th class="py-2 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($documents as $d)
                                @php
                                    $vs = $d->validation_status ?? 'pending';
                                    $tone = match ($vs) {
                                        'approved' => 'approved',
                                        'rejected' => 'rejected',
                                        'resubmit' => 'resubmit',
                                        default => 'pending',
                                    };
                                @endphp
                                <tr>
                                    <td class="py-3 pr-4 font-medium text-slate-800">{{ $d->document_type_name }}</td>
                                    <td class="py-3 pr-4"><x-badge :tone="$tone">{{ str_replace('_', ' ', $vs) }}</x-badge></td>
                                    <td class="py-3 text-right">
                                        @if($vs === 'resubmit')
                                            <x-button href="{{ route('student.documents.index') }}" variant="link" size="sm">{{ __('Resubmit') }}</x-button>
                                        @elseif($d->file_path)
                                            <x-button href="{{ route('student.documents.view', $d->document_id) }}" variant="link" size="sm" target="_blank">{{ __('View') }}</x-button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-6 text-slate-500">No document rows yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        @endif
    </div>
@endsection
