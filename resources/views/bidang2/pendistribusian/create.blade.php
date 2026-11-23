@extends('layouts.app')

@section('title', 'Input Arsip Pendistribusian')
@section('page_title', 'Input Proposal dan Arsip Penyaluran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Formulir Proposal dan Arsip Pendistribusian</h5>
                    <p class="text-muted small mb-0">Pilih jenis penyaluran — isian formulir menyesuaikan (Bantuan Bencana, Paket Logistik, dll.).</p>
                </div>
                <a href="{{ route('bidang2.pendistribusian.index') }}" class="btn btn-sm btn-outline-secondary">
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

            <form action="{{ route('bidang2.pendistribusian.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('bidang2.pendistribusian._form-fields', ['arsip' => null])

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang2.pendistribusian.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Simpan Arsip Penyaluran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
