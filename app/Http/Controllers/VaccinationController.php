<?php

namespace App\Http\Controllers;

use App\Http\Requests\VaccinationRequest;
use App\Models\Vaccination;
use App\Models\HealthWorker;
use Illuminate\Http\Request;

class VaccinationController extends Controller {
    public function index(Request $request) {
        $query = Vaccination::with('healthWorker');
        if ($search = $request->input('q')) {
            $query->where('VaccineType','like',"%{$search}%");
        }
        $vaccinations = $query->orderBy('VaccinationID','desc')->paginate(10)->withQueryString();
        return view('vaccinations.index', compact('vaccinations','search'));
    }

    public function create() {
        $workers = HealthWorker::all();
        return view('vaccinations.create', compact('workers'));
    }

    public function store(VaccinationRequest $request) {
        Vaccination::create($request->validated());
        return redirect()->route('vaccinations.index')->with('success','Vaccination record created.');
    }

    public function show(Vaccination $vaccination) {
        return view('vaccinations.show', compact('vaccination'));
    }

    public function edit(Vaccination $vaccination) {
        $workers = HealthWorker::all();
        return view('vaccinations.edit', compact('vaccination','workers'));
    }

    public function update(VaccinationRequest $request, Vaccination $vaccination) {
        $vaccination->update($request->validated());
        return redirect()->route('vaccinations.index')->with('success','Vaccination record updated.');
    }

    public function destroy(Vaccination $vaccination) {
        $vaccination->delete();
        return redirect()->route('vaccinations.index')->with('success','Vaccination record deleted.');
    }
}
