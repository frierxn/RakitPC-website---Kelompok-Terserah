@extends('layouts.app')
@section('title', 'Profil – RakitPC')

@section('content')
<h2>Profil Saya</h2>

<div class="two">
    <form class="box" method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PATCH')
        <h4>Informasi Pribadi</h4>
        <label>Nama <input name="nama" value="{{ $user->nama ?? $user->name }}" required></label>
        <label>Email <input name="email" type="email" value="{{ $user->email }}" required></label>
        <label>No. HP <input name="hp" value="{{ $user->hp }}"></label>
        <button class="btn">Simpan</button>
    </form>

    <form class="box" method="POST" action="{{ route('profile.password') }}">
        @csrf @method('PATCH')
        <h4>Ubah Password</h4>
        <label>Password lama <input name="lama" type="password" required></label>
        <label>Password baru (min. 6) <input name="baru" type="password" minlength="6" required></label>
        <label>Konfirmasi <input name="baru_confirmation" type="password" required></label>
        <button class="btn">Ubah Password</button>
    </form>
</div>

<div class="box" style="margin-top:12px">
    <h4>Alamat Pengiriman</h4>
    @foreach($user->addresses as $a)
    <div class="rv row sp">
        <span><b>{{ $a->label }}</b> @if($a->utama)<span class="tag">Utama</span>@endif<br>{{ $a->teks }}</span>
        <span class="row">
            @unless($a->utama)
                <form method="POST" action="{{ route('profile.address.primary', $a) }}">
                    @csrf @method('PATCH')
                    <button class="btn o s">Jadikan utama</button>
                </form>
            @endunless
            <form method="POST" action="{{ route('profile.address.destroy', $a) }}">
                @csrf @method('DELETE')
                <button class="btn d s">Hapus</button>
            </form>
        </span>
    </div>
    @endforeach

    <form method="POST" action="{{ route('profile.address.store') }}">
        @csrf
        <label>Label <input name="label" required placeholder="Rumah"></label>
        <label>Alamat lengkap <textarea name="teks" required></textarea></label>
        <button class="btn">Tambah Alamat</button>
    </form>
</div>

<!-- Kotak Hapus Akun -->
<div class="box" style="margin-top:12px; border-color: var(--er);">
    <h4 style="color: var(--er);">Hapus Akun</h4>
    <p class="mu sm" style="margin-bottom: 12px;">Setelah akun Anda dihapus, semua data akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
    
    <form method="POST" action="{{ route('profile.destroy_account') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini secara permanen?')">
        @csrf
        @method('DELETE')
        <button class="btn d" style="background: var(--er); color: white; border: none;">Hapus Akun Saya</button>
    </form>
</div>
@endsection