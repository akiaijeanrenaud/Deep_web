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
    /**
     * Page d'une mission : son article s'il existe, sinon sa description
     */
    public function article($id)
    {
        $ordre = fn () => Mission::orderByRaw('COALESCE(updated_at, created_at) DESC');

        $mission = $ordre()->findOrFail($id);
        $autres = $ordre()->where('id', '!=', $mission->id)->limit(5)->get();

        return view('missions.article', compact('mission', 'autres'));
    }
}
