<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donatur;

class DonaturController extends Controller
{
    // Admin melihat seluruh data donatur
    public function index()
    {
        $donatur = Donatur::all();

        return view('donatur.index', compact('donatur'));
    }

    // Donatur membuka form tambah data
    public function create()
    {
        // Cek apakah akun sudah memiliki data donatur
        if (auth()->user()->donatur()->exists()) {
            return redirect()->route('donatur.dashboard')
                ->with('info', 'Anda sudah memiliki data donatur.');
        }

        return view('donatur.create', [
            'formAction' => route('donatur.store'),
            'backRoute' => route('donatur.dashboard')
        ]);
    }

    // Donatur menyimpan data dirinya sendiri
    public function store(Request $request)
    {
        // Cegah satu akun membuat data donatur berulang kali
        if (auth()->user()->donatur()->exists()) {
            return redirect()->route('donatur.dashboard')
                ->with('info', 'Anda sudah memiliki data donatur.');
        }

        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
            'tampilkan' => 'required',
        ]);

        // Hubungkan data dengan akun yang sedang login
        auth()->user()->donatur()->create($data);

        return redirect()->route('donatur.dashboard')
            ->with('success', 'Data donatur berhasil disimpan.');
    }

    // Donatur membuka form edit data miliknya sendiri
    public function editOwn()
    {
        $donatur = auth()->user()->donatur;

        if (!$donatur) {
            return redirect()->route('donatur.dashboard')
                ->with('info', 'Anda belum memiliki data donatur.');
        }

        return view('donatur.edit', [
            'donatur' => $donatur,
            'formAction' => route('donatur.update-own'),
            'backRoute' => route('donatur.dashboard')
        ]);
    }

    // Donatur memperbarui data miliknya sendiri
    public function updateOwn(Request $request)
    {
        $donatur = auth()->user()->donatur;

        if (!$donatur) {
            return redirect()->route('donatur.dashboard')
                ->with('info', 'Data donatur tidak ditemukan.');
        }

        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
            'tampilkan' => 'required',
        ]);

        $donatur->update($data);

        return redirect()->route('donatur.dashboard')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    // Admin membuka form tambah data donatur
    public function createAdmin()
    {
        return view('donatur.create', [
            'formAction' => route('admin.donatur.store'),
            'backRoute' => route('donatur.index')
        ]);
    }

    // Admin menyimpan data donatur baru
    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
            'tampilkan' => 'required',
        ]);

        // Data yang ditambahkan Admin tidak terhubung ke akun tertentu
        Donatur::create($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil ditambahkan.');
    }

    // Admin membuka form edit data donatur
    public function edit(Donatur $donatur)
    {
        return view('donatur.edit', [
            'donatur' => $donatur,
            'formAction' => route('donatur.update', $donatur->id),
            'backRoute' => route('donatur.index')
        ]);
    }

    // Admin memperbarui data donatur
    public function update(Request $request, Donatur $donatur)
    {
        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
            'tampilkan' => 'required',
        ]);

        $donatur->update($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    // Admin menghapus data donatur
    public function destroy(Donatur $donatur)
    {
        $donatur->delete();

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil dihapus.');
    }
}
