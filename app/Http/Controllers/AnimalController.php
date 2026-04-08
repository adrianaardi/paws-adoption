<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        // Logged in users (staff/admin) see manage page with optional filter
        if (Auth::check()) {
            $query = Animal::query();

            if ($request->filled('status')) {
                $query->where('animal_status', $request->status);
            }

            $animals = $query->latest()->get();
            return view('animals.manage', compact('animals'));
        }

        // Public users see adoptable animals only
        $animals = Animal::where('animal_status', 'available')->latest()->get();
        return view('animals.index', compact('animals'));
    }

    public function create()
    {
        return view('animals.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'animalName'          => 'required|string|max:255',
            'species'       => 'required|string|max:255',
            'breed'         => 'nullable|string|max:255',
            'age'           => 'nullable|numeric|min:0',
            'gender'        => 'nullable|string|max:10',
            'healthStatus' => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('images/animals', 'public');
        }

        // Default when adding animal
        $validated['animal_status'] = 'available';

        Animal::create($validated);

        return redirect('/animals')->with('success', 'Animal added successfully!');
    }

    public function edit($id)
    {
        $animal = Animal::findOrFail($id);
        return view('animals.edit', compact('animal'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'animalName'          => 'required|string|max:255',
            'species'       => 'required|string|max:255',
            'breed'         => 'nullable|string|max:255',
            'age'           => 'nullable|numeric|min:0',
            'gender'        => 'nullable|string|max:10',
            'healthStatus' => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'animal_status' => 'required|string|max:255',
        ]);

        $animal = Animal::findOrFail($id);
        $animal->update($validated);

        return redirect('/animals')->with('success', 'Animal updated!');
    }

    public function destroy($id)
    {
        $animal = Animal::findOrFail($id);
        $animal->delete();

        return redirect('/animals')->with('success', 'Animal deleted!');
    }
}
