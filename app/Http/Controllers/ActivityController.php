<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function create(Subject $subject) {
        return view('activities.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject) {
        $data = $request->validate([
            'type' => 'required',
            'grade' => 'required|numeric',
            'date' => 'required|date',
            'note' => 'nullable'
        ]);
        $subject->activities()->create($data);
        return redirect()->route('subjects.show', $subject);
    }

    public function edit(Activity $activity) {
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity) {
        $data = $request->validate([
            'type' => 'required',
            'grade' => 'required|numeric',
            'date' => 'required|date',
            'note' => 'nullable'
        ]);
        $activity->update($data);
        return redirect()->route('subjects.show', $activity->subject_id);
    }

    public function destroy(Activity $activity) {
        $subject_id = $activity->subject_id;
        $activity->delete();
        return redirect()->route('subjects.show', $subject_id);
    }
}
