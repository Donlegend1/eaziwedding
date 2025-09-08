<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wedding;

class PublicWeddingController extends Controller
{
    public function showWedding(Wedding $wedding)
    {  
        $wedding->load(['weddingColor', 'gallery']);

        return view('wedding.wedding', [
            'wedding' => $wedding,
        ]);
    }
}
