<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\delete;

class AdminController extends Controller
{
    // kelola admin
    public function admin()
    {
        $admin = Admin::get();
        return view('dashboard.admin.index', compact('admin'));
    }

    public function create()
    {
        return view('dashboard.admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:admins',
            'password'  => 'required|string|min:8'
        ]);

        Admin::create([
            'nama'  => $request->nama,
            'email' => $request->email,
            'password'  => Hash::make($request->password),
        ]);

        return redirect()->route('admin.index')->with('success', 'Data admin berhasil disimpan');
    }

    public function edit(String $id)
    {
        $admins = Admin::find($id);
        return view('dashboard.admin.edit', compact('admins'));
    }

    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:admins',
            'password'  => 'required|string|min:8'
        ]);

        $admin->update([
            'nama'  => $request->nama,
            'email' => $request->email,
            'password'  => Hash::make($request->password),
        ]);

        return redirect()->route('admin.index')->with('success', 'Data admin berhasil diperbarui');
    }

    public function destroy(String $id)
    {
        $admin = Admin::find($id);
        $admin->delete();

        return redirect()->route('admin.index')->with('success', 'Data admin berhasil dihapus');
    }
}
