@extends('layouts.app')

@section('title', 'Detail Desa')

@section('content')
<section class="section">

    <div class="section-header d-flex justify-content-between align-items-center">
        <h1>Detail Desa</h1>

        <div>
            <a href="{{ route('desa.edit', $desa->id) }}"
               class="btn btn-warning">
                <i class="fas fa-edit mr-1"></i>
                Edit
            </a>

            <a href="{{ route('desa.index') }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="section-body">

        {{-- INFORMASI DESA --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header">
                <h4>Informasi Desa</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    {{-- NAMA DESA --}}
                    <div class="col-md-4 mb-4">
                        <small class="text-muted d-block">
                            Nama Desa
                        </small>

                        <strong class="h6">
                            {{ $desa->nama_desa }}
                        </strong>
                    </div>

                    {{-- KECAMATAN --}}
                    <div class="col-md-4 mb-4">
                        <small class="text-muted d-block">
                            Kecamatan
                        </small>

                        <strong class="h6">
                            {{ $desa->kecamatan->nama_kecamatan }}
                        </strong>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-4 mb-4">
                        <small class="text-muted d-block">
                            Status
                        </small>

                        <div>
                            @if($desa->aktif)
                                <span class="badge badge-success px-3 py-2">
                                    Aktif
                                </span>
                            @else
                                <span class="badge badge-warning px-3 py-2">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- STATISTIK --}}
        <div class="row">

            <div class="col-md-4">
                <div class="card shadow-sm">

                    <div class="card-body text-center">
                        <h6 class="text-muted">
                            Jumlah Gelombang
                        </h6>

                        <h2 class="mb-0">
                            {{ $jumlahGelombang }}
                        </h2>
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">

                    <div class="card-body text-center">
                        <h6 class="text-muted">
                            Total Kuota
                        </h6>

                        <h2 class="mb-0">
                            {{ $totalKuota }}
                        </h2>
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">

                    <div class="card-body text-center">
                        <h6 class="text-muted">
                            Gelombang Aktif
                        </h6>

                        <h2 class="mb-0">
                            {{ $desaGelombangAktif->count() }}
                        </h2>
                    </div>

                </div>
            </div>

        </div>

        {{-- PENEMPATAN GELOMBANG --}}
        <div class="card shadow-sm mt-4">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Penempatan Gelombang</h4>

                @if($gelombangs->isNotEmpty())
                    <button type="button"
                            class="btn btn-primary btn-sm"
                            data-toggle="modal"
                            data-target="#modalTambahPenempatan">
                        <i class="fas fa-plus mr-1"></i>
                        Tambah Penempatan
                    </button>
                @endif
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>
                            <tr>
                                <th>Gelombang</th>
                                <th>Kuota</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($desa->desaGelombang as $item)

                                <tr>

                                    <td>
                                        {{ $item->gelombang->nama_gelombang ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="badge badge-info">
                                            {{ $item->kuota_total }} Orang
                                        </span>
                                    </td>

                                    <td>
                                        @if($item->status === 'dibuka')
                                            <span class="badge badge-success">
                                                Dibuka
                                            </span>
                                        @elseif($item->status === 'penuh')
                                            <span class="badge badge-danger">
                                                Penuh
                                            </span>
                                        @elseif($item->status === 'ditutup')
                                            <span class="badge badge-dark">
                                                Ditutup
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                Draft
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3"
                                        class="text-center text-muted py-4">
                                        Belum ada penempatan gelombang.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</section>

        {{-- MODAL TAMBAH PENEMPATAN --}}
        <div class="modal fade" id="modalTambahPenempatan" tabindex="-1" role="dialog" aria-labelledby="modalTambahPenempatanLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="{{ route('desa.gelombang.store', $desa->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTambahPenempatanLabel">
                                Tambah Penempatan Gelombang
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="form-group">
                                <label for="tambahGelombangId">Gelombang</label>
                                <select name="gelombang_id" id="tambahGelombangId" class="form-control" required>
                                    @foreach($gelombangs as $gelombangItem)
                                        <option value="{{ $gelombangItem->id }}">
                                            {{ $gelombangItem->nama_gelombang }} ({{ $gelombangItem->tahun }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-md-0">
                                        <label for="tambahKuota">Kuota</label>
                                        <input type="number" name="kuota_total" id="tambahKuota" class="form-control" value="12" min="1">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-md-0">
                                        <label for="tambahStatus">Status</label>
                                        <select name="status" id="tambahStatus" class="form-control">
                                            <option value="dibuka" selected>Dibuka</option>
                                            <option value="draft">Draft</option>
                                            <option value="ditutup">Ditutup</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

@endsection
