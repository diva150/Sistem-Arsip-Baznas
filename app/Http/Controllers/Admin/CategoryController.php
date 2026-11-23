<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterCategory;
use App\Models\ActivityLog;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterCategory::query();

        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }

        if ($request->filled('group')) {
            $query->where('group', $request->group);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        $categories = $query->orderBy('bidang')->orderBy('group')->paginate(20)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bidang' => 'required|string|max:20',
            'group' => 'required|string|max:50',
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');
        $cat = MasterCategory::create($data);

        ActivityLog::record(
            'create',
            'pengaturan',
            (string) $cat->id,
            "Menambahkan kategori master: {$cat->name} (Bidang {$cat->bidang} / {$cat->group})."
        );

        return back()->with('success', 'Kategori master berhasil ditambahkan.');
    }

    public function update(Request $request, MasterCategory $category)
    {
        $data = $request->validate([
            'bidang' => 'required|string|max:20',
            'group' => 'required|string|max:50',
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');
        $category->update($data);

        ActivityLog::record(
            'update',
            'pengaturan',
            (string) $category->id,
            "Memperbarui kategori master: {$category->name}."
        );

        return back()->with('success', 'Kategori master berhasil diperbarui.');
    }

    public function destroy(MasterCategory $category)
    {
        $name = $category->name;
        $category->delete();

        ActivityLog::record(
            'delete',
            'pengaturan',
            (string) $category->id,
            "Menghapus kategori master: {$name}."
        );

        return back()->with('success', "Kategori {$name} berhasil dihapus.");
    }
}
