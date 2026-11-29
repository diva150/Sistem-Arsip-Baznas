@php
    /** @var \App\Models\ArsipPendistribusian|null $arsip */
    $a = $arsip ?? null;
    $val = fn ($key, $default = null) => old($key, $a?->{$key} ?? $default);
    $dateVal = fn ($key, $default = null) => old($key, $a?->{$key}?->format('Y-m-d') ?? $default);
    $subValue = old('sub_kategori', $a?->sub_kategori ?? ($defaultSub ?? 'kemanusiaan_bencana'));
    $namaBencanaOptions = ['Kebakaran', 'Banjir', 'Puting Beliung', 'Pohon Tumbang', 'Tanah Longsor', 'Gempa Bumi', 'Angin Kencang'];
@endphp

<div class="row g-3">
    {{-- PILIHAN KARTU VISUAL UNTUK MEMBEDAKAN JENIS BANTUAN --}}
    <div class="col-12">
        <label class="form-label small fw-bold text-muted mb-2 text-uppercase">
            <i class="bi bi-grid-fill me-1 text-success"></i>Pilih Jenis Bantuan Penyaluran:
        </label>
        <div class="row row-cols-2 row-cols-md-5 g-2">
            <div class="col">
                <div class="card h-100 border text-center p-2.5 btn-sub-card {{ $subValue === 'kemanusiaan_bencana' ? 'border-danger bg-danger-subtle shadow-sm active' : 'bg-white' }}"
                     data-val="kemanusiaan_bencana" style="cursor: pointer; transition: all 0.2s ease;">
                    <div class="mb-1 text-danger fs-4"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    <div class="fw-bold text-danger small">Bantuan Bencana</div>
                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Kebakaran, Banjir, Puting Beliung, dll</div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border text-center p-2.5 btn-sub-card {{ $subValue === 'paket_logistik' ? 'border-success bg-success-subtle shadow-sm active' : 'bg-white' }}"
                     data-val="paket_logistik" style="cursor: pointer; transition: all 0.2s ease;">
                    <div class="mb-1 text-success fs-4"><i class="bi bi-box2-fill"></i></div>
                    <div class="fw-bold text-success small">Paket Logistik</div>
                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Sembako, Paket Pangan, dll</div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border text-center p-2.5 btn-sub-card {{ $subValue === 'rlhb' ? 'border-primary bg-primary-subtle shadow-sm active' : 'bg-white' }}"
                     data-val="rlhb" style="cursor: pointer; transition: all 0.2s ease;">
                    <div class="mb-1 text-primary fs-4"><i class="bi bi-house-heart-fill"></i></div>
                    <div class="fw-bold text-primary small">RLHB</div>
                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Rumah Layak Huni BAZNAS</div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border text-center p-2.5 btn-sub-card {{ $subValue === 'dakwah_advokasi' ? 'border-warning bg-warning-subtle shadow-sm active' : 'bg-white' }}"
                     data-val="dakwah_advokasi" style="cursor: pointer; transition: all 0.2s ease;">
                    <div class="mb-1 text-warning-emphasis fs-4"><i class="bi bi-megaphone-fill"></i></div>
                    <div class="fw-bold text-dark small">Dakwah & Advokasi</div>
                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Penyaluran syiar & kegiatan keagamaan</div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border text-center p-2.5 btn-sub-card {{ $subValue === 'kesehatan_darurat' ? 'border-info bg-info-subtle shadow-sm active' : 'bg-white' }}"
                     data-val="kesehatan_darurat" style="cursor: pointer; transition: all 0.2s ease;">
                    <div class="mb-1 text-info fs-4"><i class="bi bi-heart-pulse-fill"></i></div>
                    <div class="fw-bold text-dark small">Kesehatan Darurat</div>
                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Bantuan biaya obat & medis darurat</div>
                </div>
            </div>
        </div>
    </div>

    {{-- DYNAMIC BANNER INDIKATOR MODE --}}
    <div class="col-12" id="bencanaBanner" style="display: none;">
        <div class="alert alert-danger border border-danger-subtle mb-0 py-2.5 px-3 d-flex align-items-center shadow-sm">
            <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-danger flex-shrink-0"></i>
            <div>
                <strong class="d-block text-danger">Formulir Khusus: Bantuan Bencana (Kemanusiaan)</strong>
                <span class="small text-danger-emphasis">
                    Dilengkapi kolom <em>Nama Bencana</em> (opsi &amp; manual), <em>Tanggal Laporan Kejadian</em>, <em>Foto Bukti Bencana</em>, serta <em>Foto Bukti Penyaluran</em> (maks. 20 foto/berkas). Data mustahik ini akan otomatis terhubung ke <strong>File Pendukung Program Kemanusiaan — Bantuan Bencana</strong>.
                </span>
            </div>
        </div>
    </div>

    <div class="col-12" id="logistikBanner" style="display: none;">
        <div class="alert alert-success border border-success-subtle mb-0 py-2.5 px-3 d-flex align-items-center shadow-sm">
            <i class="bi bi-box2-fill fs-3 me-3 text-success flex-shrink-0"></i>
            <div>
                <strong class="d-block text-success">Formulir Khusus: Bantuan Paket Logistik (Kemanusiaan)</strong>
                <span class="small text-success-emphasis">
                    Dilengkapi kolom <em>Program Paket</em> (manual), <em>Keterangan Proposal</em> (dari BAZNAS / Luar BAZNAS), dan <em>Bukti Penyaluran</em> (maks. 20 foto/berkas). Data mustahik ini akan otomatis terhubung ke <strong>File Pendukung Program Kemanusiaan — Bantuan Paket Logistik</strong>.
                </span>
            </div>
        </div>
    </div>

    <div class="col-12" id="rlhbBanner" style="display: none;">
        <div class="alert alert-primary border border-primary-subtle mb-0 py-2.5 px-3 d-flex align-items-center shadow-sm">
            <i class="bi bi-house-heart-fill fs-3 me-3 text-primary flex-shrink-0"></i>
            <div>
                <strong class="d-block text-primary">Formulir: RLHB (Rumah Layak Huni BAZNAS)</strong>
                <span class="small text-primary-emphasis">
                    Pencatatan bantuan bedah/pembangunan <strong>Rumah Layak Huni BAZNAS (RLHB)</strong> lengkap dengan lokasi, anggaran, serta dokumentasi bukti penyaluran (maks. 20 foto/berkas).
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-semibold">Jenis Penyaluran <span class="text-danger">*</span></label>
        <select name="sub_kategori" id="subKategoriSelect" class="form-select" required>
            <optgroup label="Kemanusiaan">
                <option value="kemanusiaan_bencana" @selected($subValue == 'kemanusiaan_bencana')>Kemanusiaan — Bantuan Bencana</option>
                <option value="paket_logistik" @selected($subValue == 'paket_logistik')>Kemanusiaan — Bantuan Paket Logistik</option>
                <option value="rlhb" @selected($subValue == 'rlhb')>RLHB (Rumah Layak Huni BAZNAS)</option>
            </optgroup>
            <option value="dakwah_advokasi" @selected($subValue == 'dakwah_advokasi')>Dakwah dan Advokasi</option>
            <option value="kesehatan_darurat" @selected($subValue == 'kesehatan_darurat')>Bantuan Kesehatan Darurat</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-semibold">Alokasi Program RKAT Bidang 3 <span class="text-danger">*</span></label>
        <select name="program_rkat" id="programRkatSelect" class="form-select" required>
            @foreach(['kemanusiaan' => 'Kemanusiaan', 'kesehatan' => 'Kesehatan', 'dakwah_advokasi' => 'Dakwah dan Advokasi', 'pendidikan' => 'Pendidikan', 'ekonomi' => 'Ekonomi'] as $k => $label)
                <option value="{{ $k }}" @selected($val('program_rkat', 'kemanusiaan') == $k)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-semibold">Nomor Arsip / Berita Acara <span class="text-danger">*</span></label>
        <input type="text" name="nomor_arsip" class="form-control" value="{{ $val('nomor_arsip', 'DIS/' . date('Y/m') . '/' . rand(100, 999)) }}" required>
    </div>

    {{-- Umum: pilih nama kegiatan dari master --}}
    <div class="col-md-6" data-sec="generic">
        <label class="form-label small fw-semibold">Nama Kegiatan Penyaluran <span class="text-danger">*</span></label>
        @include('bidang2.pendistribusian.activity-select')
    </div>

    {{-- RLHB: nama kegiatan manual / default --}}
    <div class="col-md-6" data-sec="rlhb">
        <label class="form-label small fw-semibold">Nama Kegiatan RLHB <span class="text-danger">*</span></label>
        <input type="text" name="nama_kegiatan" class="form-control" value="{{ $val('nama_kegiatan', 'Bantuan RLHB (Rumah Layak Huni BAZNAS)') }}" required placeholder="Contoh: Bantuan RLHB - Bedah Rumah Mustahik">
    </div>

    {{-- ============ BANTUAN BENCANA ============ --}}
    <div class="col-12" data-sec="bencana">
        <div class="p-3 rounded border bg-light">
            <h6 class="fw-bold text-danger small text-uppercase mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i>Data Bantuan Bencana</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Bencana <span class="text-danger">*</span></label>
                    <input type="text" name="nama_bencana" list="listNamaBencana" class="form-control" value="{{ $val('nama_bencana') }}" placeholder="Pilih atau ketik manual (mis. Kebakaran)">
                    <datalist id="listNamaBencana">
                        @foreach($namaBencanaOptions as $opt)<option value="{{ $opt }}">@endforeach
                    </datalist>
                    <div class="form-text">Pilih dari daftar (kebakaran, banjir, puting beliung, pohon tumbang, dll.) atau ketik jenis bencana lain.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Tanggal Laporan Kejadian Bencana <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_laporan_kejadian" class="form-control" value="{{ $dateVal('tanggal_laporan_kejadian') }}">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Keterangan Bencana</label>
                    <textarea name="deskripsi_kejadian" class="form-control" rows="2" placeholder="Uraian kejadian, lokasi, dan dampak bencana...">{{ $val('deskripsi_kejadian') }}</textarea>
                </div>
                @include('bidang2.lampiran-upload', [
                    'uploadName' => 'foto_bukti_bencana',
                    'uploadLabel' => 'Upload File Bukti Bencana',
                    'uploadHint' => 'Pilih berkas/gambar atau ambil langsung menggunakan kamera. Maksimal 20 foto/berkas, 15 MB per berkas.',
                    'uploadMax' => 20,
                    'uploadColClass' => 'col-md-6',
                ])
                @include('bidang2.lampiran-upload', [
                    'uploadName' => 'foto_bukti_penyaluran',
                    'uploadLabel' => 'Upload File Bukti Penyaluran',
                    'uploadHint' => 'Pilih berkas/gambar atau ambil langsung menggunakan kamera. Maksimal 20 foto/berkas, 15 MB per berkas.',
                    'uploadMax' => 20,
                    'uploadColClass' => 'col-md-6',
                ])
            </div>
        </div>
    </div>

    {{-- ============ BANTUAN PAKET LOGISTIK ============ --}}
    <div class="col-12" data-sec="logistik">
        <div class="p-3 rounded border bg-light">
            <h6 class="fw-bold small text-uppercase mb-3" style="color:#164D3A;"><i class="bi bi-box-seam-fill me-1"></i>Data Bantuan Paket Logistik</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Program <span class="text-danger">*</span></label>
                    <input type="text" name="program_manual" class="form-control" value="{{ $val('program_manual') }}" placeholder="Tulis nama program (mis. Paket Sembako Ramadan)">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Keterangan Proposal (dari program BAZNAS / dari luar BAZNAS) <span class="text-danger">*</span></label>
                    <input type="text" name="asal_proposal" class="form-control" value="{{ $val('asal_proposal') }}" placeholder="Tulis manual, mis. Program BAZNAS / Proposal dari Yayasan X">
                </div>
                @include('bidang2.lampiran-upload', [
                    'uploadName' => 'foto_bukti_logistik',
                    'uploadLabel' => 'Upload File Bukti Penyaluran',
                    'uploadHint' => 'Pilih berkas/gambar atau ambil langsung menggunakan kamera. Maksimal 20 foto/berkas, 15 MB per berkas.',
                    'uploadMax' => 20,
                    'uploadColClass' => 'col-12',
                ])
            </div>
        </div>
    </div>

    {{-- Tanggal & status --}}
    <div class="col-md-4">
        <label class="form-label small fw-semibold">
            <span data-sec="generic rlhb">Tanggal Kegiatan Penyerahan</span>
            <span data-sec="bencana">Tanggal Penyaluran Bantuan</span>
            <span data-sec="logistik">Tanggal</span>
            <span class="text-danger">*</span>
        </label>
        <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ $dateVal('tanggal_kegiatan', date('Y-m-d')) }}" required>
    </div>
    @include('bidang2.status-proposal')
    <div class="col-md-4" data-sec="generic rlhb">
        <label class="form-label small fw-semibold">Tanggal Penyaluran Selesai</label>
        <input type="date" name="tanggal_penyaluran" class="form-control" value="{{ $dateVal('tanggal_penyaluran') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-semibold">Asnaf Penerima <span class="text-danger">*</span></label>
        <select name="asnaf" class="form-select" required>
            @foreach(['fakir' => 'Fakir', 'miskin' => 'Miskin', 'muallaf' => 'Muallaf', 'riqab' => 'Riqab', 'gharimin' => 'Gharimin', 'fisabilillah' => 'Fisabilillah', 'ibnu_sabil' => 'Ibnu Sabil', 'amil' => 'Amil'] as $k => $label)
                <option value="{{ $k }}" @selected($val('asnaf', 'miskin') == $k)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4" data-sec="generic rlhb">
        <label class="form-label small fw-semibold">Tingkat Desil</label>
        <select name="desil" class="form-select">
            <option value="">Belum diketahui</option>
            @for($d = 1; $d <= 10; $d++)<option value="{{ $d }}" @selected($val('desil') == $d)>Desil {{ $d }}</option>@endfor
        </select>
    </div>

    {{-- Penerima --}}
    <div class="col-md-6">
        <label class="form-label small fw-semibold">
            <span data-sec="generic logistik rlhb">Nama Penerima / Kelompok / Lembaga Sasaran</span>
            <span data-sec="bencana">Nama yang Terdampak Bencana</span>
            <span class="text-danger">*</span>
        </label>
        <input type="text" name="nama_penerima_kelompok" class="form-control" value="{{ $val('nama_penerima_kelompok') }}" required placeholder="Contoh: Keluarga Ibu Fatmah / Warga RW 02">
    </div>
    <div class="col-md-3" data-sec="generic bencana rlhb">
        <label class="form-label small fw-semibold">
            <span data-sec="generic rlhb">Jumlah Mustahik (KK / Jiwa)</span>
            <span data-sec="bencana">Jumlah KK Terdampak</span>
            <span class="text-danger">*</span>
        </label>
        <input type="number" name="jumlah_kk_jiwa" id="jumlah_kk_jiwa" class="form-control calc-dist" value="{{ $val('jumlah_kk_jiwa', 1) }}" required min="1">
    </div>
    <div class="col-md-3" data-sec="generic rlhb">
        <label class="form-label small fw-semibold">Sumber Dana <span class="text-danger">*</span></label>
        <select name="sumber_dana" class="form-select" required>
            <option value="baznas" @selected($val('sumber_dana') == 'baznas')>BAZNAS Kota</option>
            <option value="luar_baznas" @selected($val('sumber_dana') == 'luar_baznas')>Luar BAZNAS</option>
            <option value="kemitraan" @selected($val('sumber_dana') == 'kemitraan')>Kemitraan / CSR</option>
        </select>
    </div>

    <div class="col-md-6" data-sec="generic rlhb">
        <label class="form-label small fw-semibold">Lokasi Kegiatan / Kecamatan / Kelurahan</label>
        <input type="text" name="lokasi_kegiatan" class="form-control" value="{{ $val('lokasi_kegiatan') }}" placeholder="Contoh: Masjid Nurul Huda, Kel. Dulomo">
    </div>
    <div class="col-md-6" data-sec="generic rlhb">
        <label class="form-label small fw-semibold">Alamat Lengkap</label>
        <input type="text" name="alamat" class="form-control" value="{{ $val('alamat') }}" placeholder="Jl. ... RT/RW ...">
    </div>

    {{-- Anggaran --}}
    <div class="col-md-4" data-sec="generic bencana logistik">
        <label class="form-label small fw-semibold">
            <span data-sec="generic">Anggaran per KK / per Paket (Rp)</span>
            <span data-sec="bencana">Jumlah Anggaran per KK (Rp)</span>
            <span data-sec="logistik">Jumlah Anggaran per Paket (Rp)</span>
        </label>
        <input type="text" inputmode="numeric" name="anggaran_satuan" id="anggaran_satuan" class="form-control calc-dist input-rupiah-format"
               value="{{ old('anggaran_satuan', ($a && (float)$a->anggaran_satuan > 0) ? number_format((float)$a->anggaran_satuan, 0, ',', '.') : '') }}"
               placeholder="0">
    </div>
    <div class="col-md-4" data-sec="generic logistik">
        <label class="form-label small fw-semibold">Jumlah Paket / Satuan</label>
        <input type="number" name="jumlah_paket_kk" id="jumlah_paket_kk" class="form-control calc-dist" value="{{ $val('jumlah_paket_kk', 1) }}" min="1">
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold text-danger">Total Anggaran Penyaluran (Rp) <span class="text-danger">*</span></label>
        <input type="text" inputmode="numeric" name="total_anggaran" id="total_anggaran" class="form-control fw-bold text-success input-rupiah-format"
               value="{{ old('total_anggaran', ($a && (float)$a->total_anggaran > 0) ? number_format((float)$a->total_anggaran, 0, ',', '.') : '') }}"
               required placeholder="0">
        <div class="form-text" data-sec="bencana">Isi manual sesuai realisasi penyaluran (contoh: 20.000.000).</div>
    </div>

    <div class="col-12" data-sec="generic rlhb">
        @include('bidang2.lampiran-upload', [
            'uploadName' => 'lampiran_tambahan',
            'uploadLabel' => 'Upload File Bukti Penyaluran',
            'uploadHint' => 'Pilih berkas/gambar atau ambil langsung menggunakan kamera. Maksimal 20 foto/berkas, 15 MB per berkas.',
            'uploadMax' => 20,
            'uploadColClass' => 'col-12',
        ])
    </div>

    <div class="col-md-12">
        <label class="form-label small fw-semibold">
            <span data-sec="generic rlhb">Catatan / Keterangan</span>
            <span data-sec="bencana logistik">Keterangan</span>
        </label>
        <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan pelaksanaan penyaluran...">{{ $val('keterangan') }}</textarea>
    </div>

    @if($a && $a->lampiranFiles && $a->lampiranFiles->count())
        <div class="col-12">
            <label class="form-label small fw-semibold">Berkas &amp; Foto Terunggah</label>
            <div class="d-flex flex-wrap gap-2">
                @foreach($a->lampiranFiles as $lf)
                    <a href="{{ route('arsip.file', ['path' => $lf->file_path]) }}" target="_blank" class="badge text-bg-light border text-decoration-none">
                        <i class="bi bi-paperclip"></i> {{ $lf->file_title ? $lf->file_title . ': ' : '' }}{{ \Illuminate\Support\Str::limit($lf->file_name, 28) }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    const subSelect = document.getElementById('subKategoriSelect');
    const rkatSelect = document.getElementById('programRkatSelect');
    const form = subSelect.closest('form');

    function mode() {
        const v = subSelect.value;
        if (v === 'kemanusiaan_bencana') return 'bencana';
        if (v === 'paket_logistik') return 'logistik';
        if (v === 'rlhb') return 'rlhb';
        return 'generic';
    }

    function applyMode() {
        const m = mode();
        const v = subSelect.value;

        // Banners
        const bBanner = document.getElementById('bencanaBanner');
        const lBanner = document.getElementById('logistikBanner');
        const rBanner = document.getElementById('rlhbBanner');
        if (bBanner) bBanner.style.display = (v === 'kemanusiaan_bencana') ? '' : 'none';
        if (lBanner) lBanner.style.display = (v === 'paket_logistik') ? '' : 'none';
        if (rBanner) rBanner.style.display = (v === 'rlhb') ? '' : 'none';

        // Update cards styling
        document.querySelectorAll('.btn-sub-card').forEach(card => {
            const cardVal = card.dataset.val;
            const isSelected = (cardVal === v);
            card.classList.toggle('active', isSelected);
            card.classList.toggle('shadow-sm', isSelected);

            if (cardVal === 'kemanusiaan_bencana') {
                card.classList.toggle('border-danger', isSelected);
                card.classList.toggle('bg-danger-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            } else if (cardVal === 'paket_logistik') {
                card.classList.toggle('border-success', isSelected);
                card.classList.toggle('bg-success-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            } else if (cardVal === 'rlhb') {
                card.classList.toggle('border-primary', isSelected);
                card.classList.toggle('bg-primary-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            } else if (cardVal === 'dakwah_advokasi') {
                card.classList.toggle('border-warning', isSelected);
                card.classList.toggle('bg-warning-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            } else if (cardVal === 'kesehatan_darurat') {
                card.classList.toggle('border-info', isSelected);
                card.classList.toggle('bg-info-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            }
        });

        form.querySelectorAll('[data-sec]').forEach(el => {
            const show = el.dataset.sec.split(/\s+/).includes(m);
            el.style.display = show ? '' : 'none';
            // Nonaktifkan input pada bagian tersembunyi agar tidak terkirim / tidak memblokir validasi
            if (el.matches('div')) {
                el.querySelectorAll('input, select, textarea').forEach(inp => {
                    if (!show) { inp.dataset.wasDisabled = inp.disabled ? '1' : ''; inp.disabled = true; }
                    else if (inp.dataset.wasDisabled !== undefined) { inp.disabled = inp.dataset.wasDisabled === '1'; delete inp.dataset.wasDisabled; }
                });
            }
        });
        // field wajib khusus
        const req = {
            nama_bencana: m === 'bencana', tanggal_laporan_kejadian: m === 'bencana',
            program_manual: m === 'logistik', asal_proposal: m === 'logistik',
        };
        Object.entries(req).forEach(([n, r]) => { const f = form.querySelector('[name="' + n + '"]'); if (f) f.required = r; });

        if (m === 'bencana' || m === 'logistik' || m === 'rlhb') rkatSelect.value = 'kemanusiaan';
        else if (subSelect.value === 'dakwah_advokasi') rkatSelect.value = 'dakwah_advokasi';
        else if (subSelect.value === 'kesehatan_darurat') rkatSelect.value = 'kesehatan';
    }

    // Klik kartu jenis bantuan
    document.querySelectorAll('.btn-sub-card').forEach(card => {
        card.addEventListener('click', function() {
            subSelect.value = this.dataset.val;
            applyMode();
        });
    });

    function parseRupiahNum(val) {
        if (!val) return 0;
        const digits = String(val).replace(/[^0-9]/g, '');
        return digits ? parseInt(digits, 10) : 0;
    }

    function formatRupiahStr(num) {
        const n = Math.abs(Math.round(num));
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function attachRupiahFormatter(el) {
        if (!el) return;
        el.addEventListener('input', function() {
            const raw = parseRupiahNum(this.value);
            this.value = raw > 0 ? formatRupiahStr(raw) : (this.value.trim() === '0' ? '0' : '');
        });
    }

    document.querySelectorAll('.input-rupiah-format').forEach(attachRupiahFormatter);

    // Hitung otomatis total hanya bila pengguna belum mengisi manual
    const total = document.getElementById('total_anggaran');
    if (parseRupiahNum(total.value) > 0) {
        total.dataset.manual = '1';
    }

    total.addEventListener('input', () => { total.dataset.manual = '1'; });

    function autoCalc() {
        if (total.dataset.manual === '1') return;
        const satuan = parseRupiahNum(document.getElementById('anggaran_satuan').value);
        const m = mode();
        const qty = m === 'bencana'
            ? (parseInt(document.getElementById('jumlah_kk_jiwa').value, 10) || 0)
            : (parseInt(document.getElementById('jumlah_paket_kk').value, 10) || 0);
        if (satuan > 0 && qty > 0) {
            total.value = formatRupiahStr(satuan * qty);
        }
    }
    document.querySelectorAll('.calc-dist').forEach(el => el.addEventListener('input', autoCalc));

    subSelect.addEventListener('change', applyMode);
    applyMode();
})();
</script>
@endpush
