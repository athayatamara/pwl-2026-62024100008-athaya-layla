@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="mb-4">Dashboard Klinik</h1>

{{-- Ringkasan Dashboard --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-4">

    <div class="col">
        <div class="card shadow-sm border-primary h-100">
            <div class="card-body py-3">
                <h6 class="text-muted mb-2">Total Pasien</h6>
                <h2 class="text-primary fw-bold mb-0">
                    {{ $jumlahPasien }}
                </h2>
                <small class="text-muted">
                    Jumlah seluruh pasien terdaftar.
                </small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card shadow-sm border-success h-100">
            <div class="card-body py-3">
                <h6 class="text-muted mb-2">Dokter Aktif</h6>
                <h2 class="text-success fw-bold mb-0">
                    {{ $jumlahDokter }}
                </h2>
                <small class="text-muted">
                    Jumlah dokter aktif melayani.
                </small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card shadow-sm border-info h-100">
            <div class="card-body py-3">
                <h6 class="text-muted mb-2">Total Poli</h6>
                <h2 class="text-info fw-bold mb-0">
                    {{ $jumlahPoli }}
                </h2>
                <small class="text-muted">
                    Jumlah poli yang tersedia.
                </small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card shadow-sm border-warning h-100">
            <div class="card-body py-3">
                <h6 class="text-muted mb-2">Pendaftaran Hari Ini</h6>
                <h2 class="text-warning fw-bold mb-0">
                    {{ $pendaftaranHariIni }}
                </h2>
                <small class="text-muted">
                    Jumlah pendaftaran hari ini.
                </small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card shadow-sm border-danger h-100">
            <div class="card-body py-3">
                <h6 class="text-muted mb-2">Pasien Menunggu</h6>
                <h2 class="text-danger fw-bold mb-0">
                    {{ $pasienMenunggu }}
                </h2>
                <small class="text-muted">
                    Antrean pasien hari ini.
                </small>
            </div>
        </div>
    </div>

</div>

{{-- Pendaftaran Terbaru --}}
<div class="card shadow-sm">

    <div class="card-header bg-light">
        <h5 class="mb-0">5 Pendaftaran Terbaru</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Pendaftaran</th>
                        <th>Nama Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pendaftaranTerbaru as $pendaftaran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $pendaftaran->registration_date }}</td>

                            <td>
                                {{ $pendaftaran->patient->name ?? '-' }}
                            </td>

                            <td>
                                {{ $pendaftaran->doctor->name ?? '-' }}
                            </td>

                            <td>
                                {{ $pendaftaran->complaint ?? '-' }}
                            </td>

                            <td>
                                @if (in_array($pendaftaran->status, ['waiting', 'Menunggu']))
                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>
                                @elseif ($pendaftaran->status == 'in_progress')
                                    <span class="badge bg-info text-dark">
                                        Sedang Diperiksa
                                    </span>
                                @elseif ($pendaftaran->status == 'completed')
                                    <span class="badge bg-success">
                                        Selesai
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $pendaftaran->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data pendaftaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
