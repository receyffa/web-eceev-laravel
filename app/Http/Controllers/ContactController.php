<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesan;
use App\Models\Kontak;

class ContactController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first();

        return view('pages.kontak', compact('kontak'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|max:100',
            'topik' => 'required|max:100',
            'pesan' => 'required',
        ]);

        Pesan::create($validated);

        return redirect()->route('kontak')
            ->with('success', 'Pesan berhasil dikirim! Makasih sudah menyapa ♡');
    }
}
