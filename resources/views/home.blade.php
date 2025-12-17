@extends('layouts.base')

@section('title', 'Beranda')
@section('menuberanda', 'font-bold')

@section('content')
<div class="container mx-auto mt-10 px-4 mb-10">
    
    {{-- Card Dashboard --}}
    <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Dashboard Sistem Kepegawaian</h5>
        <p class="mb-3 font-normal text-gray-700">Ringkasan data kepegawaian terkini.</p>
        
        {{-- AREA CHART --}}
        <div class="mt-8 mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik Pegawai per Jabatan</h3>
            <div class="w-full md:w-3/4 mx-auto bg-gray-50 p-4 rounded-lg border">
                <canvas id="myChart"></canvas>
            </div>
        </div>

        {{-- AREA MENU --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            {{-- Menu Pekerjaan --}}
            <a href="{{ route('pekerjaan.index') }}" class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-hover hover:bg-gray-100">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Menu Pekerjaan</h5>
                <p class="font-normal text-gray-700">Kelola data jabatan dan deskripsi pekerjaan.</p>
            </a>
            
            {{-- Menu Pegawai --}}
            <a href="{{ route('pegawai.index') }}" class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-hover hover:bg-gray-100">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Menu Pegawai</h5>
                <p class="font-normal text-gray-700">Kelola data pegawai, alamat, dan jabatan.</p>
            </a>
        </div>
    </div>
</div>
@endsection

{{-- JAVASCRIPT BUAT CHART --}}
@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Memastikan script berjalan setelah halaman siap
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('myChart');

        // Mengambil data dari Controller
        const labels = {!! json_encode($labels) !!};
        const data = {!! json_encode($counts) !!};

        // Cek di Console Browser klo data kosong
        console.log('Labels:', labels);
        console.log('Data:', data);

        new Chart(ctx, {
            type: 'bar', 
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Pegawai',
                    data: data,
                    borderWidth: 1,
                    backgroundColor: 'rgba(192, 57, 43, 0.6)', // Warna Merah UGM
                    borderColor: 'rgba(192, 57, 43, 1)',
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1 // Agar angka sumbu Y bulat
                        }
                    }
                }
            }
        });
    });
</script>
@endpush