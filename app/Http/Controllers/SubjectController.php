<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index() {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    public function create() {
        return view('subjects.create');
    }

    public function store(Request $request) {
        Subject::create($request->validate(['name' => 'required']));
        return redirect()->route('subjects.index');
    }

    public function show(Subject $subject) {
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject) {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject) {
        $subject->update($request->validate(['name' => 'required']));
        return redirect()->route('subjects.index');
    }

    public function destroy(Subject $subject) {
        $subject->delete();
        return redirect()->route('subjects.index');
    }
}
