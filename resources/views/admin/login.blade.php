@extends('layouts.app')

@section('title', 'Login Admin — HAA Edu')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
        <h1 class="text-xl font-extrabold text-slate-900 mb-1">Login Pengelola Toko</h1>
        <p class="text-sm text-slate-500 mb-6">Masuk untuk mengelola katalog produk dan transaksi.</p>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email Admin</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat sesi saya
            </label>

            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition">
                Masuk ke Dasbor
            </button>
        </form>
    </div>
</div>
@endsection
