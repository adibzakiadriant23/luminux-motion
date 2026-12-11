<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'service' => ['required', 'string', 'max:120'],
            'event_date' => ['nullable', 'date', 'after_or_equal:today'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'service.required' => 'Pilih layanan yang dibutuhkan.',
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh di masa lalu.',
            'message.required' => 'Ceritakan kebutuhan dokumentasimu.',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Terima kasih! Pesanmu sudah terkirim. Tim Luminix Motion akan segera menghubungimu.');
    }
}
