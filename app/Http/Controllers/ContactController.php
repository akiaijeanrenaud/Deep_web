<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ContactController extends Controller
{
    //

    public function store(Request $request)
     {
        //SA MARCHE

        /* $request->validate([
            'nom'     => 'required|string|max:255',
            'email'   => 'required|email',
            'contact' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        // Vérifier si l'email existe déjà
        if (Client::where('email', $request->email)->exists()) {
            return redirect('/index')->with('error', 'Cet email existe déjà, enregistrement impossible.');
        }

        Client::create([
            'nom'     => $request->nom,
            'email'   => $request->email,
            'contact' => $request->contact,
            'message' => $request->message,
        ]);

        // return redirect()->back()->with('success', 'Votre message a été envoyé avec succès ✅');
        return redirect()->route('/')->with('success', 'Votre message a été envoyé avec succès ✅');
        //return redirect('/index')->with(['success' => 'Votre message a été envoyé avec succès ✅']);  */

        
        $validated = $request->validate([
            'nom'     => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'contact' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        Client::create($validated);

        return redirect('/')->with('success', 'Votre message a été envoyé avec succès ✅');
    }

}
