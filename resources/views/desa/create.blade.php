@extends('layouts.app')

@section('title', 'Tambah Desa')

@section('content')
<section class="section">

    <div class="section-header d-flex justify-content-between align-items-center">
        <h1>Tambah Desa</h1>

        <a href="{{ route('desa.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>

    <div class="section-body">

        <div class="card shadow-sm">

            <div class="card-header">
                <h4>Form Desa</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('desa.store') }}"
                      method="POST"
                      id="formDesa">

                    @csrf

                    <div class="row">

                        {{-- NAMA DESA --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Desa</label>

                                <input type="text"
                                       name="nama_desa"
                                       id="nama_desa"
                                       class="form-control @error('nama_desa') is-invalid @enderror"
                                       value="{{ old('nama_desa') }}"
                                       placeholder="Masukkan nama desa"
                                       required>

                                @error('nama_desa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- KECAMATAN --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kecamatan</label>

                                <select name="kecamatan_id"
                                        id="kecamatan_id"
                                        class="form-control @error('kecamatan_id') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        Pilih Kecamatan
                                    </option>

                                    @foreach($kecamatan as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('kecamatan_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_kecamatan }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('kecamatan_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <hr>

                    {{-- RELASI DESA GELOMBANG --}}
                    <h6 class="mb-3">
                        Penempatan Gelombang
                    </h6>

                    <div class="row">

                        {{-- GELOMBANG --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Gelombang</label>

                                <select name="gelombang_id"
                                        id="gelombang_id"
                                        class="form-control @error('gelombang_id') is-invalid @enderror">

                                    <option value="">
                                        Belum Dipilih
                                    </option>

                                    @foreach($gelombang as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('gelombang_id', request('gelombang_id')) == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_gelombang }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('gelombang_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    Desa akan otomatis ditautkan ke gelombang yang dipilih.
                                </small>
                            </div>
                        </div>

                        {{-- KUOTA --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kuota Total</label>

                                <input type="number"
                                       name="kuota_total"
                                       class="form-control @error('kuota_total') is-invalid @enderror"
                                       value="{{ old('kuota_total', 12) }}"
                                       min="1">

                                @error('kuota_total')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <hr>

                    {{-- STATUS --}}
                    <div class="form-group">
                        <label>Status Desa</label>

                        <select name="aktif"
                                class="form-control @error('aktif') is-invalid @enderror">

                            <option value="1"
                                {{ old('aktif', 1) == 1 ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ old('aktif') == 0 ? 'selected' : '' }}>
                                Nonaktif
                            </option>

                        </select>

                        @error('aktif')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary px-4">
                            <i class="fas fa-save mr-1"></i>
                            Simpan Desa
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

</section>
@endsection

@push('scripts')
<script>
$(function () {
    var desaPerKecamatan = @json($desaPerKecamatan ?? []);
    var form = document.getElementById('formDesa');

    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        if (form.dataset.confirmed === '1') {
            return;
        }

        var kecamatan = document.getElementById('kecamatan_id').value;
        var nama = (document.getElementById('nama_desa').value || '').trim();

        if (!kecamatan || !nama) {
            return;
        }

        var normalisasi = function (value) {
            return value.toLowerCase()
                .replace(/[^a-z0-9]+/g, ' ')
                .trim()
                .replace(/\s*2$/, '');
        };

        var target = normalisasi(nama);
        var daftar = desaPerKecamatan[kecamatan] || [];
        var mirip = daftar.find(function (item) {
            return normalisasi(item) === target;
        });

        if (!mirip) {
            return;
        }

        event.preventDefault();

        var pesan = 'Desa "' + mirip + '" sudah terdaftar di kecamatan ini. Tetap tambahkan desa baru?';

        if (window.confirm(pesan)) {
            form.dataset.confirmed = '1';
            form.requestSubmit();
        }
    });
});
</script>
@endpush
