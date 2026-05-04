@extends('layouts.app')

@section('pageTitle', 'Registrar dashboard')

@section('content')
    <x-page-header title="Registrar dashboard" subtitle="Queue overview and recent submissions." />

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card href="{{ route('registrar.registrations.index', ['status' => 'pending']) }}" label="Pending" :value="$pending" />
        <x-stat-card href="{{ route('registrar.registrations.index', ['status' => 'for_revision']) }}" label="For revision" :value="$revision" />
        <x-stat-card href="{{ route('registrar.registrations.index', ['status' => 'approved']) }}" label="Approved" :value="$approved" />
        <x-stat-card href="{{ route('registrar.registrations.index', ['status' => 'rejected']) }}" label="Rejected" :value="$rejected" />
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-3">
        <x-card class="lg:col-span-2 !p-4">
            <h2 class="text-sm font-semibold text-slate-800">New registrations (30 days)</h2>
            <canvas id="registrarTrend" class="mt-4 max-h-64 w-full" height="220"></canvas>
        </x-card>
        <x-card class="!p-4">
            <h2 class="text-sm font-semibold text-slate-800">Recent activity</h2>
            <ul class="mt-3 space-y-2 text-sm">
                @foreach($recent as $r)
                    <li class="flex items-center justify-between gap-2 border-b border-slate-50 py-2 last:border-0">
                        <span class="truncate font-medium text-slate-800">{{ $r->student_name }}</span>
                        <a href="{{ route('registrar.registrations.show', $r->registration_id) }}" class="shrink-0 text-xs font-semibold text-brand-600 hover:text-brand-800">Open</a>
                    </li>
                @endforeach
            </ul>
        </x-card>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('registrarTrend'), {
            type: 'line',
            data: {
                labels: @json($trendLabels),
                datasets: [{
                    label: 'Registrations',
                    data: @json($trendData),
                    borderColor: 'rgb(79, 70, 229)',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.35,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                },
            },
        });
    </script>
@endsection
