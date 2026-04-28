<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Place;

// HAPUS "extends Controller" di sini
class MapController
{
    public function index()
    {
        // Ambil semua data tempat beserta data review-nya
        $places = Place::with('reviews')->get();
        
        // Lempar data tersebut ke file tampilan bernama 'map.blade.php'
        return view('map', compact('places'));
    }
}