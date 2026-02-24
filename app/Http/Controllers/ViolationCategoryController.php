<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ViolationCategory;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ViolationCategoryExport;
use App\Exports\ViolationCategoryTemplateExport;
use App\Imports\ViolationCategoryImport;

class ViolationCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ViolationCategory::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter: Type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Sorting
        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');
        $allowedSorts = ['name', 'points', 'type'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        }

        $categories = $query->paginate(10)->withQueryString();
        return view('violation-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('violation-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:ringan,sedang,berat',
            'points' => 'required|integer|min:0',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'type.required' => 'Tipe pelanggaran wajib dipilih.',
            'points.required' => 'Poin wajib diisi.',
            'points.integer' => 'Poin harus berupa angka.',
        ]);

        ViolationCategory::create($validated);

        return redirect()->route('violation-categories.index')->with('success', 'Kategori Pelanggaran berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ViolationCategory $violationCategory)
    {
        return view('violation-categories.edit', compact('violationCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ViolationCategory $violationCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:ringan,sedang,berat',
            'points' => 'required|integer|min:0',
        ]);

        $violationCategory->update($validated);

        return redirect()->route('violation-categories.index')->with('success', 'Kategori Pelanggaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ViolationCategory $violationCategory)
    {
        $violationCategory->delete();

        return redirect()->route('violation-categories.index')->with('success', 'Kategori Pelanggaran berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new ViolationCategoryExport, 'data_katalog_pelanggaran.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new ViolationCategoryImport, $request->file('file'));
            return redirect()->route('violation-categories.index')->with('success', 'Katalog Pelanggaran berhasil diimpor!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $messages = [];
            foreach ($failures as $failure) {
                $messages[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return redirect()->route('violation-categories.index')->withErrors($messages);
        } catch (\Exception $e) {
            return redirect()->route('violation-categories.index')->withErrors('Terjadi kesalahan saat impor data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new ViolationCategoryTemplateExport, 'template_katalog_pelanggaran.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }
}
