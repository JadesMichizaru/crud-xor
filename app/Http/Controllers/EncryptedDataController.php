<?php

namespace App\Http\Controllers;

use App\Models\EncryptedData;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EncryptedDataController extends Controller
{
    /**
     * Display listing of encrypted data
     */
    public function index(): View
    {
        $data = EncryptedData::all();
        
        return view('encrypted-data.index', compact('data'));
    }

    /**
     * Show form for creating new data
     */
    public function create(): View
    {
        return view('encrypted-data.create');
    }

    /**
     * Store new encrypted data
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500'
        ]);

        EncryptedData::createEncrypted($validated);

        return redirect()->route('encrypted-data.index')
            ->with('success', 'Data berhasil disimpan dengan enkripsi Stream XOR!');
    }

    /**
     * Show form for editing data
     */
    public function edit(EncryptedData $encryptedData): View
    {
        return view('encrypted-data.edit', compact('encryptedData'));
    }

    /**
     * Update encrypted data
     */
    public function update(Request $request, EncryptedData $encryptedData): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500'
        ]);

        // Update menggunakan attribute setter
        $encryptedData->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
        ]);

        return redirect()->route('encrypted-data.index')
            ->with('success', 'Data berhasil diupdate dengan enkripsi Stream XOR!');
    }

    /**
     * Delete encrypted data
     */
    public function destroy(EncryptedData $encryptedData): RedirectResponse
    {
        $encryptedData->delete();

        return redirect()->route('encrypted-data.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Show encryption details
     */
    public function show(EncryptedData $encryptedData): View
    {
        return view('encrypted-data.show', compact('encryptedData'));
    }

    /**
     * API Endpoint untuk testing encryption/decryption
     */
    public function testEncryption(Request $request)
    {
        $key = config('app.encryption_key');
        $originalText = $request->input('text', 'Hello Laravel 12');
        
        $encrypted = EncryptedData::encrypt($originalText, $key);
        $decrypted = EncryptedData::decrypt($encrypted, $key);
        
        return response()->json([
            'original' => $originalText,
            'encrypted_base64' => $encrypted,
            'decrypted' => $decrypted,
            'encryption_key' => $key,
            'algorithm' => 'Stream XOR',
            'status' => 'success'
        ]);
    }
}