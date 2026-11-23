@extends('layouts.app')

@section('title', 'Kategori & Master Data - SIMBAZ')
@section('page_title', 'Master Data Kategori Program & Arsip')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-tags-fill me-1"></i> Pengaturan Master Data
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Kategori Program & Klasifikasi Arsip</h3>
                    <p class="mb-0 text-white-50 small">Kelola master data kategori program penyaluran, jenis bencana, bantuan ekonomi, dan klasifikasi naskah dinas.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Master Data Kategori:</strong>
            <span>Halaman ini digunakan untuk mengelola referensi program dan klasifikasi yang digunakan pada formulir input Bidang 1 hingga Bidang 4 (misal: jenis program ekonomi mustahik, ragam bencana, atau jenis dokumen). Menambahkan kategori di sini akan langsung memunculkannya pada pilihan formulir amil di bidang terkait.</span>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Add Category Form -->
        <div class="col-lg-4">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-3" style="color: var(--baznas-dark-green);">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kategori Master
                </h5>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Bidang Terkait <span class="text-danger">*</span></label>
                        <select name="bidang" class="form-select" required>
                            <option value="2">Bidang 2 (Distribusi & Pendayagunaan)</option>
                            <option value="1">Bidang 1 (Pengumpulan)</option>
                            <option value="3">Bidang 3 (Keuangan)</option>
                            <option value="4">Bidang 4 (Administrasi)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kelompok / Grup <span class="text-danger">*</span></label>
                        <select name="group" class="form-select" required>
                            <option value="jenis_bencana">Jenis Bencana (Kebakaran, Banjir, dll)</option>
                            <option value="program_ekonomi">Program Ekonomi (Z-Mart, Z-Chicken, dll)</option>
                            <option value="jenis_bantuan_ekonomi">Jenis Bantuan Ekonomi (Modal, Pelatihan, dll)</option>
                            <option value="program_kesehatan">Program Kesehatan (Stunting, Faskes)</option>
                            <option value="program_pendidikan">Program Pendidikan (Beasiswa, Sarana)</option>
                            <option value="kategori_dokumen">Kategori Dokumen Administrasi (SK, SOP, dll)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kode Kategori (Opsional)</label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: EKO-NEW">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Kategori / Program <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Z-Auto / Bengkel Mustahik">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Deskripsi / Uraian</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Uraian singkat tujuan kategori program"></textarea>
                    </div>
                    <button type="submit" class="btn btn-baznas w-100">
                        <i class="bi bi-save me-1"></i> Simpan Kategori Baru
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Categories List -->
        <div class="col-lg-8">
            <div class="card card-custom p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                    <h5 class="fw-bold mb-0" style="color: var(--baznas-dark-green);">
                        <i class="bi bi-card-list me-1"></i> Daftar Kategori Terdaftar
                    </h5>
                    <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex gap-2">
                        <select name="group" class="form-select form-select-sm" onchange="this.form.submit()" style="min-height: 38px;">
                            <option value="">Semua Grup Kategori</option>
                            <option value="jenis_bencana" {{ request('group') == 'jenis_bencana' ? 'selected' : '' }}>Jenis Bencana</option>
                            <option value="program_ekonomi" {{ request('group') == 'program_ekonomi' ? 'selected' : '' }}>Program Ekonomi</option>
                            <option value="jenis_bantuan_ekonomi" {{ request('group') == 'jenis_bantuan_ekonomi' ? 'selected' : '' }}>Jenis Bantuan Ekonomi</option>
                            <option value="program_kesehatan" {{ request('group') == 'program_kesehatan' ? 'selected' : '' }}>Program Kesehatan</option>
                            <option value="program_pendidikan" {{ request('group') == 'program_pendidikan' ? 'selected' : '' }}>Program Pendidikan</option>
                            <option value="kategori_dokumen" {{ request('group') == 'kategori_dokumen' ? 'selected' : '' }}>Dokumen Administrasi</option>
                        </select>
                    </form>
                </div>

                <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
                @include('shared.bulk-delete-bar', [
                    'resource' => 'categories',
                    'label' => 'Kategori Dokumen'
                ])

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="categories">
                        <thead>
                            <tr style="background-color: #164D3A; color: #FFFFFF;">
                                <th class="text-center py-3 text-white" style="width: 40px;">
                                    <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                                </th>
                                <th class="ps-2 py-3 text-white">Bidang</th>
                                <th class="py-3 text-white">Grup</th>
                                <th class="py-3 text-white">Kode</th>
                                <th class="py-3 text-white">Nama Kategori</th>
                                <th class="py-3 text-white">Keterangan</th>
                                <th class="text-center pe-3 py-3 text-white" style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                                <tr>
                                    <td class="text-center py-3">
                                        <input type="checkbox" class="form-check-input check-item" value="{{ $cat->id }}">
                                    </td>
                                    <td class="ps-2 py-3"><span class="badge bg-light text-dark border fw-bold">B-{{ $cat->bidang }}</span></td>
                                    <td class="py-3"><code>{{ $cat->group }}</code></td>
                                    <td class="py-3 fw-bold text-muted">{{ $cat->code ?? '-' }}</td>
                                    <td class="py-3 fw-bold text-dark">{{ $cat->name }}</td>
                                    <td class="py-3 text-muted small">{{ Str::limit($cat->description, 45) }}</td>
                                    <td class="text-center pe-3 py-3">
                                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-tags fs-2 d-block mb-2 text-muted"></i>
                                        Belum ada kategori pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($categories->hasPages())
                    <div class="mt-4">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
