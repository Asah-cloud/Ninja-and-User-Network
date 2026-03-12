<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dojo;
use Illuminate\Http\Request;
use App\Models\Ninja;

class NinjaController extends Controller
{
    public function index()
    {
        // Logic to retrieve and display a list of ninjas
        //route --> /ninjas/
        $ninjas = Ninja::with('dojo')->orderBy('created_at', 'desc')->paginate(10);
        return view('ninjas.index', ["ninjas" => $ninjas]);
    }

    public function store(Request $request) {
        // Logic to handle the form submission and store a new ninja in the database
        //route --> /ninjas/ (POST request)
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'skill' => 'required|integer|min:0|max:100',
            'bio' => 'required|string|min:5|max:1000',
            'dojo_id' => 'required|exists:dojos,id',
        ]);

        Ninja::create($validatedData);

        return redirect()->route('ninjas.index')->with('success', 'Ninja created successfully.');
    }

    public function show(Ninja $ninja)
    {
        // Logic to display a specific ninja's details
        //route --> /ninjas/{id}
      //  $ninja = Ninja::with('dojo')->findOrFail($id);
        $ninja->load('dojo');
        return view('ninjas.show', ["ninja" => $ninja]);
    }

    public function create()
    {
        // Logic to show a form for creating a new ninja
        //route --> /ninjas/create
        $dojos = Dojo::all();
        return view('ninjas.create', ["dojos" => $dojos]);
    }

    public function destroy(Ninja $ninja) {
      //  $ninja = Ninja::findOrFail($id);
        $ninja->delete();

        return redirect()->route('ninjas.index')->with('success', 'Ninja deleted successfully.');
    }


}
