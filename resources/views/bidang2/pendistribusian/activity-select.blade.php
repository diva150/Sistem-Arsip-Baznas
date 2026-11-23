<select name="nama_kegiatan" id="nama_kegiatan" class="form-select" required aria-label="Nama Kegiatan Penyaluran">
    <option value="">Pilih kegiatan</option>
    @foreach(\App\Models\MasterCategory::distributionActivities(isset($arsip) ? $arsip->nama_kegiatan : null) as $activity)
        <option value="{{ $activity }}" @selected(old('nama_kegiatan', isset($arsip) ? $arsip->nama_kegiatan : '') === $activity)>{{ $activity }}</option>
    @endforeach
</select>
<div class="form-text">Daftar kegiatan dikelola administrator melalui kategori master, Bidang 2, grup kegiatan_pendistribusian.</div>
@error('nama_kegiatan')<div class="text-danger small">{{ $message }}</div>@enderror
