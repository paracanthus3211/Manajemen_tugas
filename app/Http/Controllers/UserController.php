<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exports\UserExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Data User',
            'user' => User::orderBy('jabatan', 'asc')->get(),
        );
        return view('admin/user/index', $data);
    }
    public function create()
    {
        $data = array(
            'title' => 'Tambah Data User',


        );
        return view('admin/user/create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|unique:users,email',
            'jabatan' => 'required',
            'password' => 'required|confirmed|min:8',
        ], [
            'nama.required' => 'Nama Tidak Boleh Kosong',
            'email.required' => 'Email Tidak Boleh Kosong',
            'email.unique' => 'Email Sudah Ada',
            'jabatan.required' => 'Jabatan Harus Dipilih',
            'password.required' => 'Password Harus Di Isi',
            'password.confirmed' => 'Password Tidak Sama',
            'password.min' => 'Password Minimal 8 Karakter',
        ]);

        $user = new User();
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->jabatan = $request->jabatan;
        $user->password = Hash::make($request->password);
        $user->is_tugas = false;
        $user->save();

        return redirect()->route('user')->with('success', 'Data berhasil di tambahkan');
    }

    public function edit($id)
    {
        $data = array(
            'title' => 'Edit Data User',
            'user' => User::findOrFail($id),
        );
        return view('admin/user/edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'jabatan' => 'required',
            'password' => 'nullable|confirmed|min:8',
        ], [
            'nama.required' => 'Nama Tidak Boleh Kosong',
            'email.required' => 'Email Tidak Boleh Kosong',
            'email.email' => 'Format Email Tidak Valid',
            'email.unique' => 'Email Sudah Ada',
            'jabatan.required' => 'Jabatan Harus Dipilih',
            'password.confirmed' => 'Password Tidak Sama',
            'password.min' => 'Password Minimal 8 Karakter',
        ]);

        $user = User::with('tugas')->findOrFail($id);
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->jabatan = $request->jabatan;

        if ($request->jabatan == 'Admin') {
            $user->is_tugas = false;
            $user->tugas()->delete();
        }

        // kalau password diisi, baru update
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('user')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('success', 'Data berhasil dihapus');
    }

    public function excel()
    {
        $fileName = now()->format('d-m-Y H.i.s');
        return Excel::download(new UserExport, 'DataUser_' . $fileName . '.xlsx');
    }

    public function pdf()
    {
        $fileName = now()->format('d-m-Y H.i.s');
        $data = array(
            'user' => User::get(),
            'tanggal' => now()->format('d-m-Y'),
            'jam' => now()->format('H:i:s'),
        );

        $pdf = Pdf::loadView('admin/user/pdf', $data);
        return $pdf->setPaper('a4', 'landscape')->stream('DataUser_' . $fileName . '.pdf');
    }
}

