<div class="col-md-2">
    <label class="form-label small fw-semibold text-muted mb-1">Status Proposal</label>
    <select name="status_proposal" class="form-select" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        @foreach(['masuk' => 'Masuk', 'disetujui' => 'Disetujui', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $value => $label)
            <option value="{{ $value }}" @selected(request('status_proposal') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
