@extends('layouts.app')

@section('title', 'Input Arsip Pendayagunaan')
@section('page_title', 'Input Proposal dan Arsip Pendayagunaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Formulir Arsip Pendayagunaan Mustahik</h5>
                    <p class="text-muted small mb-0">Catat bantuan produktif, modal usaha, gerobak/alat, beasiswa, atau intervensi stunting yang telah diserahkan tuntas.</p>
                </div>
                <a href="{{ route('bidang2.pendayagunaan.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bidang2.pendayagunaan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    {{-- PILIHAN KARTU VISUAL UNTUK MEMBEDAKAN KATEGORI DAYAGUNA --}}
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted mb-2 text-uppercase">
                            <i class="bi bi-grid-fill me-1 text-success"></i>Pilih Kategori Program Pendayagunaan:
                        </label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <div class="card h-100 border text-center p-2.5 btn-pdy-card {{ old('sub_kategori', $defaultSub) === 'ekonomi' ? 'border-warning bg-warning-subtle shadow-sm active' : 'bg-white' }}"
                                     data-val="ekonomi" style="cursor: pointer; transition: all 0.2s ease;">
                                    <div class="mb-1 text-warning-emphasis fs-3"><i class="bi bi-shop"></i></div>
                                    <div class="fw-bold text-dark small">1. Ekonomi Produktif</div>
                                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Z-Mart, Z-Chicken, Peternakan, Santripreneur, ZCD, Z-Coffee, Z-Auto</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100 border text-center p-2.5 btn-pdy-card {{ old('sub_kategori', $defaultSub) === 'kesehatan_preventif' ? 'border-danger bg-danger-subtle shadow-sm active' : 'bg-white' }}"
                                     data-val="kesehatan_preventif" style="cursor: pointer; transition: all 0.2s ease;">
                                    <div class="mb-1 text-danger fs-3"><i class="bi bi-heart-pulse-fill"></i></div>
                                    <div class="fw-bold text-danger small">2. Kesehatan Masyarakat</div>
                                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Pencegahan Stunting, Bantuan Operasional Fasilitas Kesehatan</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100 border text-center p-2.5 btn-pdy-card {{ old('sub_kategori', $defaultSub) === 'pendidikan' ? 'border-primary bg-primary-subtle shadow-sm active' : 'bg-white' }}"
                                     data-val="pendidikan" style="cursor: pointer; transition: all 0.2s ease;">
                                    <div class="mb-1 text-primary fs-3"><i class="bi bi-mortarboard-fill"></i></div>
                                    <div class="fw-bold text-primary small">3. Pendidikan &amp; SDM</div>
                                    <div class="text-muted" style="font-size: 0.72rem; line-height: 1.2;">Beasiswa PT Dalam Negeri, Pembinaan Karakter, Sarana Pendidikan</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DYNAMIC BANNER INDIKATOR MODE PENDAYAGUNAAN --}}
                    <div class="col-12" id="ekonomiBanner" style="display: none;">
                        <div class="alert alert-warning border border-warning-subtle mb-0 py-2.5 px-3 d-flex align-items-center shadow-sm">
                            <i class="bi bi-shop fs-3 me-3 text-warning-emphasis flex-shrink-0"></i>
                            <div>
                                <strong class="d-block text-dark">Formulir Khusus: Program Ekonomi Produktif</strong>
                                <span class="small text-muted">
                                    Catat bantuan modal usaha (Z-Mart, Retail Pangan/Z-Chicken, Peternakan, Santripreneur, ZCD, Z-Coffee, Z-Auto), pengadaan aset atau alat usaha produktif. Data nama mustahik ini akan otomatis terhubung ke <strong>File Pendukung Program Bidang Ekonomi</strong>.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12" id="kesehatanBanner" style="display: none;">
                        <div class="alert alert-danger border border-danger-subtle mb-0 py-2.5 px-3 d-flex align-items-center shadow-sm">
                            <i class="bi bi-heart-pulse-fill fs-3 me-3 text-danger flex-shrink-0"></i>
                            <div>
                                <strong class="d-block text-danger">Formulir Khusus: Program Kesehatan Masyarakat</strong>
                                <span class="small text-danger-emphasis">
                                    Catat intervensi pencegahan/penanggulangan stunting balita dan bantuan operasional fasilitas kesehatan. Data nama mustahik ini akan otomatis terhubung ke <strong>File Pendukung Program Bidang Kesehatan</strong>.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12" id="pendidikanBanner" style="display: none;">
                        <div class="alert alert-primary border border-primary-subtle mb-0 py-2.5 px-3 d-flex align-items-center shadow-sm">
                            <i class="bi bi-mortarboard-fill fs-3 me-3 text-primary flex-shrink-0"></i>
                            <div>
                                <strong class="d-block text-primary">Formulir Khusus: Program Pendidikan &amp; SDM</strong>
                                <span class="small text-primary-emphasis">
                                    Catat bantuan beasiswa pendidikan tinggi dalam negeri, program pembinaan/pengembangan karakter, serta bantuan sarana/infrastruktur pendidikan. Data nama mustahik ini akan otomatis terhubung ke <strong>File Pendukung Program Bidang Pendidikan</strong>.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sub-Kategori Pendayagunaan <span class="text-danger">*</span></label>
                        <select name="sub_kategori" id="subKategoriPdy" class="form-select" required>
                            <option value="ekonomi" {{ old('sub_kategori', $defaultSub) == 'ekonomi' ? 'selected' : '' }}>1. Program Ekonomi Produktif</option>
                            <option value="kesehatan_preventif" {{ old('sub_kategori', $defaultSub) == 'kesehatan_preventif' ? 'selected' : '' }}>2. Kesehatan (Stunting / Faskes)</option>
                            <option value="pendidikan" {{ old('sub_kategori', $defaultSub) == 'pendidikan' ? 'selected' : '' }}>3. Pendidikan (Beasiswa / Sarana)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kategori Program BAZNAS <span class="text-danger">*</span></label>
                        <select name="jenis_program_id" id="jenisProgramSelect" class="form-select" required>
                            <option value="">-- Pilih Kategori Program --</option>
                            @foreach($programList as $pl)
                                <option value="{{ $pl->id }}" data-group="{{ $pl->group }}" {{ old('jenis_program_id') == $pl->id ? 'selected' : '' }}>
                                    {{ $pl->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Alokasi Program RKAT Bidang 3 <span class="text-danger">*</span></label>
                        <select name="program_rkat" id="programRkatPdy" class="form-select" required>
                            <option value="ekonomi" {{ old('program_rkat') == 'ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                            <option value="kesehatan" {{ old('program_rkat') == 'kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                            <option value="pendidikan" {{ old('program_rkat') == 'pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                            <option value="kemanusiaan" {{ old('program_rkat') == 'kemanusiaan' ? 'selected' : '' }}>Kemanusiaan</option>
                            <option value="dakwah_advokasi" {{ old('program_rkat') == 'dakwah_advokasi' ? 'selected' : '' }}>Dakwah dan Advokasi</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Arsip / Berita Acara <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_arsip" class="form-control" value="{{ old('nomor_arsip', 'PDY/' . date('Y/m') . '/' . rand(100, 999)) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Program Spesifik <span class="text-danger">*</span></label>
                        <input type="text" name="nama_program" class="form-control" value="{{ old('nama_program') }}" required placeholder="Contoh: Bantuan Modal Usaha Z-Mart Tahap II">
                    </div>

                    <!-- Profil Mustahik -->
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Mustahik / Kelompok / Lembaga <span class="text-danger">*</span></label>
                        <input type="text" name="nama_mustahik_lembaga" class="form-control" value="{{ old('nama_mustahik_lembaga') }}" required placeholder="Contoh: Bapak Ismail Daud / Ponpes Al-Huda">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">NIK KTP Mustahik</label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik') }}" placeholder="16 digit NIK">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" placeholder="08123456789">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jenis Bantuan Diserahkan <span class="text-danger">*</span></label>
                        <input type="text" name="jenis_bantuan" class="form-control" list="jenisBantuanOptions" value="{{ old('jenis_bantuan', 'Modal Usaha') }}" required placeholder="Pilih atau ketik jenis bantuan...">
                        <datalist id="jenisBantuanOptions">
                            @foreach($bantuanEkonomiList as $be)
                                <option value="{{ $be->name }}"></option>
                            @endforeach
                            <option value="Modal Usaha"></option>
                            <option value="Pengembangan Usaha"></option>
                            <option value="Peningkatan Kompetensi Wirausaha"></option>
                            <option value="Bantuan Sarana / Alat Usaha"></option>
                            <option value="Beasiswa Pendidikan Tinggi"></option>
                            <option value="Makanan Tambahan Gizi Stunting"></option>
                        </datalist>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Asnaf Penerima <span class="text-danger">*</span></label>
                        <select name="asnaf" class="form-select" required>
                            <option value="fakir" {{ old('asnaf') == 'fakir' ? 'selected' : '' }}>Fakir</option>
                            <option value="miskin" {{ old('asnaf', 'miskin') == 'miskin' ? 'selected' : '' }}>Miskin</option>
                            <option value="muallaf" {{ old('asnaf') == 'muallaf' ? 'selected' : '' }}>Muallaf</option>
                            <option value="riqab" {{ old('asnaf') == 'riqab' ? 'selected' : '' }}>Riqab</option>
                            <option value="gharimin" {{ old('asnaf') == 'gharimin' ? 'selected' : '' }}>Gharimin</option>
                            <option value="fisabilillah" {{ old('asnaf') == 'fisabilillah' ? 'selected' : '' }}>Fisabilillah</option>
                            <option value="ibnu_sabil" {{ old('asnaf') == 'ibnu_sabil' ? 'selected' : '' }}>Ibnu Sabil</option>
                            <option value="amil" {{ old('asnaf') == 'amil' ? 'selected' : '' }}>Amil</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Kegiatan Penyerahan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ old('tanggal_kegiatan', date('Y-m-d')) }}" required>
                    </div>
                    @include('bidang2.status-proposal')
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Laporan Masuk</label>
                        <input type="date" name="tanggal_laporan_masuk" class="form-control" value="{{ old('tanggal_laporan_masuk') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Penyerahan Selesai</label>
                        <input type="date" name="tanggal_penyerahan" class="form-control" value="{{ old('tanggal_penyerahan') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-success">Nominal Bantuan / Nilai Aset (Rp) <span class="text-danger">*</span></label>
                        <input type="text" inputmode="numeric" name="nominal_bantuan" class="form-control fw-bold text-success fs-6 input-rupiah-format"
                               value="{{ old('nominal_bantuan') ? number_format((float)old('nominal_bantuan'), 0, ',', '.') : '' }}"
                               required placeholder="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jumlah Penerima / Mustahik <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_penerima" class="form-control" value="{{ old('jumlah_penerima', 1) }}" required min="1">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Lokasi Usaha / Sekolah / Posyandu</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Pasar Sentral Gorontalo">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Alamat Lengkap Mustahik</label>
                        <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}" placeholder="Jl. ... Kel. ...">
                    </div>

                    @include('bidang2.lampiran-upload')

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Catatan Evaluasi / Keterangan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan hasil penyerahan bantuan dan komitmen mustahik...">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang2.pendayagunaan.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Simpan Arsip Dayaguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const subPdy = document.getElementById('subKategoriPdy');
    const rkatPdy = document.getElementById('programRkatPdy');
    const jenisProg = document.getElementById('jenisProgramSelect');

    function applyPdyMode() {
        const v = subPdy.value;

        // Banners
        const eBanner = document.getElementById('ekonomiBanner');
        const kBanner = document.getElementById('kesehatanBanner');
        const pBanner = document.getElementById('pendidikanBanner');
        if (eBanner) eBanner.style.display = (v === 'ekonomi') ? '' : 'none';
        if (kBanner) kBanner.style.display = (v === 'kesehatan_preventif') ? '' : 'none';
        if (pBanner) pBanner.style.display = (v === 'pendidikan') ? '' : 'none';

        // Update cards styling
        document.querySelectorAll('.btn-pdy-card').forEach(card => {
            const cardVal = card.dataset.val;
            const isSelected = (cardVal === v);
            card.classList.toggle('active', isSelected);
            card.classList.toggle('shadow-sm', isSelected);

            if (cardVal === 'ekonomi') {
                card.classList.toggle('border-warning', isSelected);
                card.classList.toggle('bg-warning-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            } else if (cardVal === 'kesehatan_preventif') {
                card.classList.toggle('border-danger', isSelected);
                card.classList.toggle('bg-danger-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            } else if (cardVal === 'pendidikan') {
                card.classList.toggle('border-primary', isSelected);
                card.classList.toggle('bg-primary-subtle', isSelected);
                card.classList.toggle('bg-white', !isSelected);
            }
        });

        // RKAT sync
        if (v === 'ekonomi') {
            rkatPdy.value = 'ekonomi';
        } else if (v === 'kesehatan_preventif') {
            rkatPdy.value = 'kesehatan';
        } else if (v === 'pendidikan') {
            rkatPdy.value = 'pendidikan';
        }

        // Filter Program Options
        if (jenisProg) {
            const targetGroup = (v === 'kesehatan_preventif') ? 'program_kesehatan' : ('program_' + v);
            let firstMatchedOption = null;
            let currentSelectedMatched = false;

            Array.from(jenisProg.options).forEach(opt => {
                if (!opt.value) return; // header "-- Pilih Kategori Program --"
                const grp = opt.dataset.group;
                const match = (!grp || grp === targetGroup);
                opt.style.display = match ? '' : 'none';
                opt.disabled = !match;
                if (match) {
                    if (!firstMatchedOption) firstMatchedOption = opt;
                    if (opt.selected) currentSelectedMatched = true;
                }
            });

            if (!currentSelectedMatched && firstMatchedOption && jenisProg.value !== '') {
                firstMatchedOption.selected = true;
            }
        }
    }

    document.querySelectorAll('.btn-pdy-card').forEach(card => {
        card.addEventListener('click', function() {
            subPdy.value = this.dataset.val;
            applyPdyMode();
        });
    });

    subPdy.addEventListener('change', applyPdyMode);
    applyPdyMode();

    document.querySelectorAll('.input-rupiah-format').forEach(function(el) {
        el.addEventListener('input', function() {
            const digits = String(this.value).replace(/[^0-9]/g, '');
            const raw = digits ? parseInt(digits, 10) : 0;
            this.value = raw > 0 ? String(raw).replace(/\B(?=(\d{3})+(?!\d))/g, '.') : (this.value.trim() === '0' ? '0' : '');
        });
    });
</script>
@endpush
