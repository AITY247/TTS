<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        // Mengambil pesan terbaru dengan paginasi (misal 10 pesan per halaman)
        $messages = Message::latest()->paginate(10);
        
        return view('messages.index', compact('messages'));
    }

    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20', 
            'message' => 'required|string'
        ]);

        // Simpan ke database
        Message::create($validated);

        // Kembalikan ke halaman depan (bagian contact) dengan pesan sukses
        return redirect('/#Contact')->with('success_message', 'Pesan berhasil dikirim!');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'Pesan berhasil dihapus');
    }
}
