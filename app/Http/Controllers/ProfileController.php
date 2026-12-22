<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('addresses');
        return view('profile.edit', compact('user'));
    }

    public function update(Request $r)
    {
        $data = $r->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore(auth()->id())],
            'hp' => ['nullable', 'string', 'max:30'],
        ]);
        auth()->user()->update($data);
        return back()->with('success', 'Profil disimpan.');
    }

    public function updatePassword(Request $r)
    {
        $data = $r->validate([
            'lama' => ['required'],
            'baru' => ['required', 'min:6', 'confirmed'],
        ]);

        if (!Hash::check($data['lama'], auth()->user()->password)) {
            return back()->withErrors(['lama' => 'Password lama salah.']);
        }

        auth()->user()->update(['password' => Hash::make($data['baru'])]);
        return back()->with('success', 'Password diubah.');
    }

    public function storeAddress(Request $r)
    {
        $data = $r->validate([
            'label' => ['required', 'string', 'max:100'],
            'teks' => ['required', 'string'],
        ]);

        auth()->user()->addresses()->create([
            'label' => $data['label'],
            'teks' => $data['teks'],
            'utama' => auth()->user()->addresses()->count() === 0,
        ]);

        return back()->with('success', 'Alamat ditambahkan.');
    }

    public function setPrimary(Address $address)
    {
        abort_unless($address->user_id === auth()->id(), 403);
        auth()->user()->addresses()->update(['utama' => false]);
        $address->update(['utama' => true]);
        return back();
    }

    public function destroyAddress(Address $address)
    {
        abort_unless($address->user_id === auth()->id(), 403);
        $address->delete();

        $user = auth()->user();
        if ($user->addresses()->count() && !$user->addresses()->where('utama', true)->exists()) {
            $user->addresses()->first()->update(['utama' => true]);
        }
        return back()->with('success', 'Alamat dihapus.');
    }

    public function destroyAccount(Request $request)
    {
        $user = $request->user();

        // 1. Logout user terlebih dahulu
        auth()->logout();

        // 2. Hapus user dari database
        $user->delete();

        // 3. Hapus session dan redirect ke halaman utama
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Akun Anda berhasil dihapus.');
    }
}