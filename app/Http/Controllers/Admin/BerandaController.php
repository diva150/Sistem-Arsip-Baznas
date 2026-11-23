<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function edit()
    {
        $content = DB::table('pengaturan_beranda')->pluck('value', 'key');
        return view('admin.beranda.edit', compact('content'));
    }

    public function update(Request $request)
    {
        $data = $request->validate(['judul' => 'required|string|max:120', 'deskripsi' => 'required|string|max:1000']);
        foreach ($data as $key => $value) DB::table('pengaturan_beranda')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
        ActivityLog::record('update', 'pengaturan', 'beranda', 'Memperbarui teks sambutan beranda.');
        return back()->with('success', 'Tampilan sambutan beranda berhasil diperbarui.');
    }
}
