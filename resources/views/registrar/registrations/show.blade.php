@extends('layouts.app')

@section('pageTitle', 'Registration #'.$registration->registration_id)

@section('content')
    <div class="mb-4">
        <x-button href="{{ route('registrar.registrations.index', request()->query()) }}" variant="ghost" size="sm" class="!px-0">&larr; {{ __('Back to list') }}</x-button>
    </div>

    @if($carriedFromLabel)
        <x-alert variant="info" class="mb-4">
            <strong>Documents carried over</strong> from school year {{ $carriedFromLabel }}. Student files were copied to this new registration — no resubmission required for carry-over.
        </x-alert>
    @endif

    @if($intentToProgress)
        <x-alert variant="warning" class="mb-4">
            This student has <strong>indicated intent to progress</strong> to the next school year.
        </x-alert>
    @endif

    <div x-data="{ viewerOpen: false, viewerUrl: '', openViewer(url) { this.viewerUrl = url; this.viewerOpen = true; }, closeViewer() { this.viewerOpen = false; this.viewerUrl = ''; } }">
        @if($summary)
            <x-tabs default="overview">
                <x-slot:tabs>
                    <button type="button" @click="tab = 'overview'"
                            class="rounded-t-lg px-4 py-2 text-sm font-semibold transition"
                            :class="tab === 'overview' ? 'border-b-2 border-brand-600 text-brand-700' : 'text-slate-500 hover:text-slate-800'">Overview</button>
                    <button type="button" @click="tab = 'documents'"
                            class="rounded-t-lg px-4 py-2 text-sm font-semibold transition"
                            :class="tab === 'documents' ? 'border-b-2 border-brand-600 text-brand-700' : 'text-slate-500 hover:text-slate-800'">Documents</button>
                    <button type="button" @click="tab = 'activity'"
                            class="rounded-t-lg px-4 py-2 text-sm font-semibold transition"
                            :class="tab === 'activity' ? 'border-b-2 border-brand-600 text-brand-700' : 'text-slate-500 hover:text-slate-800'">Activity</button>
                </x-slot:tabs>
                <x-slot:panels>
                    <div x-show="tab === 'overview'" x-cloak>
                        <x-card>
                            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                                <div>
                                    <h1 class="text-2xl font-bold text-slate-900">{{ $summary->student_name }}</h1>
                                    @php
                                        $st = match ($summary->status) {
                                            'pending' => 'pending',
                                            'for_revision' => 'for_revision',
                                            'approved' => 'approved',
                                            'rejected' => 'rejected',
                                            default => 'neutral',
                                        };
                                    @endphp
                                    <div class="mt-2"><x-badge :tone="$st">{{ str_replace('_', ' ', $summary->status) }}</x-badge></div>
                                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                                        <div><span class="text-slate-500">LRN:</span> <span class="font-medium">{{ $summary->lrn }}</span></div>
                                        <div><span class="text-slate-500">Email:</span> <span class="font-medium">{{ $summary->email ?? '—' }}</span></div>
                                        <div><span class="text-slate-500">Contact:</span> <span class="font-medium">{{ $summary->contact_number ?? '—' }}</span></div>
                                        <div><span class="text-slate-500">SY:</span> <span class="font-medium">{{ $summary->sy_year_start }}–{{ $summary->sy_year_end }}</span></div>
                                        <div class="sm:col-span-2"><span class="text-slate-500">Grade / Track / Strand:</span> <span class="font-medium">{{ $summary->grade_level }} / {{ $summary->track }} / {{ $summary->strand }}</span></div>
                                    </dl>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <x-button href="{{ route('registrar.registrations.export', $registration) }}" variant="secondary" size="sm">{{ __('Export PDF') }}</x-button>

                                    @if($registration->is_active && ! in_array($summary->status, ['approved','rejected'], true))
                                        <x-confirm-modal title="{{ __('Approve entire registration?') }}" message="{{ __('This will cascade-approve all documents via the stored procedure.') }}" :action="route('registrar.registrations.approve', $registration)" confirmVariant="success">
                                            <x-button type="button" variant="primary" size="sm" class="!bg-emerald-600 hover:!bg-emerald-700">{{ __('Approve') }}</x-button>
                                        </x-confirm-modal>
                                        <x-confirm-modal title="{{ __('Reject registration?') }}" message="{{ __('This will reject the registration and close review.') }}" :action="route('registrar.registrations.reject', $registration)">
                                            <x-button type="button" variant="danger" size="sm">{{ __('Reject') }}</x-button>
                                        </x-confirm-modal>
                                        <x-confirm-modal title="{{ __('Request revision?') }}" message="{{ __('Flags all documents for revision where applicable.') }}" :action="route('registrar.registrations.revision', $registration)" confirmVariant="primary">
                                            <x-button type="button" variant="secondary" size="sm">{{ __('Request revision') }}</x-button>
                                        </x-confirm-modal>
                                    @endif

                                    @if($summary->status === 'approved' && $registration->grade_level < 12)
                                        <x-confirm-modal title="{{ __('Confirm progression?') }}" message="{{ __('Creates the next school year registration and carries documents forward.') }}" :action="route('registrar.registrations.progress', $registration)" confirmVariant="primary">
                                            <x-button type="button" variant="primary" size="sm">{{ __('Confirm progression') }}</x-button>
                                        </x-confirm-modal>
                                    @endif

                                    @if($registration->is_active)
                                        <x-confirm-modal title="{{ __('Archive registration?') }}" :action="route('registrar.registrations.archive', $registration)">
                                            <x-button type="button" variant="secondary" size="sm">{{ __('Archive') }}</x-button>
                                        </x-confirm-modal>
                                    @else
                                        <x-confirm-modal title="{{ __('Restore registration?') }}" :action="route('registrar.registrations.restore', $registration)" confirmVariant="primary">
                                            <x-button type="button" variant="secondary" size="sm">{{ __('Restore') }}</x-button>
                                        </x-confirm-modal>
                                    @endif
                                </div>
                            </div>
                        </x-card>

                        <x-card class="mt-6">
                            <h2 class="text-lg font-semibold text-slate-900">Student profile</h2>
                            @php $p = $registration->student->person; @endphp
                            <dl class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                                <div><span class="text-slate-500">Birthdate:</span> {{ $p->birthdate?->format('M j, Y') }}</div>
                                <div><span class="text-slate-500">Gender:</span> {{ $p->gender }}</div>
                                <div class="sm:col-span-2"><span class="text-slate-500">Address:</span> {{ $p->address ?? '—' }}</div>
                            </dl>
                        </x-card>

                        <x-card class="mt-6">
                            <h2 class="text-lg font-semibold text-slate-900">Guardians</h2>
                            <ul class="mt-4 divide-y divide-slate-100">
                                @forelse($registration->student->guardians as $g)
                                    @php $gp = $g->person; @endphp
                                    <li class="py-3">
                                        <p class="font-medium text-slate-900">{{ $gp->first_name }} {{ $gp->last_name }}</p>
                                        <p class="text-sm text-slate-600">{{ $g->relationship ?? 'Guardian' }} @if($g->occupation) — {{ $g->occupation }} @endif</p>
                                        <p class="text-xs text-slate-500">{{ $gp->email }} · {{ $gp->contact_number }}</p>
                                    </li>
                                @empty
                                    <li class="py-4 text-sm text-slate-500">No guardian records linked.</li>
                                @endforelse
                            </ul>
                        </x-card>
                    </div>

                    <div x-show="tab === 'documents'" x-cloak>
                        <x-card>
                            <h2 class="text-lg font-semibold text-slate-900">Document review</h2>
                            <div class="mt-6 space-y-8">
                                @foreach($documents as $doc)
                                    <div class="border-b border-slate-100 pb-8 last:border-0 last:pb-0">
                                        <div class="flex flex-col gap-4 lg:flex-row lg:justify-between">
                                            <div>
                                                <p class="font-semibold text-slate-900">{{ $doc->document_type_name }}</p>
                                                @php $vs = $doc->validation_status ?? 'pending'; $tone = match($vs){'approved'=>'approved','rejected'=>'rejected','resubmit'=>'resubmit',default=>'pending'}; @endphp
                                                <p class="mt-1 text-sm text-slate-600">Status: <x-badge :tone="$tone">{{ str_replace('_',' ', $vs) }}</x-badge></p>
                                                @if($doc->remarks)<p class="mt-2 text-sm text-slate-700"><span class="font-medium">Remarks:</span> {{ $doc->remarks }}</p>@endif
                                                @if($doc->file_path)
                                                    <x-button type="button" variant="link" size="sm" class="mt-2 !px-0" @click="openViewer('{{ route('registrar.documents.view', $doc->document_id) }}')">
                                                        {{ __('View in modal') }}</x-button>
                                                    <x-button href="{{ route('registrar.documents.view', $doc->document_id) }}" variant="ghost" size="sm" class="!px-0" target="_blank">{{ __('Open in new tab') }}</x-button>
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('registrar.documents.validate', $doc->document_id) }}" class="grid w-full max-w-sm gap-2 text-sm">
                                                @csrf
                                                <label class="text-xs font-medium text-slate-600">Validation</label>
                                                <select name="status" class="rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                                                    <option value="approved">Approved</option>
                                                    <option value="rejected">Rejected</option>
                                                    <option value="resubmit">Resubmit</option>
                                                </select>
                                                <textarea name="remarks" rows="2" placeholder="Remarks" class="rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500"></textarea>
                                                <x-button type="submit" variant="primary" size="sm">{{ __('Save validation') }}</x-button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </x-card>
                    </div>

                    <div x-show="tab === 'activity'" x-cloak>
                        <x-card class="!overflow-hidden !p-0">
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm">
                                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                                        <tr>
                                            <th class="px-4 py-2">When</th>
                                            <th class="px-4 py-2">Document</th>
                                            <th class="px-4 py-2">Status</th>
                                            <th class="px-4 py-2">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse($activity as $row)
                                            @php
                                                $actTone = match ($row->status) {
                                                    'approved' => 'approved',
                                                    'rejected' => 'rejected',
                                                    'resubmit' => 'resubmit',
                                                    default => 'pending',
                                                };
                                            @endphp
                                            <tr>
                                                <td class="px-4 py-2 text-slate-600">{{ $row->created_at }}</td>
                                                <td class="px-4 py-2 font-medium">{{ $row->document_type_name }}</td>
                                                <td class="px-4 py-2"><x-badge :tone="$actTone">{{ $row->status }}</x-badge></td>
                                                <td class="px-4 py-2 text-slate-600">{{ $row->remarks ?? '—' }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No validation history yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </x-card>
                    </div>
                </x-slot:panels>
            </x-tabs>
        @endif

        <div x-show="viewerOpen" x-transition class="fixed inset-0 z-[70] flex flex-col bg-slate-900/60 p-4 backdrop-blur-sm" x-cloak @keydown.escape.window="closeViewer()">
            <div class="mb-2 flex justify-end">
                <button type="button" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow" @click="closeViewer()">{{ __('Close') }}</button>
            </div>
            <iframe :src="viewerUrl" class="h-full min-h-[70vh] w-full flex-1 rounded-xl bg-white shadow-2xl" title="Document preview"></iframe>
        </div>
    </div>
@endsection
