<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPribadi;
use App\Models\Pendidikan;
use App\Models\Skill;

class AboutController extends Controller
{
    public function index()
    {
        $dataPribadi = DataPribadi::first();

        $pendidikan = Pendidikan::all();

        $skill = Skill::all();

        return view('pages.about', compact(
            'dataPribadi',
            'pendidikan',
            'skill'
        ));
    }
}

