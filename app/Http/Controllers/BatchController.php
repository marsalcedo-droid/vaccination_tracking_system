<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatchRequest;
use App\Models\Batch;
use Illuminate\Http\Request;

class BatchController extends Controller {
    public function index(Request $request) {
        $query = Batch::query();
        if ($search = $request->input('q')) {
            $query->where('BatchCode','like',"%{$search}%")
                  ->orWhere('VaccineType','like',"%{$search}%");
        }
        $batches = $query->orderBy('BatchID','desc')->paginate(10)->withQueryString();
        return view('batches.index', compact('batches','search'));
    }

    public function create() {
        return view('batches.create');
    }

    public function store(BatchRequest $request) {
        Batch::create($request->validated());
        return redirect()->route('batches.index')->with('success','Batch created.');
    }

    public function show(Batch $batch) {
        return view('batches.show', compact('batch'));
    }

    public function edit(Batch $batch) {
        return view('batches.edit', compact('batch'));
    }

    public function update(BatchRequest $request, Batch $batch) {
        $batch->update($request->validated());
        return redirect()->route('batches.index')->with('success','Batch updated.');
    }

    public function destroy(Batch $batch) {
        $batch->delete();
        return redirect()->route('batches.index')->with('success','Batch deleted.');
    }
}
