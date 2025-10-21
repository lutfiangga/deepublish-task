<?php

/*
|--------------------------------------------------------------------------
| UserController
|--------------------------------------------------------------------------
| Controller ini bertanggung jawab untuk mengelola data users.
| File ini menangani:
| - Menampilkan daftar user (DataTable)
| - Menambahkan user baru
| - Menampilkan detail user
| - Mengedit user
| - Menghapus user
|
| Fitur yang digunakan:
| - Menggunakan Yajra DataTables untuk AJAX server-side
| - Validasi input menggunakan UserRequest
| - Mengirimkan response JSON untuk AJAX
| - Menyisipkan tombol aksi (View/Edit/Delete) dengan ikon FontAwesome
*/

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * 🔹 Constructor
     * 
     * Bisa digunakan untuk middleware jika diperlukan
     */
    public function __construct()
    {
    }

    /**
     * 🔹 Menampilkan daftar User
     * 
     * Jika request AJAX:
     * - Mengambil semua user
     * - Menambahkan kolom action (View/Edit/Delete)
     * - Mengembalikan data dalam format JSON untuk DataTables
     * 
     * Jika bukan AJAX:
     * - Render view users.index
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" class="me-1 btn btn-info btn-sm showUsers"><i class="fa-regular fa-eye"></i> View</a>';
                    $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" class="edit btn btn-primary btn-sm editUsers"><i class="fa-regular fa-pen-to-square"></i> Edit</a>';
                    $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" class="btn btn-danger btn-sm deleteUsers"><i class="fa-solid fa-trash"></i> Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('users.index');
    }

    /**
     * 🔹 Menyimpan User Baru / Update User
     * 
     * Validasi input menggunakan UserRequest, kemudian updateOrCreate
     * user berdasarkan data input.
     * Mengembalikan response JSON.
     */
    public function store(UserRequest $request): JsonResponse
    {
        $data = $request->validated();
        User::updateOrCreate($data);
        return response()->json(['success' => 'User saved successfully.']);
    }

    /**
     * 🔹 Menampilkan detail User
     * 
     * Mengambil user berdasarkan ID dan mengembalikan response JSON
     */
    public function show($id): JsonResponse
    {
        $user = User::find($id);
        return response()->json($user);
    }

    /**
     * 🔹 Mengambil data User untuk edit
     * 
     * Mengambil user berdasarkan ID dan mengembalikan response JSON
     * untuk ditampilkan di modal edit
     */
    public function edit($id): JsonResponse
    {
        $user = User::find($id);
        return response()->json($user);
    }

    /**
     * 🔹 Menghapus User
     * 
     * Menghapus user berdasarkan ID
     * Mengembalikan response JSON sukses
     */
    public function destroy($id): JsonResponse
    {
        User::find($id)->delete();

        return response()->json(['success' => 'User deleted successfully.']);
    }
}
