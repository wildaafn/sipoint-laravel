<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TeacherExport;
use App\Exports\TeacherTemplateExport;
use App\Imports\TeacherImport;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Teacher::with('user');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');
        $allowedSorts = ['name', 'nip'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        }

        $teachers = $query->paginate(10)->withQueryString();
        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|unique:teachers,nip',
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email' => 'nullable|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nip.unique' => 'Kode Guru Mapel sudah terdaftar.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah terdaftar.',
            'email.unique' => 'Email sudah digunakan untuk akun lain.',
            'roles.required' => 'Pilih minimal satu peran (role).',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'] ?? null,
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole($validated['roles']);

            Teacher::create([
                'nip' => $validated['nip'],
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'],
                'user_id' => $user->id,
            ]);
        });

        return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $teacher->load('user');
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $teacher->load('user');
        $validated = $request->validate([
            'nip' => 'nullable|string|unique:teachers,nip,' . $teacher->id,
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,' . ($teacher->user_id ?? 'NULL'),
            'email' => 'nullable|email|unique:users,email,' . ($teacher->user_id ?? 'NULL'),
            'phone' => 'nullable|string|max:20',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'nip.unique' => 'Kode Guru Mapel sudah terdaftar.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah terdaftar.',
            'email.unique' => 'Email sudah digunakan untuk akun lain.',
            'roles.required' => 'Pilih minimal satu peran (role).',
        ]);

        DB::transaction(function () use ($validated, $teacher) {
            if ($teacher->user) {
                $teacher->user->update([
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'] ?? null,
                ]);

                if (!empty($validated['password'])) {
                    $teacher->user->update(['password' => Hash::make($validated['password'])]);
                }

                $teacher->user->syncRoles($validated['roles']);
            }

            $teacher->update([
                'nip' => $validated['nip'],
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'],
            ]);
        });

        return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            if ($teacher->user) {
                $teacher->user->delete();
            }
            $teacher->delete();
        });

        return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new TeacherExport, 'data_guru.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new TeacherImport, $request->file('file'));
            return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil diimpor!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $messages = [];
            foreach ($failures as $failure) {
                $messages[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return redirect()->route('teachers.index')->withErrors($messages);
        } catch (\Exception $e) {
            return redirect()->route('teachers.index')->withErrors('Terjadi kesalahan saat impor data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new TeacherTemplateExport, 'template_guru.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }
}
