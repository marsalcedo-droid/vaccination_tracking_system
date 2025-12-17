<?php

namespace App\Http\Controllers;

use App\Http\Requests\VaccineRequest;
use App\Models\Vaccine;
use Illuminate\Http\Request;

class VaccineController extends Controller {
    public function index(Request $request) {
        $query = Vaccine::query();
        if ($search = $request->input('q')) {
            $query->where('Name','like',"%{$search}%")
                  ->orWhere('Manufacturer','like',"%{$search}%");
        }
        $vaccines = $query->orderBy('VaccineID','desc')->paginate(10)->withQueryString();
        return view('vaccines.index', compact('vaccines','search'));
    }

    public function create() {
        return view('vaccines.create');
    }

    public function store(VaccineRequest $request) {
        Vaccine::create($request->validated());
        return redirect()->route('vaccines.index')->with('success','Vaccine created.');
    }

    public function show(Vaccine $vaccine) {
        return view('vaccines.show', compact('vaccine'));
    }

    public function edit(Vaccine $vaccine) {
        return view('vaccines.edit', compact('vaccine'));
    }

    public function update(VaccineRequest $request, Vaccine $vaccine) {
        $vaccine->update($request->validated());
        return redirect()->route('vaccines.index')->with('success','Vaccine updated.');
    }

    public function destroy(Vaccine $vaccine) {
        $vaccine->delete();
        return redirect()->route('vaccines.index')->with('success','Vaccine deleted.');
    }
}
