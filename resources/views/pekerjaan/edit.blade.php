@extends('layouts.base')

@section('title', 'Edit Pekerjaan')

@section('content')
<div class="container mx-auto mt-10 px-4">
    <h2 class="text-2xl font-bold mb-4">Edit Pekerjaan</h2>

    <form action="{{ route('pekerjaan.update') }}" method="POST" class="max-w-lg">
        @csrf
        <input type="hidden" name="id" value="{{ $data->id }}">
        <div class="mb-5">
            <label for="nama" class="block mb-2 text-sm font-medium text-gray-900">Nama Pekerjaan</label>
            <input type="text" id="nama" name="nama" value="{{ $data->nama }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
        </div>
        <div class="mb-5">
            <label for="deskripsi" class="block mb-2 text-sm font-medium text-gray-900">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" required>{{ $data->deskripsi }}</textarea>
        </div>
        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">Update</button>
        <a href="{{ route('pekerjaan.index') }}" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 ml-2">Batal</a>
    </form>
</div>
@endsection