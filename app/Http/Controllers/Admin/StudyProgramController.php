<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    /**
     * Display a listing of study programs.
     */
    public function index(): View
    {
        $programs = StudyProgram::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.study-programs.index', [
            'programs' => $programs,
        ]);
    }

    /**
     * Show the form for creating a new study program.
     */
    public function create(): View
    {
        return view('admin.study-programs.create', [
            'program' => new StudyProgram,
        ]);
    }

    /**
     * Store a newly created study program.
     */
    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::query()->create($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified study program.
     */
    public function edit(StudyProgram $program): View
    {
        return view('admin.study-programs.edit', [
            'program' => $program,
        ]);
    }

    /**
     * Update the specified study program.
     */
    public function update(StudyProgramRequest $request, StudyProgram $program): RedirectResponse
    {
        $program->update($request->validated());

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    /**
     * Remove the specified study program.
     */
    public function destroy(StudyProgram $program): RedirectResponse
    {
        $program->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
