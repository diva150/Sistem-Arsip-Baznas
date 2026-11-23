<div class="col-md-4">
    <label class="form-label small fw-semibold" for="status_proposal">Status Proposal <span class="text-danger">*</span></label>
    <select id="status_proposal" name="status_proposal" class="form-select" required>
        @foreach(['masuk' => 'Masuk', 'disetujui' => 'Disetujui', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status_proposal', $arsip->status_proposal ?? 'masuk') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
