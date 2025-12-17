<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule; // Tambahkan ini untuk validasi unique email

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('pekerjaan')->paginate(5);
        return view('pegawai.index', compact('pegawai'));
    }

    public function add() {
        $pekerjaan = Pekerjaan::all();
        return view('pegawai.add', compact('pekerjaan'));
    }

    // STORE (SIMPAN BARU)
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'email' => 'required|email|unique:pegawai,email', // Validasi Email Unik
            'gender' => 'required|in:male,female', // Validasi Gender
            'pekerjaan_id' => 'required|exists:pekerjaan,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = new Pegawai();
        $data->nama = $request->nama;
        $data->email = $request->email;       // GANTI Telepon jadi Email
        $data->gender = $request->gender;     // GANTI Alamat jadi Gender
        $data->pekerjaan_id = $request->pekerjaan_id;
        $data->is_active = true;              // Default aktif

        if ($data->save()) {
            return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil ditambahkan');
        } else {
            return redirect()->route('pegawai.index')->with('error', 'Gagal menyimpan data');
        }
    }

    public function edit($id) {
        $data = Pegawai::findOrFail($id);
        $pekerjaan = Pekerjaan::all();
        return view('pegawai.edit', compact('data', 'pekerjaan'));
    }

    // UPDATE (SIMPAN PERUBAHAN)
    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'nama' => 'required|string',
            // Validasi unik email, tapi kecualikan ID pegawai ini sendiri
            'email' => ['required', 'email', Rule::unique('pegawai')->ignore($request->id)],
            'gender' => 'required|in:male,female',
            'pekerjaan_id' => 'required|exists:pekerjaan,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = Pegawai::findOrFail($request->id);
        $data->nama = $request->nama;
        $data->email = $request->email;
        $data->gender = $request->gender;
        $data->pekerjaan_id = $request->pekerjaan_id;

        if ($data->save()) {
            return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil diperbarui');
        } else {
            return redirect()->route('pegawai.index')->with('error', 'Gagal update data');
        }
    }

    public function destroy($id) {
        Pegawai::findOrFail($id)->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil dihapus');
    }
}