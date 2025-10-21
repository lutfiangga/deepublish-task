<?php

/*
|--------------------------------------------------------------------------
| TaskController
|--------------------------------------------------------------------------
| Controller ini bertanggung jawab untuk mengelola data tasks.
| File ini menangani:
| - Menampilkan daftar task (DataTable)
| - Menambahkan task baru
| - Menampilkan detail task
| - Mengedit task
| - Menghapus task
|
| Fitur yang digunakan:
| - Memfilter data berdasarkan role (admin/user)
| - Menggunakan Yajra DataTables untuk AJAX server-side
| - Validasi input menggunakan TaskRequest
| - Mengirimkan response JSON untuk AJAX
| - Menyisipkan tombol aksi (View/Edit/Delete) dengan ikon FontAwesome
*/

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    /**
     * 🔹 Menampilkan daftar Task
     * 
     * Jika request AJAX:
     * - Mengambil semua task jika user role admin
     * - Hanya task milik user jika role user
     * - Menambahkan kolom action (View/Edit/Delete)
     * - Mengembalikan data dalam format JSON untuk DataTables
     * 
     * Jika bukan AJAX:
     * - Render view tasks.index
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $user = Auth::user();
            
            $data = $user->role === 'admin'
                ? Task::all()
                : Task::where('user_id', $user->id)->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" class="me-1 btn btn-info btn-sm showTasks"><i class="fa-regular fa-eye"></i> View</a>';
                    $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" class="edit btn btn-primary btn-sm editTasks"><i class="fa-regular fa-pen-to-square"></i> Edit</a>';
                    $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" class="btn btn-danger btn-sm deleteTasks"><i class="fa-solid fa-trash"></i> Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('tasks.index');
    }

    /**
     * 🔹 Menyimpan Task Baru / Update Task
     * 
     * Validasi input menggunakan TaskRequest, kemudian updateOrCreate
     * task berdasarkan data input dan user_id saat ini.
     * Mengembalikan response JSON.
     */
    public function store(TaskRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id() ?? 1;
        Task::updateOrCreate($data);
        return response()->json(['success' => 'Task saved successfully.']);
    }

    /**
     * 🔹 Menampilkan detail Task
     * 
     * Mengambil task berdasarkan ID dan mengembalikan response JSON
     */
    public function show($id): JsonResponse
    {
        $task = Task::find($id);
        return response()->json($task);
    }

    /**
     * 🔹 Mengambil data Task untuk edit
     * 
     * Mengambil task berdasarkan ID dan mengembalikan response JSON
     * untuk ditampilkan di modal edit
     */
    public function edit($id): JsonResponse
    {
        $task = Task::find($id);
        return response()->json($task);
    }

    /**
     * 🔹 Menghapus Task
     * 
     * Menghapus task berdasarkan ID
     * Mengembalikan response JSON sukses
     */
    public function destroy($id): JsonResponse
    {
        Task::find($id)->delete();

        return response()->json(['success' => 'Task deleted successfully.']);
    }
}
