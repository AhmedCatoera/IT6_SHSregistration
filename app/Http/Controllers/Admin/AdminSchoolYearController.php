<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSchoolYearController extends Controller
{
    public function index(): View
    {
        $schoolYears = SchoolYear::query()->orderBy('year_start')->paginate(20);

        return view('admin.school-years.index', compact('schoolYears'));
    }

    public function create(): View
    {
        return view('admin.school-years.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'year_start' => ['required', 'integer', 'min:2000', 'max:2100'],
            'year_end' => ['required', 'integer', 'min:2000', 'max:2100', 'gt:year_start'],
            'registration_start' => ['required', 'date'],
            'registration_end' => ['required', 'date', 'after_or_equal:registration_start'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($data['is_active']) {
            SchoolYear::query()->update(['is_active' => false]);
        }

        SchoolYear::query()->create($data);

        return redirect()->route('admin.school-years.index')->with('status', 'School year created.');
    }

    public function edit(SchoolYear $schoolYear): View
    {
        return view('admin.school-years.edit', compact('schoolYear'));
    }

    public function update(Request $request, SchoolYear $schoolYear): RedirectResponse
    {
        $data = $request->validate([
            'year_start' => ['required', 'integer', 'min:2000', 'max:2100'],
            'year_end' => ['required', 'integer', 'min:2000', 'max:2100', 'gt:year_start'],
            'registration_start' => ['required', 'date'],
            'registration_end' => ['required', 'date', 'after_or_equal:registration_start'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($data['is_active']) {
            SchoolYear::query()
                ->where('school_year_id', '!=', $schoolYear->school_year_id)
                ->update(['is_active' => false]);
        }

        $schoolYear->update($data);

        return redirect()->route('admin.school-years.index')->with('status', 'School year updated.');
    }

    public function destroy(SchoolYear $schoolYear): RedirectResponse
    {
        $schoolYear->delete();

        return redirect()->route('admin.school-years.index')->with('status', 'School year deleted.');
    }

    public function activate(SchoolYear $schoolYear): RedirectResponse
    {
        SchoolYear::query()->update(['is_active' => false]);
        $schoolYear->update(['is_active' => true]);

        return back()->with('status', 'Active school year updated.');
    }
}
