<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SubjectController extends Controller
{
    public function index(): View
    {
        $subjects = Subject::orderBy('created_at', 'desc')->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create(): View
    {
        return view('subjects.create');
    }

    public function store(StoreSubjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : false;

        Subject::create($data);

        return redirect()->route('subjects.index')->with('success', 'Code added successfully.');
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.edit', compact('subject'));
    }

    public function show(Subject $subject): View
    {
        // Optional: show details of a single subject
        return view('subjects.show', compact('subject'));
    }

    public function update(UpdateSubjectRequest $request, Subject $subject): RedirectResponse
    {
        $data = $request->validated();

        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : false;

        $subject->update($data);

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
