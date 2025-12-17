<?php

namespace App\Http\Controllers;

use App\Http\Requests\HealthWorkerRequest;
use App\Models\HealthWorker;
use Illuminate\Http\Request;

class HealthWorkerController extends Controller {
    public function index(Request $request) {
        $query = HealthWorker::query();

        if ($search = $request->input('q')) {
            $query->where('Name','like',"%{$search}%")
                  ->orWhere('Position','like',"%{$search}%");
        }

        $workers = $query->orderBy('HealthWorkerID','desc')->paginate(10)->withQueryString();
        return view('health_workers.index', compact('workers','search'));
    }

    public function create() {
        return view('health_workers.create');
    }

    public function store(HealthWorkerRequest $request) {
        HealthWorker::create($request->validated());
        return redirect()->route('health-workers.index')->with('success','Health worker created.');
    }

    public function show(HealthWorker $healthWorker) {
        return view('health_workers.show', compact('healthWorker'));
    }

    // ✅ Updated edit method with $healthWorker parameter name
    public function edit(HealthWorker $healthWorker) {
        return view('health_workers.edit', compact('healthWorker'));
    }

    public function update(HealthWorkerRequest $request, HealthWorker $healthWorker) {
        $healthWorker->update($request->validated());
        return redirect()->route('health-workers.index')->with('success','Health worker updated.');
    }

    public function destroy(HealthWorker $healthWorker) {
        $healthWorker->delete();
        return redirect()->route('health-workers.index')->with('success','Health worker deleted.');
    }
}
