@extends('layouts.app')

@section('title', 'Edit Baris Data - SIAPZ')
@section('page_title', 'Edit Baris Data: ' . $arsip->nama_tabel)

@section('content')
@php
    $safeRedirectTo = \App\Http\Controllers\Bidang2\ArsipDataMasterController::safeRedirect(request('redirect_to'));
    $backUrl = $safeRedirectTo ?? route('bidang2.data-master.show', $arsip);
@endphp
<div class="container-fluid px-0">

    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ $backUrl }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <div class="badge bg-warning text-dark mb-1 px-3 py-1 fw-bold" style="font-family: monospace;">
                        {{ $arsip->nama_tabel }} &bull; Baris #{{ $baris->urutan }}
                    </div>
                    <h4 class="fw-bold mb-0 text-white">Edit Baris Data</h4>
                    <p class="mb-0 text-white-50 small">Perbarui nilai pada setiap kolom data yang bersangkutan</p>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            @foreach($errors->all() as $e){{ $e }}<br>@endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-baznas border-0 shadow-sm">
                <div class="card-header py-3 px-4" style="background:#14532D;">
                    <span class="fw-bold text-white"><i class="bi bi-pencil-square me-2"></i>Form Edit Baris #{{ $baris->urutan }}</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('bidang2.data-master.baris.update', [$arsip, $baris]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @if($safeRedirectTo)
                            <input type="hidden" name="redirect_to" value="{{ $safeRedirectTo }}">
                        @endif

                        @foreach($kolom as $kol)
                            <div class="mb-3">
                                <label for="col_{{ md5($kol) }}" class="form-label fw-semibold text-dark">
                                    {{ $kol }}
                                </label>
                                <input type="text" 
                                       id="col_{{ md5($kol) }}" 
                                       name="{{ $kol }}" 
                                       value="{{ old($kol, $baris->data[$kol] ?? '') }}" 
                                       class="form-control">
                            </div>
                        @endforeach

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-baznas px-5">
                                <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                            </button>
                            <a href="{{ $backUrl }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
