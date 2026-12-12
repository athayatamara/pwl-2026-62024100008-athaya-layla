@extends('layouts.app')

@section('title', 'Data Registrasi')

@section('content')

<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 28px;
    }

    .page-heading h1 {
        margin-bottom: 6px;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .section-card {
        border: 1px solid #e8edf5;
        border-radius: 14px;
        background: #fff;
        margin-bottom: 24px;
    }

    .section-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #edf1f6;
    }

    .section-card-header h5 {
        font-size: 14px;
        margin: 0;
    }

    .section-card-body {
        padding: 22px;
    }

    .filter-actions {
        display: flex;
        gap: 9px;
        margin-top: 20px;
    }

    .table-container {
        border: 1px solid #e8edf5;
        border-radius: 13px;
        overflow: hidden;
    }

    .registration-table {
        margin-bottom: 0;
        min-width: 850px;
    }

    .registration-table thead th {
        background: #f5f8fd;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        padding: 16px 14px;
        border-bottom: 1px solid #e8edf5;
    }

    .registration-table tbody td {
        padding: 16px 14px;
        font-size: 12px;
        border-bottom: 1px solid #edf1f6;
    }

    .registration-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .registration-table tbody tr:hover {
        background: #f8fbff;
    }

    .patient-name {
        font-weight: 700;
        color: #1e293b;
    }

    .doctor-name {
        color: #475569;
    }

    .queue-number {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 800;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-waiting {
        color: #b45309;
        background: #fef3c7;
    }

    .status-progress {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .status-completed {
        color: #047857;
        background: #d1fae5;
    }

    .status-other {
        color: #64748b;
        background: #f1f5f9;
    }

    .action-button {
        white-space: nowrap;
        font-size: 11px;
        padding: 8px 11px;
    }

    .table-footer {
        padding: 17px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px !important;
        color: #94a3b8;
    }

    @media (max-width: 767px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .section-card-body {
            padding: 16px;
        }

        .filter-actions {
            flex-wrap: wrap;
        }
    }
</style>

{{-- HEADER --}}
<div class="page-heading">
    <div>
        <h1>Data Registrasi</h1>
        <p class="page-subtitle">
            Kelola data pendaftaran dan antrean pasien klinik.
        </p>
    </div>

    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'registration')
        <a href="{{ route('registrasi.create') }}" class="btn btn-primary">
            + Tambah Registrasi
        </a>
    @endif
</div>

{{-- NOTIFIKASI --}}
@if (session('success'))
    <div class="alert alert-success mb-4">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger mb-4">
        {{ session('error') }}
    </div>
@endif

{{-- FILTER --}}
<div class="section-card">
    <div class="section-card-header">
        <h5>Filter dan Pencarian</h5>
    </div>

    <div class="section-card-body">
        <form action="{{ route('registrasi.index') }}" method="GET">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nama Pasien</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama pasien..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dokter</label>
                    <select name="doctor_id" class="form-select">
                        <option value="">Semua Dokter</option>

                        @foreach ($doctors as $doctor)
                            <option
                                value="{{ $doctor->id }}"
                                {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}
                            >
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status Registrasi</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>

                        @foreach ($statuses as $item)
                            <option
                                value="{{ $item }}"
                                {{ request('status') == $item ? 'selected' : '' }}
                            >
                                {{ ucfirst(str_replace('_', ' ', $item)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Registrasi</label>
                    <input
                        type="date"
                        name="date"
                        class="form-control"
                        value="{{ request('date') }}"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Urutkan Tanggal</label>
                    <select name="direction" class="form-select">
                        <option value="desc"
                            {{ request('direction', 'desc') == 'desc' ? 'selected' : '' }}>
                            Terbaru
                        </option>

                        <option value="asc"
                            {{ request('direction') == 'asc' ? 'selected' : '' }}>
                            Terlama
                        </option>
                    </select>
                </div>

            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    Cari dan Filter
                </button>

                <a href="{{ route('registrasi.index') }}"
                   class="btn btn-light border">
                    Reset Filter
                </a>
            </div>

        </form>
    </div>
</div>

{{-- TABEL --}}
<div class="section-card">

    <div class="section-card-header d-flex justify-content-between align-items-center">
        <h5>Daftar Registrasi Pasien</h5>

        <span class="text-muted" style="font-size: 11px;">
            Total {{ $registrations->total() }} data
        </span>
    </div>

    <div class="table-responsive">
        <div class="table-container" style="border: 0; border-radius: 0;">
            <table class="table registration-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Antrean</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>
                                {{ $registrations->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($registration->registration_date)->format('d M Y') }}
                            </td>

                            <td>
                                @if ($registration->queue)
                                    <span class="queue-number">
                                        {{ $registration->queue->queue_number }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="patient-name">
                                    {{ $registration->patient?->name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="doctor-name">
                                    {{ $registration->doctor?->name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $status = $registration->status;
                                    $statusClass = 'status-other';

                                    if ($status === 'waiting' || $status === 'Menunggu') {
                                        $statusClass = 'status-waiting';
                                    } elseif ($status === 'in_progress') {
                                        $statusClass = 'status-progress';
                                    } elseif ($status === 'completed') {
                                        $statusClass = 'status-completed';
                                    }
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>

                            <td>
                                @if (auth()->user()->role === 'doctor')

                                    @if ($registration->status === 'waiting')
                                        <form
                                            action="{{ route('registrasi.start', $registration->id) }}"
                                            method="POST"
                                        >
                                            @csrf

                                            <button type="submit"
                                                class="btn btn-primary action-button">
                                                Mulai Pemeriksaan
                                            </button>
                                        </form>

                                    @elseif ($registration->status === 'in_progress')
                                        <form
                                            action="{{ route('registrasi.complete', $registration->id) }}"
                                            method="POST"
                                        >
                                            @csrf

                                            <button type="submit"
                                                class="btn btn-success action-button">
                                                Selesaikan
                                            </button>
                                        </form>

                                    @else
                                        <span class="text-muted">Tidak ada aksi</span>
                                    @endif

                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <div style="font-size: 30px; margin-bottom: 10px;">
                                    ◌
                                </div>
                                <strong>Data registrasi tidak ditemukan</strong>
                                <div class="small mt-1">
                                    Coba ubah kata kunci atau filter pencarian.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- FOOTER TABEL --}}
    <div class="table-footer">

        <div class="text-muted" style="font-size: 12px;">
            Menampilkan {{ $registrations->firstItem() ?? 0 }}
            sampai {{ $registrations->lastItem() ?? 0 }}
            dari {{ $registrations->total() }} data
        </div>

        <div>
            {{ $registrations->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@endsection
