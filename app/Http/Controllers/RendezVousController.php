<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RendezVous; // ✅ import correct

class RendezVousController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom'                   => 'required',
            'prenom'                => 'required',
            'email'                 => 'required|email',
            'telephone'             => 'nullable',
            'date_rdv'              => 'required|date|after_or_equal:today',
            'heure_rdv'             => 'required',
            'objet'                 => 'required',
            'fontion_etablissement' => 'required',
            'message'               => 'nullable'
        ]);

        if (RendezVous::where('email', $request->email)->exists()) {
            return redirect('/')->with(['error' => 'L\'email que vous avez fourni est déjà utilisé pour un rendez-vous.']);
        }
        if (RendezVous::where('numero', $request->telephone)->exists()) {
            return redirect('/')->with(['error' => 'Le numéro de téléphone que vous avez fourni est déjà utilisé pour un rendez-vous.']);
        }

        // Vérification 1 : ce créneau (date + heure) est-il déjà pris ?
        $creneauPris = RendezVous::where('date', $request->date_rdv)
                                  ->where('heure', $request->heure_rdv)
                                  ->exists();
        if ($creneauPris) {
            return redirect('/')
                ->withInput()
                ->with('error', 'Ce créneau horaire est déjà réservé. Veuillez choisir une autre date ou heure.');
        }

        // Vérification 2 : ce contact a-t-il déjà un RDV en attente à la même date ?
        $dejaPrisMemJour = RendezVous::where('email', $request->email)
                                      ->where('date', $request->date_rdv)
                                      ->where('statut', 'en_attente')
                                      ->exists();
        if ($dejaPrisMemJour) {
            return redirect('/')->withInput()
                ->with('error', 'Vous avez déjà un rendez-vous en attente pour cette date. Veuillez choisir un autre jour.');
        }

        

        $data = new RendezVous([
            'nom'                   => $request->nom,
            'prenom'                => $request->prenom,
            'email'                 => $request->email,
            'numero'                => $request->telephone,
            'date'                  => $request->date_rdv,
            'heure'                 => $request->heure_rdv,
            'motif'                 => $request->objet,
            'fontion_etablissement' => $request->fontion_etablissement,
            'statut'                => 'en_attente',
            'message'               => $request->message
        ]);
        $data->save();

        return redirect('/')->with(['success' => 'Votre demande de rendez-vous a été soumise avec succès !']);
    }

    public function index()
    {
        $rendezVous = RendezVous::orderBy('date', 'asc')
                                ->orderBy('heure', 'asc')
                                ->paginate(20);

        return view('admin.rendez-vous.index', compact('rendezVous'));
    }
}