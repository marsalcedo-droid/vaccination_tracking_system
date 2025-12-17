<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReminderRequest;
use App\Models\Reminder;
use App\Models\HealthWorker;
use Illuminate\Http\Request;

class ReminderController extends Controller {
    public function index(Request $request) {
        $query = Reminder::with('healthWorker');
        if ($search = $request->input('q')) {
            $query->where('Message','like',"%{$search}%");
        }
        $reminders = $query->orderBy('ReminderID','desc')->paginate(10)->withQueryString();
        return view('reminders.index', compact('reminders','search'));
    }

    public function create() {
        $workers = HealthWorker::all();
        return view('reminders.create', compact('workers'));
    }

    public function store(ReminderRequest $request) {
        Reminder::create($request->validated());
        return redirect()->route('reminders.index')->with('success','Reminder created.');
    }

    public function show(Reminder $reminder) {
        return view('reminders.show', compact('reminder'));
    }

    public function edit(Reminder $reminder) {
        $workers = HealthWorker::all();
        return view('reminders.edit', compact('reminder','workers'));
    }

    public function update(ReminderRequest $request, Reminder $reminder) {
        $reminder->update($request->validated());
        return redirect()->route('reminders.index')->with('success','Reminder updated.');
    }

    public function destroy(Reminder $reminder) {
        $reminder->delete();
        return redirect()->route('reminders.index')->with('success','Reminder deleted.');
    }
}
