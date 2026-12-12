@extends('layouts.app')

@section('title', 'Detail Pasien')

@section('content')

<h1>Detail Pasien</h1>

<div class="card">
    <div class="card-body">

        <div class="mb-3">
            <label class="form-label fw-bold">Foto Pasien</label>
            <div>
                @if ($pasien->photo)
                    <img
                        src="{{ asset('storage/' . $pasien->photo) }}"
                        alt="Foto {{ $pasien->name }}"
                        width="150"
                        height="150"
                        style="object-fit: cover; border-radius: 8px;"
                    >
                @else
                    <p class="text-muted">Belum ada foto pasien.</p>
                @endif
            </div>
        </div>

        <hr>

        <p><strong>Nomor Rekam Medis:</strong>
            {{ $pasien->medical_record_number }}
        </p>

        <p><strong>Nama Pasien:</strong>
            {{ $pasien->name }}
        </p>

        <p><strong>Jenis Kelamin:</strong>
            {{ $pasien->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
        </p>

        <p><strong>Tanggal Lahir:</strong>
            {{ $pasien->birth_date }}
        </p>

        <p><strong>Alamat:</strong>
            {{ $pasien->address ?? '-' }}
        </p>

        <p><strong>Nomor Telepon:</strong>
            {{ $pasien->phone ?? '-' }}
        </p>

        <a href="{{ route('pasien.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('pasien.edit', $pasien->id) }}"
           class="btn btn-warning">
            Edit Pasien
        </a>

    </div>
</div>

@endsection
