<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl">Dashboard</h1></x-slot>
    <div class="container-page py-10">
        <div class="card card-body">Anda sudah masuk. <a href="{{ route('akun.dashboard') }}" class="font-semibold text-brand-blue">Buka dashboard akun</a>.</div>
    </div>
</x-app-layout>
