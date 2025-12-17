@extends('layouts.base')
@section('title', 'Tambah Pegawai')

@section('content')
<div class="container mx-auto mt-10 px-4">
    <h2 class="text-2xl font-bold mb-4">Tambah Pegawai Baru</h2>

    {{-- Tampilkan Error Validasi --}}
    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pegawai.store') }}" method="POST" class="max-w-lg">
        @csrf
        <div class="mb-5">
            <label class="block mb-2 text-sm font-medium text-gray-900">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
        </div>
        
        <div class="mb-5">
            <label class="block mb-2 text-sm font-medium text-gray-900">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
        </div>

        <div class="mb-5">
            <label class="block mb-2 text-sm font-medium text-gray-900">Gender</label>
            <select name="gender" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                <option value="">-- Pilih Gender --</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki (Male)</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan (Female)</option>
            </select>
        </div>

        <div class="mb-5">
            <label class="block mb-2 text-sm font-medium text-gray-900">Pekerjaan / Jabatan</label>
            <select name="pekerjaan_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                <option value="">-- Pilih Pekerjaan --</option>
                @foreach($pekerjaan as $p)
                    <option value="{{ $p->id }}" {{ old('pekerjaan_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="text-white bg-green-700 hover:bg-green-800 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">Simpan Data</button>
        <a href="{{ route('pegawai.index') }}" class="ml-2 text-gray-900 bg-white border border-gray-300 font-medium rounded-lg text-sm px-5 py-2.5">Batal</a>
    </form>
</div>
@endsection