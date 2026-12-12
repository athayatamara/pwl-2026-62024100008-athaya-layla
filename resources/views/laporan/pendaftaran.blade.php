@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')

<h1 class="mb-4">Laporan Pendaftaran</h1>

{{-- Pesan Error Validasi --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Form Filter Tanggal --}}
<div class="card shadow-sm mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Periode Pendaftaran</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('laporan.pendaftaran') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input
                        type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ request('start_date') }}"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input
                        type="date"
                        name="end_date"
                        class="form-control"
                        value="{{ request('end_date') }}"
                    >
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('laporan.pendaftaran') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Ringkasan Laporan --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <h6 class="text-muted">Total Pendaftaran</h6>
                <h2 class="text-primary">{{ $total }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-warning">
            <div class="card-body">
                <h6 class="text-muted">Menunggu</h6>
                <h2 class="text-warning">{{ $waiting }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-info">
            <div class="card-body">
                <h6 class="text-muted">Sedang Diperiksa</h6>
                <h2 class="text-info">{{ $inProgress }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <h6 class="text-muted">Selesai</h6>
                <h2 class="text-success">{{ $completed }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- Tabel Laporan Pendaftaran --}}
<div class="card shadow-sm">

    <div class="card-header">
        <h5 class="mb-0">Data Laporan Pendaftaran</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">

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
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $registration->registration_date }}
                            </td>

                            <td>
                                {{ $registration->patient->name ?? '-' }}
                            </td>

                            <td>
                                {{ $registration->doctor->name ?? '-' }}
                            </td>

                            <td>
                                {{ $registration->complaint ?? '-' }}
                            </td>

                            <td>
                                @if (in_array($registration->status, ['waiting', 'Menunggu']))
                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>
                                @elseif ($registration->status == 'in_progress')
                                    <span class="badge bg-info text-dark">
                                        Sedang Diperiksa
                                    </span>
                                @elseif ($registration->status == 'completed')
                                    <span class="badge bg-success">
                                        Selesai
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $registration->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Tidak ada data pendaftaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <p class="text-muted mb-0">
            Total data: {{ $total }} pendaftaran
        </p>

    </div>
</div>

@endsection
