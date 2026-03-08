<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    public function create()
    {
        $agences = Agence::orderBy('ville')->get();
        return view('auth.register', compact('agences'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'unique:users'],
            'telephone'    => ['nullable', 'string', 'max:20'],
            'numero_moov'  => ['nullable', 'string', 'max:20'],
            'type_contrat' => ['required', 'in:prepaye,postpaye,entreprise'],
            'agence_id'    => ['required', 'exists:agences,id'],
            'password'     => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'telephone'    => $request->telephone,
            'numero_moov'  => $request->numero_moov,
            'type_contrat' => $request->type_contrat,
            'agence_id'    => $request->agence_id,
            'role'         => 'client', // tout inscrit public est client
            'password'     => Hash::make($request->password),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
