@extends('layouts.app')

@php
    $canManage = auth()->user()->isAdmin() || auth()->user()->canEditBidang('2');
@endphp

@section('title', 'Daftar Rincian Harga Bahan - ' . $namaMustahik)
@section('page_title', 'Form Daftar Rincian Harga Bahan Mustahik')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Form Daftar Rincian Harga Bahan -->
    <div class="card page-header-card border-0 mb-3 text-white" style="overflow: hidden; border-radius: 12px;">
        <div class="card-body p-3 p-md-4 text-white">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => $bidang['key'], 'program' => $program['key'] ?? 'z_mart', 'table_id' => $table->id]) }}"
                           class="btn btn-sm btn-light fw-bold text-success px-2.5 py-1 shadow-xs">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Tabel Program
                        </a>
                        <span class="badge bg-warning text-dark px-3 py-1 fw-bold">
                            <i class="bi {{ $bidang['icon'] }} me-1"></i> {{ $bidang['full_label'] }}
                        </span>
                        <span class="badge bg-light text-dark px-2.5 py-1 fw-bold">
                            {{ $program['name'] ?? $table->nama_tabel }}
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-white" style="font-size: 1.55rem;">
                        <i class="bi bi-calculator-fill text-warning me-2"></i>DAFTAR RINCIAN HARGA BAHAN
                    </h3>
                    <p class="mb-0 text-white-50 small">
                        Mustahik Penerima Manfaat: <strong class="text-warning fs-6">{{ $namaMustahik }}</strong> (Baris #{{ $baris->urutan }})
                    </p>
                </div>

                <div class="col-lg-5 text-lg-end">
                    <!-- Navigasi Cepat Pindah ke Nama Mustahik Lain -->
                    <div class="d-inline-block text-start bg-white bg-opacity-10 p-2.5 rounded-3 border border-light border-opacity-25" style="min-width: 280px; max-width: 100%;">
                        <label class="form-label small fw-bold text-warning mb-1 d-block">
                            <i class="bi bi-people-fill me-1"></i>Pilih / Pindah Nama Mustahik Lain ({{ $siblingRows->count() }} Nama):
                        </label>
                        <select class="form-select form-select-sm fw-semibold"
                                onchange="if(this.value) window.location.href = this.value;">
                            @foreach($siblingRows as $sRow)
                                @php
                                    $sName = $sRow->data['Nama Lengkap Mustahik'] ?? ('Mustahik #' . $sRow->urutan);
                                    $sItems = $sRow->data['_items_bahan'] ?? [];
                                @endphp
                                <option value="{{ route('bidang2.berkas-program.baris.rincian', [$table->id, $sRow->id]) }}"
                                        @selected($sRow->id === $baris->id)>
                                    {{ $sRow->urutan }}. {{ $sName }} {{ !empty($sItems) ? '(✓ ' . count($sItems) . ' Bahan)' : '(Belum Diisi)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Utama Daftar Rincian Harga Bahan -->
    <form action="{{ route('bidang2.berkas-program.baris.rincian.save', [$table->id, $baris->id]) }}" method="POST" id="formRincianHargaBahan">
        @csrf
        <input type="hidden" name="submit_action" id="inputSubmitAction" value="save">

        <div class="row g-3">
            <!-- Kolom Kiri: Identitas Mustahik & Rincian Dana yang Dianggarkan -->
            <div class="col-lg-4">
                <div class="card card-custom border shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-person-vcard-fill text-success me-2"></i>1. Data Mustahik & Dana Dianggarkan
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">
                                Nama Lengkap Mustahik <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_mustahik" value="{{ old('nama_mustahik', $namaMustahik) }}"
                                   class="form-control fw-bold text-dark" required>
                            <div class="form-text">Nama diambil dari Tabel Arsip Data Mustahik.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">
                                Rincian Dana yang Dianggarkan (Rp) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white fw-bold">Rp</span>
                                <input type="text" name="dana_dianggarkan" id="inputDanaDianggarkan"
                                       value="{{ $danaDianggarkan > 0 ? number_format($danaDianggarkan, 0, ',', '.') : '' }}"
                                       class="form-control fw-bold fs-6 text-end input-rupiah"
                                       placeholder="Contoh: 5.000.000"
                                       autocomplete="off">
                            </div>
                            <div class="form-text">Masukkan plafon / rincian dana yang dianggarkan untuk mustahik ini.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">
                                Keterangan Rincian Dana yang Dianggarkan (Opsional)
                            </label>
                            <textarea name="catatan_anggaran" rows="2" class="form-control form-control-sm"
                                      placeholder="Contoh: Anggaran Bantuan Modal & Peralatan Usaha {{ $program['short_name'] ?? '' }}">{{ old('catatan_anggaran', $catatanAnggaran) }}</textarea>
                        </div>

                        <!-- Kotak Ringkasan Kalkulasi Total Otomatis -->
                        <div class="p-3 rounded-3 border" style="background-color: #F0FDF4; border-color: #86EFAC !important;">
                            <div class="small fw-bold text-uppercase text-success mb-2" style="letter-spacing: 0.5px;">
                                <i class="bi bi-calculator me-1"></i>Ringkasan Perhitungan Otomatis
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="small text-muted fw-semibold">Dana yang Dianggarkan:</span>
                                <span class="fw-bold text-dark" id="summaryDanaAnggaran">Rp 0</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="small text-muted fw-semibold">Total Harga Bahan (<span id="summaryCountBahan">0</span> Item):</span>
                                <span class="fw-bold text-success fs-5" id="summaryTotalBahan">Rp 0</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted fw-semibold">Sisa / Selisih Anggaran:</span>
                                <span class="fw-bold" id="summarySelisihAnggaran">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Daftar Kolom Bahan 1, 2, dst. + Harga di Samping Kanan Tiap Bahan -->
            <div class="col-lg-8">
                <div class="card card-custom border shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-list-Columns-reverse text-success me-2"></i>2. Daftar Rincian Bahan & Harga Satuan/Paket
                            </h6>
                            <small class="text-muted">Isi Bahan 1, Bahan 2, dan seterusnya beserta harga di samping kanan tiap bahan.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-baznas fw-bold px-3 shadow-xs" id="btnTambahKolomBahan">
                            <i class="bi bi-plus-circle-fill me-1 text-warning"></i> Tambah Bahan Baru
                        </button>
                    </div>

                    <div class="card-body p-3">
                        <!-- Header Kolom Bahan & Harga -->
                        <div class="row g-2 px-2 py-2 rounded mb-2 text-white fw-bold small d-none d-md-flex" style="background-color: #14532D;">
                            <div class="col-md-2">Kolom Bahan</div>
                            <div class="col-md-5">Nama / Rincian Bahan Kebutuhan</div>
                            <div class="col-md-4 text-end">Harga Bahan (Rp)</div>
                            <div class="col-md-1 text-center">Hapus</div>
                        </div>

                        <!-- Container Baris Bahan 1, 2, dst. -->
                        <div id="containerBarisBahan" class="d-flex flex-column gap-2">
                            @foreach($itemsBahan as $idx => $item)
                                @php
                                    $no = $idx + 1;
                                    $hargaVal = isset($item['harga']) && (float) $item['harga'] > 0
                                        ? number_format((float) $item['harga'], 0, ',', '.')
                                        : '';
                                @endphp
                                <div class="row g-2 align-items-center p-2 rounded border bg-light baris-bahan-item">
                                    <div class="col-md-2">
                                        <span class="badge bg-success text-white px-2.5 py-2 w-100 fw-bold fs-6 label-nomor-bahan">
                                            Bahan {{ $no }}
                                        </span>
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="bahan_nama[]" value="{{ $item['nama_bahan'] ?? '' }}"
                                               class="form-control fw-semibold input-nama-bahan"
                                               placeholder="Ketik nama / rincian Bahan {{ $no }}...">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white fw-bold text-success">Rp</span>
                                            <input type="text" name="bahan_harga[]" value="{{ $hargaVal }}"
                                                   class="form-control fw-bold text-end input-harga-bahan input-rupiah"
                                                   placeholder="0"
                                                   autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-1 text-end text-md-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-bahan px-2 py-1.5" title="Hapus Bahan Ini">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Tombol Cepat Tambah Bahan di Bawah Daftar -->
                        <div class="mt-3">
                            <button type="button" class="btn btn-sm btn-outline-success fw-bold w-100 py-2" id="btnTambahKolomBahanBawah" style="border-style: dashed !important; border-width: 2px !important;">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Baris Bahan Berikutnya (Bahan 1, 2, 3, dst.)
                            </button>
                        </div>

                        <!-- Baris Total Otomatis -->
                        <div class="mt-3 p-3 rounded-3 text-white d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-xs" style="background-color: #164D3A;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-calculator-fill text-warning fs-4"></i>
                                <div>
                                    <div class="fw-bold text-uppercase" style="letter-spacing: 0.5px;">TOTAL HARGA BAHAN (OTOMATIS)</div>
                                    <small class="text-white-50">Penjumlahan seluruh harga bahan di atas secara otomatis</small>
                                </div>
                            </div>
                            <div class="fs-4 fw-bold text-warning font-monospace" id="grandTotalBahanDisplay">
                                Rp 0
                            </div>
                        </div>
                    </div>

                    <!-- Footer Tombol Aksi: Simpan, Export Excel, dan Export Word Sekalian dengan Nama-Nama Lain -->
                    <div class="card-footer bg-white p-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => $bidang['key'], 'program' => $program['key'] ?? 'z_mart', 'table_id' => $table->id]) }}"
                           class="btn btn-light border fw-semibold px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>

                        <div class="d-flex flex-wrap gap-2">
                            <!-- Opsi 1: Simpan -->
                            <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm"
                                    onclick="document.getElementById('inputSubmitAction').value='save'">
                                <i class="bi bi-save2-fill me-1"></i> Simpan Rincian
                            </button>

                            <!-- Opsi 2: Simpan & Export Excel (.xlsx) -->
                            <button type="submit" class="btn btn-baznas fw-bold px-3 shadow-sm"
                                    onclick="document.getElementById('inputSubmitAction').value='export_excel'">
                                <i class="bi bi-file-earmark-excel-fill me-1 text-warning"></i> Simpan & Export Excel (.xlsx)
                            </button>

                            <!-- Opsi 3: Simpan & Export Word Lengkap Sekalian Semua Nama (.docx) -->
                            <button type="submit" class="btn btn-primary fw-bold px-3 shadow-sm"
                                    onclick="document.getElementById('inputSubmitAction').value='export_word_all'"
                                    title="Simpan rincian ini dan langsung ekspor dokumen Word (.docx) lengkap sekalian dengan nama-nama mustahik yang lain">
                                <i class="bi bi-file-earmark-word-fill me-1 text-warning"></i> Simpan & Export Word Lengkap Semua Nama (.docx)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('containerBarisBahan');
    const btnAddTop = document.getElementById('btnTambahKolomBahan');
    const btnAddBottom = document.getElementById('btnTambahKolomBahanBawah');
    const inputDana = document.getElementById('inputDanaDianggarkan');

    function parseRupiah(val) {
        if (!val) return 0;
        const digits = String(val).replace(/[^0-9]/g, '');
        return digits ? parseInt(digits, 10) : 0;
    }

    function formatRupiah(num) {
        const n = Math.abs(Math.round(num));
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function formatInputAsRupiah(inputEl) {
        const raw = parseRupiah(inputEl.value);
        inputEl.value = raw > 0 ? formatRupiah(raw) : (inputEl.value.trim() === '0' ? '0' : '');
    }

    function renumberAndCalculate() {
        const rows = container.querySelectorAll('.baris-bahan-item');
        let totalBahan = 0;
        let filledCount = 0;

        rows.forEach((row, index) => {
            const no = index + 1;
            const badge = row.querySelector('.label-nomor-bahan');
            const nameInput = row.querySelector('.input-nama-bahan');
            const priceInput = row.querySelector('.input-harga-bahan');

            if (badge) badge.textContent = 'Bahan ' + no;
            if (nameInput) nameInput.placeholder = 'Ketik nama / rincian Bahan ' + no + '...';

            const price = parseRupiah(priceInput ? priceInput.value : 0);
            totalBahan += price;
            if ((nameInput && nameInput.value.trim() !== '') || price > 0) {
                filledCount++;
            }
        });

        const danaAnggaran = parseRupiah(inputDana ? inputDana.value : 0);
        const selisih = danaAnggaran - totalBahan;

        const grandTotalEl = document.getElementById('grandTotalBahanDisplay');
        const sumDanaEl = document.getElementById('summaryDanaAnggaran');
        const sumTotalEl = document.getElementById('summaryTotalBahan');
        const sumCountEl = document.getElementById('summaryCountBahan');
        const sumSelisihEl = document.getElementById('summarySelisihAnggaran');

        if (grandTotalEl) grandTotalEl.textContent = 'Rp ' + formatRupiah(totalBahan);
        if (sumDanaEl) sumDanaEl.textContent = 'Rp ' + formatRupiah(danaAnggaran);
        if (sumTotalEl) sumTotalEl.textContent = 'Rp ' + formatRupiah(totalBahan);
        if (sumCountEl) sumCountEl.textContent = filledCount;

        if (sumSelisihEl) {
            const prefix = selisih < 0 ? '- Rp ' : 'Rp ';
            sumSelisihEl.textContent = prefix + formatRupiah(selisih);
            sumSelisihEl.className = 'fw-bold ' + (selisih < 0 ? 'text-danger' : 'text-primary');
        }
    }

    function attachRowEvents(row) {
        const priceInput = row.querySelector('.input-harga-bahan');
        const nameInput = row.querySelector('.input-nama-bahan');
        const btnDel = row.querySelector('.btn-hapus-bahan');

        priceInput?.addEventListener('input', function () {
            formatInputAsRupiah(this);
            renumberAndCalculate();
        });

        nameInput?.addEventListener('input', renumberAndCalculate);

        btnDel?.addEventListener('click', function () {
            const allRows = container.querySelectorAll('.baris-bahan-item');
            if (allRows.length <= 1) {
                // Kosongkan saja jika tinggal 1 baris
                if (nameInput) nameInput.value = '';
                if (priceInput) priceInput.value = '';
            } else {
                row.remove();
            }
            renumberAndCalculate();
        });
    }

    function addBahanRow() {
        const nextNo = container.querySelectorAll('.baris-bahan-item').length + 1;
        const div = document.createElement('div');
        div.className = 'row g-2 align-items-center p-2 rounded border bg-light baris-bahan-item';
        div.innerHTML = `
            <div class="col-md-2">
                <span class="badge bg-success text-white px-2.5 py-2 w-100 fw-bold fs-6 label-nomor-bahan">
                    Bahan ${nextNo}
                </span>
            </div>
            <div class="col-md-5">
                <input type="text" name="bahan_nama[]" value=""
                       class="form-control fw-semibold input-nama-bahan"
                       placeholder="Ketik nama / rincian Bahan ${nextNo}...">
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white fw-bold text-success">Rp</span>
                    <input type="text" name="bahan_harga[]" value=""
                           class="form-control fw-bold text-end input-harga-bahan input-rupiah"
                           placeholder="0"
                           autocomplete="off">
                </div>
            </div>
            <div class="col-md-1 text-end text-md-center">
                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-bahan px-2 py-1.5" title="Hapus Bahan Ini">
                    <i class="bi bi-trash-fill"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
        attachRowEvents(div);
        renumberAndCalculate();

        const newInput = div.querySelector('.input-nama-bahan');
        newInput?.focus();
    }

    container.querySelectorAll('.baris-bahan-item').forEach(attachRowEvents);

    inputDana?.addEventListener('input', function () {
        formatInputAsRupiah(this);
        renumberAndCalculate();
    });

    btnAddTop?.addEventListener('click', addBahanRow);
    btnAddBottom?.addEventListener('click', addBahanRow);

    renumberAndCalculate();
});
</script>
@endpush
@endsection
