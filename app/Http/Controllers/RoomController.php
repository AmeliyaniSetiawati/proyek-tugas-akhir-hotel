<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('admin.room.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.room.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kamar' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
            'gambar' => 'required',
        ]);
        $data = $request->all();
        
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('rooms', 'public');
            $data['gambar'] = $pathGambar;
        }
        Room::create($data);
        return redirect('/rooms')->with('success', 'Data berhasil ditambah!');
    }
}