<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule
;

class UserController extends Controller
{
    /**
     * Memastikan hanya user yang sudah login yang bisa mengakses controller ini.
     */

    /**
     * Menampilkan daftar user.
     */
    public function index(Request $request)
    {
    // Mulai query ke tabel User
    $query = User::query();

    // Jika ada inputan pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
    }

    // Ambil data (disarankan pakai paginate agar ringan)
    $users = $query->latest()->get(); // Bisa diganti ->paginate(10) jika data banyak

    return view('user.index', compact('users'));
    }

    /**
     * Menampilkan form untuk menambah user baru.
     */
    public function create()
    {
        abort_if(Auth::user()->role !== 'admin', 403, 'Hanya Admin yang dapat mengakses halaman ini.');

        return view('user.create');
    }

    /**
     * Menyimpan data user baru ke database.
     */
    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403, 'Hanya Admin yang dapat mengakses halaman ini.');
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'role'     => 'required|in:admin,kasir',
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.index')->with('success', 'User baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'role'  => 'required|in:admin,kasir',
        ]);

        if ($id == 1 && $request->role !== 'admin') {
            return redirect()->back()->withErrors([
                'role' => 'Akses Ditolak: Pangkat Admin Utama (Sistem) tidak dapat diturunkan.'
            ]);
        }
        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8'
            ]);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui!');
    }

    public function destroy($id)
    {
        abort_if(Auth::user()->role !== 'admin', 403, 'Hanya Admin yang dapat mengakses halaman ini.');

        $user = User::findOrFail($id);  
        if (Auth::id() === $user->id) {
            return redirect()->back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri!']);
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }
}