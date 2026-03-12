<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Dojo;

class UserController extends Controller
{
    public function index()
    {
        // Logic to retrieve and display a list of users
        //route --> /users/
        $users = User::with('dojo')->orderBy('created_at', 'desc')->paginate(10);
        return view('users.index', ["users" => $users]);
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'dojo_id' => 'required|exists:dojos,id'
        ]);

        User::create($validatedData);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        // Logic to display a specific user's details
        //route --> /users/{name}
       // $user = User::where('name', $name)->firstOrFail();
        return view('users.show', ["user" => $user ]);
    }

    public function create()
    {
        // Logic to show a form for creating a new user
        //route --> /users/create
        $dojos = Dojo::all();
        return view('users.create', ["dojos" => $dojos]);
    }

    public function destroy(User $user) {
      //  $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
