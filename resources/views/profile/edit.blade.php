@extends('layouts.web')
@section('title', 'Profil Saya')
@section('no_error_summary', true)

@section('content')
<x-ui.page-header title="Profil & Alamat" subtitle="Kelola informasi akun, alamat pengiriman utama, dan keamanan." :crumbs="['Dashboard Saya' => route('akun.dashboard'), 'Profil' => null]" />

<div class="container-page grid grid-cols-1 gap-8 py-8 lg:grid-cols-[15rem_minmax(0,1fr)]">
    <aside>@include('web.partials.account-nav')</aside>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
        <form method="POST" action="{{ route('profile.update') }}" class="card card-body space-y-6" data-loading-on-submit data-reveal>
            @csrf @method('PATCH')

            @if (session('status') === 'profile-updated')
                <div class="alert alert-success" x-data="{ s: true }" x-show="s" x-init="setTimeout(() => s = false, 4000)" x-transition>
                    <x-heroicon-o-check-circle class="text-success-ink" /> Profil berhasil diperbarui.
                </div>
            @endif

            <section>
                <h2 class="text-lg">Informasi akun</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label">Nama</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" class="input @error('name') input-error @enderror">
                        <x-ui.field-error name="name" />
                    </div>
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="input @error('email') input-error @enderror">
                        <x-ui.field-error name="email" />
                    </div>
                    <div>
                        <label for="phone" class="label">No. telepon</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" class="input @error('phone') input-error @enderror">
                        <x-ui.field-error name="phone" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="label">Alamat pengiriman utama</label>
                        <textarea id="address" name="address" rows="3" autocomplete="street-address" class="textarea @error('address') input-error @enderror">{{ old('address', $user->address) }}</textarea>
                        <p class="hint">Alamat ini otomatis terisi saat checkout.</p>
                        <x-ui.field-error name="address" />
                    </div>
                </div>
            </section>

            <section class="border-t border-line pt-6">
                <h2 class="text-lg">Ganti password</h2>
                <p class="mt-1 text-sm text-ink-muted">Kosongkan bila tidak ingin mengganti password.</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label">Password baru</label>
                        <input id="password" type="password" name="password" autocomplete="new-password" class="input">
                        @unless (old('_delete'))<x-ui.field-error name="password" />@endunless
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Konfirmasi password baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="input">
                    </div>
                </div>
            </section>

            <div class="flex justify-end border-t border-line pt-6">
                <button type="submit" class="btn btn-primary"><span class="btn-spinner"></span> <x-heroicon-o-check class="btn-icon-default" /> Simpan perubahan</button>
            </div>
        </form>

        <div class="space-y-6">
            <div class="card card-body" data-reveal>
                <h2 class="text-base">Sesi akun</h2>
                <p class="mt-1 text-sm text-ink-muted">Keluar dari akun di perangkat ini.</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-secondary w-full"><x-heroicon-o-arrow-right-start-on-rectangle /> Keluar</button>
                </form>
            </div>

            <div class="card card-body border-danger/30" data-reveal x-data="{ confirm: {{ $errors->has('password') && old('_delete') ? 'true' : 'false' }} }">
                <h2 class="text-base text-danger-ink">Hapus akun</h2>
                <p class="mt-1 text-sm text-ink-muted">Setelah dihapus, akun dan data terkait tidak dapat dikembalikan.</p>
                <button type="button" class="btn btn-danger-ghost mt-4 w-full" x-show="!confirm" @click="confirm = true; $nextTick(() => $refs.pw.focus())">Hapus akun saya</button>
                <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 space-y-3" x-cloak x-show="confirm" x-transition>
                    @csrf @method('DELETE')
                    <input type="hidden" name="_delete" value="1">
                    <label for="delete-password" class="label">Masukkan password untuk konfirmasi</label>
                    <input id="delete-password" x-ref="pw" type="password" name="password" required autocomplete="current-password" class="input">
                    @if (old('_delete'))<x-ui.field-error name="password" />@endif
                    <div class="flex gap-2">
                        <button type="button" class="btn btn-secondary flex-1" @click="confirm = false">Batal</button>
                        <button type="submit" class="btn btn-danger flex-1">Hapus permanen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
