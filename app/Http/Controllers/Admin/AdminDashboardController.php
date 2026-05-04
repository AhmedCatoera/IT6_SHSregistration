<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\DocumentType;
use App\Models\Registration;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $employees = Account::query()->whereIn('role', ['admin', 'registrar'])->count();
        $students = Student::query()->count();
        $pending = Registration::query()->where('status', 'pending')->where('is_active', true)->count();
        $documentTypes = DocumentType::query()->where('is_active', true)->count();

        $activeSchoolYear = SchoolYear::query()->where('is_active', true)->first();

        $statusOrder = ['pending', 'for_revision', 'approved', 'rejected'];
        $statusChartLabels = [];
        $statusChartData = [];
        foreach ($statusOrder as $st) {
            $statusChartLabels[] = str_replace('_', ' ', $st);
            $q = Registration::query()->where('is_active', true)->where('status', $st);
            if ($activeSchoolYear) {
                $q->where('school_year_id', $activeSchoolYear->school_year_id);
            }
            $statusChartData[] = $q->count();
        }

        $recentEmployees = Account::query()
            ->with('person')
            ->whereIn('role', ['admin', 'registrar'])
            ->orderByDesc('account_id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'employees' => $employees,
            'students' => $students,
            'pending' => $pending,
            'documentTypes' => $documentTypes,
            'activeSchoolYear' => $activeSchoolYear,
            'statusChartLabels' => $statusChartLabels,
            'statusChartData' => $statusChartData,
            'recentEmployees' => $recentEmployees,
        ]);
    }
}
