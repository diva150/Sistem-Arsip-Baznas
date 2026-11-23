@php
    $uName = $uploadName ?? 'lampiran_tambahan';
    $uLabel = $uploadLabel ?? 'Upload File Bukti Penyaluran';
    $uHint = $uploadHint ?? 'Pilih berkas/gambar atau ambil langsung menggunakan kamera. Maksimal 20 foto/berkas, 15 MB per berkas.';
    $uAccept = $uploadAccept ?? '.pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp';
    $uMax = (int) ($uploadMax ?? 20);
    $uId = $uploadId ?? ('lampiran-pilih-' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $uName));
    $uColClass = $uploadColClass ?? 'col-12';
@endphp
<div class="{{ $uColClass }}" data-lampiran data-max-files="{{ $uMax }}">
    <label class="form-label small fw-semibold">{{ $uLabel }}</label>
    <div class="form-text mb-2">{{ $uHint }}</div>
    <div class="d-flex flex-wrap gap-2">
        <label class="btn btn-outline-primary mb-0" for="{{ $uId }}">Pilih berkas/gambar</label>
        <input id="{{ $uId }}" type="file" class="visually-hidden" multiple accept="{{ $uAccept }}" onchange="tambahLampiran(this)">
        <button type="button" class="btn btn-outline-success" onclick="bukaKamera(this)"><i class="bi bi-camera me-1"></i>Kamera</button>
    </div>
    <input type="file" name="{{ $uName }}[]" class="visually-hidden" multiple data-lampiran-final tabindex="-1" aria-hidden="true">
    <div class="small text-muted mt-2 d-flex flex-wrap gap-1 align-items-center" data-lampiran-list aria-live="polite"></div>
    @error($uName)<div class="text-danger small">{{ $message }}</div>@enderror
    @error($uName . '.*')<div class="text-danger small">{{ $message }}</div>@enderror
    <dialog class="border-0 rounded shadow p-3" data-camera-dialog style="max-width: min(95vw, 640px); width: 100%">
        <video data-camera-preview autoplay playsinline class="w-100 rounded bg-dark" style="max-height: 65vh"></video>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-light" onclick="this.closest('dialog').close()">Batal</button>
            <button type="button" class="btn btn-baznas" data-camera-capture>Ambil Foto</button>
        </div>
    </dialog>
</div>
@once
<script>
function renderLampiranList(area) {
    const target = area.querySelector('[data-lampiran-final]');
    const listEl = area.querySelector('[data-lampiran-list]');
    const maxFiles = parseInt(area.dataset.maxFiles || '20', 10);
    if (!listEl || !target) return;
    listEl.innerHTML = '';
    const count = target.files.length;
    if (count === 0) return;

    const counter = document.createElement('span');
    counter.className = 'badge bg-success-subtle text-success border border-success-subtle me-1';
    counter.textContent = count + '/' + maxFiles + ' berkas dipilih';
    listEl.appendChild(counter);

    Array.from(target.files).forEach((file, idx) => {
        const chip = document.createElement('span');
        chip.className = 'badge text-bg-light border d-inline-flex align-items-center gap-1 fw-normal';
        chip.textContent = file.name;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn-close';
        btn.style.fontSize = '0.55rem';
        btn.setAttribute('aria-label', 'Hapus');
        btn.onclick = () => hapusLampiranItem(area, idx);
        chip.appendChild(btn);
        listEl.appendChild(chip);
    });
}

function hapusLampiranItem(area, removeIdx) {
    const target = area.querySelector('[data-lampiran-final]');
    const files = new DataTransfer();
    Array.from(target.files).forEach((file, idx) => {
        if (idx !== removeIdx) files.items.add(file);
    });
    target.files = files.files;
    renderLampiranList(area);
}

function tambahLampiran(input) {
    const area = input.closest('[data-lampiran]');
    const target = area.querySelector('[data-lampiran-final]');
    const maxFiles = parseInt(area.dataset.maxFiles || '20', 10);
    const files = new DataTransfer();
    for (const file of target.files) files.items.add(file);
    let skipped = 0;
    for (const file of input.files) {
        if (files.items.length < maxFiles) {
            files.items.add(file);
        } else {
            skipped++;
        }
    }
    if (skipped > 0) {
        alert('Maksimal ' + maxFiles + ' foto/berkas yang dapat diunggah. ' + skipped + ' berkas berlebih tidak ditambahkan.');
    }
    target.files = files.files;
    renderLampiranList(area);
    input.value = '';
}

async function bukaKamera(button) {
    if (!navigator.mediaDevices?.getUserMedia) return alert('Kamera langsung tidak tersedia. Buka halaman melalui HTTPS atau localhost dan gunakan browser yang mendukung kamera.');
    const area = button.closest('[data-lampiran]');
    const target = area.querySelector('[data-lampiran-final]');
    const maxFiles = parseInt(area.dataset.maxFiles || '20', 10);
    if (target.files.length >= maxFiles) {
        return alert('Maksimal ' + maxFiles + ' foto/berkas sudah tercapai.');
    }
    const dialog = area.querySelector('[data-camera-dialog]');
    const video = area.querySelector('[data-camera-preview]');
    let stream;
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false });
        video.srcObject = stream;
        dialog.showModal();
        dialog.addEventListener('close', () => stream.getTracks().forEach(track => track.stop()), { once: true });
        area.querySelector('[data-camera-capture]').onclick = () => {
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            canvas.toBlob(blob => {
                if (!blob) return alert('Foto tidak dapat diambil.');
                const files = new DataTransfer();
                for (const file of target.files) files.items.add(file);
                if (files.items.length < maxFiles) {
                    files.items.add(new File([blob], `foto-penyaluran-${Date.now()}.jpg`, { type: 'image/jpeg' }));
                }
                target.files = files.files;
                renderLampiranList(area);
                dialog.close();
            }, 'image/jpeg', 0.9);
        };
    } catch (error) {
        stream?.getTracks().forEach(track => track.stop());
        alert('Tidak dapat membuka kamera. Izinkan akses kamera pada browser lalu coba lagi.');
    }
}
</script>
@endonce
