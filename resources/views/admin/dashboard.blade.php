@extends('layouts.app')

@section('pageTitle', __('Admin'))

@section('content')
    <x-page-header
        title="{{ __('Admin dashboard') }}"
        subtitle="{{ __('Overview of people, registrations, and configuration.') }}"
    />

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card href="{{ route('admin.users.index') }}" label="{{ __('Employees') }}" :value="number_format($employees)" />
        <x-stat-card href="{{ route('admin.students.index') }}" label="{{ __('Students') }}" :value="number_format($students)" />
        <x-stat-card href="{{ route('registrar.registrations.index', ['status' => 'pending']) }}" label="{{ __('Pending registrations') }}" :value="number_format($pending)" />
        <x-stat-card href="{{ route('admin.document-types.index') }}" label="{{ __('Active doc types') }}" :value="number_format($documentTypes)" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <x-card class="lg:col-span-2 !p-5">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">{{ __('Registrations by status') }}</h2>
                    @if($activeSchoolYear)
                        <p class="mt-1 text-xs text-slate-500">{{ __('Active school year') }}: {{ $activeSchoolYear->year_start }}–{{ $activeSchoolYear->year_end }}</p>
                    @else
                        <p class="mt-1 text-xs text-amber-700">{{ __('No active school year set — chart includes all school years.') }}</p>
                    @endif
                </div>
            </div>
            <div class="mt-4 h-64">
                <canvas id="adminStatusChart"></canvas>
            </div>
        </x-card>

        <x-card class="!p-5">
            <h2 class="text-sm font-semibold text-slate-900">{{ __('Recently added employees') }}</h2>
            <ul class="mt-4 space-y-3">
                @forelse($recentEmployees as $acc)
                    <li class="flex items-center justify-between gap-2 text-sm">
                        <span class="font-medium text-slate-800">{{ $acc->person->first_name }} {{ $acc->person->last_name }}</span>
                        <x-badge :tone="$acc->role === 'admin' ? 'active' : 'neutral'">{{ $acc->role }}</x-badge>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">{{ __('No employee accounts yet.') }}</li>
                @endforelse
            </ul>
        </x-card>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('adminStatusChart'), {
            type: 'bar',
            data: {
                labels: @json($statusChartLabels),
                datasets: [{
                    label: '{{ __('Registrations') }}',
                    data: @json($statusChartData),
                    backgroundColor: ['#f59e0b', '#fb923c', '#10b981', '#ef4444'],
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } },
            },
        });
    </script>
@endsection
