<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // ============================================
    // TAMPILKAN SEMUA DATA + FITUR PENCARIAN
    // ============================================
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::when($search, function ($query, $search) {
                return $query->where('username', 'like', "%{$search}%")
                             ->orWhere('nama_depan', 'like', "%{$search}%")
                             ->orWhere('nama_belakang', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('user.index', compact('users'));
    }


    // ============================================
    // FORM TAMBAH DATA
    // ============================================
    public function create()
    {
        $roles = Role::all();
        return view('user.create', compact('roles'));
    }


    // ============================================
    // SIMPAN DATA BARU
    // ============================================
    public function store(Request $request)
    {
        $request->validate([
            'username'      => 'required|string|unique:users,username',
            'nama_depan'    => 'required|string',
            'nama_belakang' => 'required|string',
            'role'          => 'required|string|exists:roles,name',
            'password'      => [
                'required',
                'string',
                'min:6',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'
            ],
        ], [
            'username.required'      => 'Username wajib diisi.',
            'nama_depan.required'    => 'Nama depan wajib diisi.',
            'nama_belakang.required' => 'Nama belakang wajib diisi.',
            'role.required'          => 'Role wajib diisi.',
            'password.required'      => 'Password wajib diisi.',
            'password.min'           => 'Password minimal 6 karakter.',
            'password.regex'         => 'Password harus ada huruf besar, huruf kecil, angka, dan simbol.',
        ]);

        $user = User::create([
            'username'      => $request->username,
            'nama_depan'    => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
            'password'      => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }


    // ============================================
    // FORM EDIT DATA
    // ============================================
    public function edit(int $id)
    {
        $user  = User::findOrFail($id);
        $roles = Role::all();

        return view('user.edit', compact('user', 'roles'));
    }


    // ============================================
    // UPDATE DATA
    // ============================================
    public function update(Request $request,int $id)
    {
        $user = User::findOrFail($id);

        // Validasi dasar (password tidak wajib diisi)
        $rules = [
            'username'      => 'required|unique:users,username,' . $id,
            'nama_depan'    => 'required|string',
            'nama_belakang' => 'required|string',
            'role'          => 'required|string|exists:roles,name',
        ];

        // Validasi jika password DIISI
        if ($request->filled('password')) {
            $rules['password'] = [
                'string',
                'min:6',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'
            ];
        }

        $request->validate($rules, [
            'password.regex' => 'Password harus ada huruf kecil, huruf besar, angka, dan simbol.',
        ]);

        // Data update tanpa password dulu
        $data = [
            'username'      => $request->username,
            'nama_depan'    => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang,
        ];

        // Jika password diisi → update
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Update user
        $user->update($data);

        // Update role
        $user->syncRoles($request->role);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui.');
    }


    // ============================================
    // HAPUS DATA
    // ============================================
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }


    // ============================================
    // DETAIL USER
    // ============================================
    public function show(int $id)
    {
        $user = User::findOrFail($id);
        return view('user.show', compact('user'));
    }
}
