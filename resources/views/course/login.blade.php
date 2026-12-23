@extends('layouts.app')

@section('title', 'Masuk Ruang Belajar — HAA Edu')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
        <div class="mb-6">
            <span class="inline-block bg-blue-50 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-md mb-2">
                Portal Peserta Kursus
            </span>
            <h1 class="text-xl font-extrabold text-slate-900">Masuk ke Ruang Belajar</h1>
            <p class="text-sm text-slate-500 mt-1">Gunakan Kode Invoice dan Password Akses yang tertera pada halaman pesanan lunas Anda.</p>
        </div>

        <form action="{{ route('course.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Invoice</label>
                <input type="text" name="invoice_code" value="{{ old('invoice_code', request('invoice')) }}" required
                    placeholder="Contoh: INV-20261129-XXXXX"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm uppercase font-mono">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password Ruang Belajar</label>
                <input type="password" name="course_password" required placeholder="Contoh: HAA-1234"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
            </div>

            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition">
                Masuk Ruang Belajar
            </button>
        </form>
    </div>
</div>
@endsection
