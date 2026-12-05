@extends('layouts.app')
@section('title', 'Profil, Gmail & Kata Sandi — SIP-Bidan Evi')
@section('header_title', 'Pengaturan Akun & Profil')

@section('content')
    <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">
        {{-- Kartu Foto & Ringkasan Akun --}}
        <section class="card card--flush scroll-reveal lg:col-span-1">
            <div class="card__head">
                <div>
                    <span class="eyebrow">Identitas Visual</span>
                    <h2 class="section-title text-[1.1rem]">Foto Profil</h2>
                </div>
                <span class="badge badge-umum">{{ $user->roleLabel() }}</span>
            </div>

            <div class="card__body" x-data="{ preview: null }">
                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="name" value="{{ $user->name }}">
                    <input type="hidden" name="email" value="{{ $user->email }}">
                    <input type="hidden" name="jabatan" value="{{ $user->jabatan }}">

                    <div class="flex flex-col items-center gap-4 text-center">
                        <div class="relative">
                            <template x-if="preview">
                                <img :src="preview" alt="Pratinjau foto profil"
                                     class="h-28 w-28 rounded-full object-cover ring-4 ring-pine/10">
                            </template>
                            <template x-if="!preview">
                                <div>
                                    @if($user->foto_profil)
                                        <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto {{ $user->name }}"
                                             class="h-28 w-28 rounded-full object-cover ring-4 ring-pine/10">
                                    @else
                                        <div class="grid h-28 w-28 place-items-center rounded-full bg-pine-wash font-serif text-4xl text-pine ring-4 ring-pine/10">
                                            {{ strtoupper(substr($user->name ?? 'E', 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            </template>
                        </div>

                        <div>
                            <p class="text-[.92rem] font-semibold text-ink">{{ $user->name }}</p>
                            <p class="mt-0.5 font-mono text-[.64rem] text-stone-500">{{ $user->jabatan ?: 'SIPB 441/06/D.15/SIPB/2018' }}</p>
                        </div>

                        <div class="w-full space-y-2">
                            <label for="foto_profil" class="btn btn-outline w-full cursor-pointer">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 16V4m0 0L8 8m4-4l4 4"/></svg>
                                Pilih Foto dari Galeri
                            </label>
                            <input id="foto_profil" type="file" name="foto_profil" accept="image/*" class="sr-only"
                                   @change="preview = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : null">
                            <button x-show="preview" x-cloak type="submit" class="btn btn-primary w-full">
                                Simpan Foto Baru
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-5 space-y-2 rounded-xl border border-sand bg-linen/50 p-3">
                    <div class="flex items-center justify-between gap-2 text-[.7rem]">
                        <span class="text-stone-500">Gmail / Email</span>
                        <span class="truncate font-mono text-[.64rem] text-stone-700">{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 text-[.7rem]">
                        <span class="text-stone-500">Peran Login</span>
                        <span class="badge badge-umum">{{ $user->roleLabel() }}</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Kolom Kanan: Ganti Profil & Gmail + Ganti Kata Sandi --}}
        <div class="space-y-5 lg:col-span-2">
            {{-- Form Data Akun & Gmail --}}
            <section class="card scroll-reveal">
                <div class="card__head">
                    <div>
                        <span class="eyebrow">Data &amp; Email Login</span>
                        <h2 class="section-title text-[1.1rem]">Informasi Profil &amp; Ganti Gmail</h2>
                    </div>
                </div>

                <form action="{{ route('profil.update') }}" method="POST" class="card__body space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="field">
                            <label class="label" for="name">Nama Lengkap &amp; Gelar <span class="text-clay">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="input" placeholder="Contoh: Evi Yuzana Ihsan, Amd.Keb">
                        </div>
                        <div class="field">
                            <label class="label" for="email">Gmail / Email Login <span class="text-clay">*</span></label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="input font-mono text-[.78rem]" placeholder="contoh@gmail.com">
                        </div>
                    </div>

                    <div class="field">
                        <label class="label" for="jabatan">Jabatan / Nomor SIPB</label>
                        <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                               class="input font-mono text-[.75rem]" placeholder="SIPB: 441/06/D.15/SIPB/2018">
                    </div>

                    <div class="flex justify-end border-t border-sand/70 pt-4">
                        <button type="submit" class="btn btn-primary">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Simpan Profil &amp; Gmail
                        </button>
                    </div>
                </form>
            </section>

            {{-- Form Ganti Kata Sandi --}}
            <section class="card scroll-reveal">
                <div class="card__head">
                    <div>
                        <span class="eyebrow">Keamanan Akun</span>
                        <h2 class="section-title text-[1.1rem]">Ganti Kata Sandi</h2>
                    </div>
                </div>

                <form action="{{ route('profil.password') }}" method="POST" class="card__body space-y-4"
                      x-data="{ showOld: false, showNew: false }">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label class="label" for="current_password">Kata Sandi Saat Ini <span class="text-clay">*</span></label>
                        <div class="relative">
                            <input id="current_password" :type="showOld ? 'text' : 'password'" name="current_password" required
                                   class="input pr-10" placeholder="Masukkan kata sandi lama">
                            <button type="button" @click="showOld = !showOld" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-mono text-stone-400 hover:text-ink">
                                <span x-text="showOld ? 'Tutup' : 'Lihat'">Lihat</span>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="field">
                            <label class="label" for="new_password">Kata Sandi Baru <span class="text-clay">*</span></label>
                            <div class="relative">
                                <input id="new_password" :type="showNew ? 'text' : 'password'" name="password" required minlength="6"
                                       class="input pr-10" placeholder="Minimal 6 karakter">
                                <button type="button" @click="showNew = !showNew" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-mono text-stone-400 hover:text-ink">
                                    <span x-text="showNew ? 'Tutup' : 'Lihat'">Lihat</span>
                                </button>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="password_confirmation">Konfirmasi Kata Sandi Baru <span class="text-clay">*</span></label>
                            <input id="password_confirmation" :type="showNew ? 'text' : 'password'" name="password_confirmation" required minlength="6"
                                   class="input" placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-sand/70 pt-4">
                        <button type="submit" class="btn btn-outline">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 118 0v3"/></svg>
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </section>

            {{-- Khusus Bidan Utama: Kelola Akun Asisten --}}
            @if($user->isBidan() && $daftarAkun->count())
                <section class="card scroll-reveal">
                    <div class="card__head">
                        <div>
                            <span class="eyebrow">Manajemen Akses</span>
                            <h2 class="section-title text-[1.1rem]">Kelola Akun Bidan &amp; Asisten</h2>
                        </div>
                        <span class="badge bg-pine-wash text-pine">{{ $daftarAkun->count() }} Akun</span>
                    </div>
                    <div class="card__body space-y-4">
                        @foreach($daftarAkun as $akun)
                            <form action="{{ route('profil.akun.update', $akun->id) }}" method="POST"
                                  class="rounded-xl border border-sand bg-linen/40 p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                                @csrf
                                @method('PUT')
                                <div class="field">
                                    <label class="label">Nama ({{ $akun->roleLabel() }})</label>
                                    <input type="text" name="name" value="{{ $akun->name }}" required class="input text-xs">
                                </div>
                                <div class="field">
                                    <label class="label">Gmail / Email</label>
                                    <input type="email" name="email" value="{{ $akun->email }}" required class="input font-mono text-xs">
                                </div>
                                <div class="field">
                                    <label class="label">Password Baru (Opsional)</label>
                                    <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tetap" class="input text-xs">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Akun</button>
                            </form>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
