<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Portofolio::query();

        if ($request->filled('search')) {
            $query->where(
                'nama_proyek',
                'like',
                '%' . $request->search . '%'
            );
        }

        $portofolio = $query->get();

        return view('pages.projek', compact('portofolio'));
    }

    public function show($id)
    {
        $portofolio = Portofolio::findOrFail($id);

        return view('pages.detail-projek', compact('portofolio'));
    }
}



