@extends('layouts.app') {{-- Asumsi Anda menggunakan layout bernama 'layouts.app' --}}

@section('title', 'Profil Pengguna')

@section('content')
<div class="container mx-auto p-4 sm:p-8">
    <div class="max-w-xl mx-auto bg-white shadow-xl rounded-lg p-6 sm:p-10">
        <!-- Header -->
        <h1 class="text-3xl font-bold text-gray-900 mb-6 border-b pb-2">
            Profil Saya
        </h1>

        <!-- Notifikasi Login/Role -->
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-8 rounded-lg" role="alert">
            <p class="font-bold">Selamat datang kembali!</p>
            <p>Anda saat ini login sebagai: <span class="font-semibold">{{ Auth::user()->name }}</span> (Role: {{ Auth::user()->role ?? 'User' }})</p>
        </div>

        <!-- Detail Profil -->
        <div class="space-y-4">
            <!-- Nama -->
            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-500">Nama Lengkap</span>
                    <span class="text-lg font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                </div>
            </div>

            <!-- Email -->
            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-500">Alamat Email</span>
                    <span class="text-lg font-semibold text-gray-800">{{ Auth::user()->email }}</span>
                </div>
            </div>
            
            <!-- Peran (Role) -->
            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-7 0V4a2 2 0 012-2h4a2 2 0 012 2v2m-7 0h7" />
                </svg>
                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-500">Peran Akun</span>
                    <span class="text-lg font-semibold text-green-600 uppercase">{{ Auth::user()->role ?? 'User' }}</span>
                </div>
            </div>
        </div>

        <!-- Tombol Logout -->
        <div class="mt-8 pt-6 border-t">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition duration-200 shadow-md">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
