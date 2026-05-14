@extends('layouts.app')

@section('content')
    @php
        $steps = [1 => 'Personal', 2 => 'Academic', 3 => 'Guardians', 4 => 'Documents', 5 => 'Account'];
    @endphp
    <div class="mx-auto max-w-3xl pb-12"
         data-check-lrn-url="{{ route('register.check-lrn') }}"
         x-data="registrationWizard()">
        <x-card class="overflow-hidden !p-0">
            <div class="border-b border-slate-100 bg-gradient-to-r from-brand-50 to-slate-50 px-6 py-6 sm:px-8">
                <h1 class="text-2xl font-bold text-slate-900">Student registration</h1>
                <p class="mt-1 text-sm text-slate-600">Complete all steps. Fields marked * are required.</p>

                <ol class="mt-8 flex items-center justify-between gap-1 sm:gap-2" aria-label="Progress">
                    @foreach ($steps as $n => $label)
                        <li class="flex flex-1 flex-col items-center">
                            <div class="flex w-full items-center">
                                @if($n > 1)
                                    <div class="h-0.5 flex-1 rounded-full"
                                         :class="step > {{ $n - 1 }} ? 'bg-brand-500' : 'bg-slate-200'"></div>
                                @endif
                                <button type="button"
                                        @click="goToStep({{ $n }})"
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold transition sm:h-10 sm:w-10 sm:text-sm"
                                        :class="step === {{ $n }} ? 'bg-brand-600 text-white ring-2 ring-brand-300 ring-offset-2' : (step > {{ $n }} ? 'bg-brand-100 text-brand-800' : 'bg-slate-200 text-slate-500')">
                                    {{ $n }}
                                </button>
                                @if($n < count($steps))
                                    <div class="h-0.5 flex-1 rounded-full"
                                         :class="step > {{ $n }} ? 'bg-brand-500' : 'bg-slate-200'"></div>
                                @endif
                            </div>
                            <span class="mt-2 hidden text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500 sm:block sm:text-xs">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-4 text-center text-sm font-semibold text-brand-800 sm:hidden" x-text="stepLabels[step]"></p>
            </div>

            <div class="px-6 py-8 sm:px-8">
                @if($schoolYears->isEmpty())
                    <x-empty-state
                        title="Registration is closed"
                        description="There is no active school year open for new applications right now. Please check back later or contact the school registrar."
                        class="!border-amber-200 !bg-amber-50/50"
                    >
                        <x-slot:action>
                            <x-button href="{{ url('/') }}" variant="secondary">{{ __('Back to home') }}</x-button>
                        </x-slot:action>
                    </x-empty-state>
                @else
                    <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" class="space-y-8" id="registration-form">
                        @csrf

                        <div x-show="step === 1" x-cloak x-ref="step1" class="grid gap-4 md:grid-cols-2" :inert="step !== 1">
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">First name *</label>
                                <input name="first_name" value="{{ old('first_name') }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Middle name</label>
                                <input name="middle_name" value="{{ old('middle_name') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Last name *</label>
                                <input name="last_name" value="{{ old('last_name') }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Suffix</label>
                                <input name="suffix" value="{{ old('suffix') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Birthdate *</label>
                                <input type="date" name="birthdate" value="{{ old('birthdate') }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Gender *</label>
                                <select name="gender" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                    <option value="">—</option>
                                    @foreach (['Male','Female'] as $g)
                                        <option value="{{ $g }}" @selected(old('gender') === $g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">LRN *</label>
                                <input name="lrn" value="{{ old('lrn') }}" required maxlength="32"
                                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm"
                                       @input.debounce.400ms="checkLrn($event.target.value)">
                                <p class="mt-1 text-xs text-amber-700" x-show="lrnExists" x-cloak>This LRN is already registered in the system.</p>
                                <p class="mt-1 text-xs text-slate-500">Learner Reference Number (LRN). Duplicate check is advisory — the server rejects duplicate LRNs.</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Contact number</label>
                                <input name="contact_number" value="{{ old('contact_number') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">Address</label>
                                <textarea name="address" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">{{ old('address') }}</textarea>
                            </div>
                        </div>

                        <div x-show="step === 2" x-cloak x-ref="step2" class="grid gap-4 md:grid-cols-2" :inert="step !== 2">
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">School year *</label>
                                <select name="school_year_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                    @foreach ($schoolYears as $sy)
                                        <option value="{{ $sy->school_year_id }}" @selected(old('school_year_id') == $sy->school_year_id)>
                                            {{ $sy->year_start }}–{{ $sy->year_end }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Grade level *</label>
                                <select name="grade_level" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                    @foreach ([11,12] as $g)
                                        <option value="{{ $g }}" @selected(old('grade_level') == $g)>Grade {{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Student type *</label>
                                <select name="student_type" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                    @foreach ($studentTypes as $st)
                                        <option value="{{ $st }}" @selected(old('student_type') === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Track *</label>
                                <select name="track" required
                                        x-model="selectedTrack"
                                        @change="selectedStrand = ''"
                                        class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                    <option value="">— Select track —</option>
                                    @foreach ($tracks as $t)
                                        <option value="{{ $t }}" @selected(old('track') === $t)>{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Strand *</label>
                                <select name="strand" required
                                        x-model="selectedStrand"
                                        :disabled="!selectedTrack"
                                        class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                    <option value="">— Select strand —</option>
                                    @foreach ($trackStrands as $track => $strands)
                                        @foreach ($strands as $s)
                                            <option value="{{ $s }}"
                                                    data-track="{{ $track }}"
                                                    x-show="selectedTrack === '{{ $track }}'"
                                                    @selected(old('strand') === $s)>{{ $s }}</option>
                                        @endforeach
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-slate-400" x-show="!selectedTrack">Please select a track first.</p>
                            </div>
                        </div>

                        <div x-show="step === 3" x-cloak x-ref="step3" class="space-y-6" :inert="step !== 3">
                            <h3 class="font-semibold text-slate-800">Guardian / Parent 1</h3>
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-slate-700">First name *</label>
                                    <input name="g1_first_name" value="{{ old('g1_first_name') }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Middle name</label>
                                    <input name="g1_middle_name" value="{{ old('g1_middle_name') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Last name *</label>
                                    <input name="g1_last_name" value="{{ old('g1_last_name') }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Birthdate *</label>
                                    <input type="date" name="g1_birthdate" value="{{ old('g1_birthdate') }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Gender *</label>
                                    <select name="g1_gender" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                        @foreach (['Male','Female'] as $g)
                                            <option value="{{ $g }}" @selected(old('g1_gender') === $g)>{{ $g }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Relationship</label>
                                    <input name="g1_relationship" value="{{ old('g1_relationship') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Occupation</label>
                                    <input name="g1_occupation" value="{{ old('g1_occupation') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Contact</label>
                                    <input name="g1_contact_number" value="{{ old('g1_contact_number') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-sm font-medium text-slate-700">Email</label>
                                    <input type="email" name="g1_email" value="{{ old('g1_email') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-sm font-medium text-slate-700">Address</label>
                                    <textarea name="g1_address" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">{{ old('g1_address') }}</textarea>
                                </div>
                            </div>

                            <h3 class="font-semibold text-slate-800">Guardian / Parent 2 (optional)</h3>
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-slate-700">First name</label>
                                    <input name="g2_first_name" value="{{ old('g2_first_name') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Last name</label>
                                    <input name="g2_last_name" value="{{ old('g2_last_name') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Birthdate</label>
                                    <input type="date" name="g2_birthdate" value="{{ old('g2_birthdate') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-700">Gender</label>
                                    <select name="g2_gender" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                        <option value="">—</option>
                                        @foreach (['Male','Female'] as $g)
                                            <option value="{{ $g }}" @selected(old('g2_gender') === $g)>{{ $g }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div x-show="step === 4" x-cloak x-ref="step4" class="space-y-4" :inert="step !== 4">
                            @foreach ($documentTypes as $dt)
                                <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                                    <label class="text-sm font-medium text-slate-800">{{ $dt->name }} @if($dt->is_required)*@endif</label>
                                    <p class="text-xs text-slate-500">Allowed: {{ $dt->allowed_format }} — Max {{ number_format($dt->max_file_size / 1024 / 1024, 1) }} MB</p>
                                    <input type="file" name="documents[{{ $dt->document_type_id }}]" @if($dt->is_required) required @endif
                                           class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                                </div>
                            @endforeach
                        </div>

                        <div x-show="step === 5" x-cloak x-ref="step5" class="grid gap-4 md:grid-cols-2" :inert="step !== 5">
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-700">Username *</label>
                                <input name="username" value="{{ old('username') }}" required autocomplete="username"
                                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Password *</label>
                                <input type="password" name="password" required autocomplete="new-password" minlength="8"
                                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-slate-700">Confirm password *</label>
                                <input type="password" name="password_confirmation" required autocomplete="new-password" minlength="8"
                                       class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-6">
                            <x-button type="button" variant="secondary" x-show="step > 1" x-cloak @click="prev()">{{ __('Previous') }}</x-button>
                            <span class="hidden sm:block"></span>
                            <div class="ml-auto flex gap-2">
                                <x-button type="button" variant="primary" x-show="step < 5" x-cloak @click="next()">{{ __('Next') }}</x-button>
                                <x-button type="submit" variant="primary" x-show="step === 5" x-cloak class="!bg-emerald-600 hover:!bg-emerald-700">{{ __('Submit registration') }}</x-button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </x-card>
    </div>

@endsection