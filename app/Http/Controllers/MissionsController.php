<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use Illuminate\Http\Request;

class MissionsController extends Controller
{
    /**
     * Afficher la page des missions
     */
    public function index()
    {
        // Récupérer les missions depuis la base de données
        $missions = Mission::all();
        
        return view('missions.index', compact('missions'));
    }
}
