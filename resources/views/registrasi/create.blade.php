@extends('layouts.app')

@section('title', 'Tambah Registrasi')

@section('content')

<style>
    .form-page-header {
        margin-bottom: 28px;
    }

    .form-page-header h1 {
        margin-bottom: 7px;
    }

    .form-page-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .registration-form-card {
        max-width: 850px;
        margin: 0 auto;
        border: 1px solid #e8edf5;
        border-radius: 15px;
        overflow: hidden;
        background: #fff;
    }

    .form-card-header {
        padding: 20px 25px;
        background: #f5f8fd;
        border-bottom: 1px solid #e8edf5;
    }

    .form-card-header h5 {
        font-size: 15px;
        margin-bottom: 5px;
    }

    .form-card-header p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
    }

    .form-card-body {
        padding: 28px;
    }

    .form-section-title {
        color: #1e40af;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-group .form-control,
    .form-group .form-select {
        min-height: 45px;
        border-radius: 9px;
        font-size: 13px;
    }

    .form-group textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .form-hint {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 7px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 22px;
        border-top: 1px solid #edf1f6;
        margin-top: 8px;
    }

    .required-mark {
        color: #ef4444;
    }

    @media (max-width: 575px) {
        .form-card-body {
            padding: 19px;
        }

        .form-card-header {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn {
            width: 100%;
        }
    }
</style>

{{-- HEADER --}}
<div class="form-page-header">
    <h1>Tambah Registrasi</h1>
    <p>
        Daftarkan pasien untuk mendapatkan nomor antrean pemeriksaan.
    </p>
</div>

{{-- ERROR VALIDASI --}}
@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <strong>Registrasi belum dapat disimpan.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- FORM CARD --}}
<div class="registration-form-card">

    <div class="form-card-header">
        <h5>Informasi Registrasi Pasien</h5>
        <p>Lengkapi informasi berikut dengan benar.</p>
    </div>

    <div class="form-card-body">

        <form action="{{ route('registrasi.store') }}" method="POST">
            @csrf

            <div class="form-section-title">
                Data Pasien dan Dokter
            </div>

            <div class="form-group">
                <label for="patient_id">
                    Pilih Pasien <span class="required-mark">*</span>
                </label>

                <select
                    name="patient_id"
                    id="patient_id"
                    class="form-select @error('patient_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Pasien --</option>

                    @foreach ($patients as $patient)
                        <option
                            value="{{ $patient->id }}"
                            {{ old('patient_id') == $patient->id ? 'selected' : '' }}
                        >
                            {{ $patient->name }}
                        </option>
                    @endforeach
                </select>

                @error('patient_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="form-hint">
                    Pilih pasien yang akan melakukan pemeriksaan.
                </small>
            </div>

            <div class="form-group">
                <label for="doctor_id">
                    Pilih Dokter Aktif <span class="required-mark">*</span>
                </label>

                <select
                    name="doctor_id"
                    id="doctor_id"
                    class="form-select @error('doctor_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Dokter --</option>

                    @foreach ($doctors as $doctor)
                        <option
                            value="{{ $doctor->id }}"
                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}
                        >
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>

                @error('doctor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="form-hint">
                    Hanya dokter dengan status aktif yang dapat dipilih.
                </small>
            </div>

            <div class="form-section-title mt-4">
                Detail Pemeriksaan
            </div>

            <div class="form-group">
                <label for="registration_date">
                    Tanggal Registrasi <span class="required-mark">*</span>
                </label>

                <input
                    type="date"
                    name="registration_date"
                    id="registration_date"
                    class="form-control @error('registration_date') is-invalid @enderror"
                    value="{{ old('registration_date', date('Y-m-d')) }}"
                    required
                >

                @error('registration_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="complaint">
                    Keluhan Pasien
                </label>

                <textarea
                    name="complaint"
                    id="complaint"
                    class="form-control @error('complaint') is-invalid @enderror"
                    rows="4"
                    placeholder="Tuliskan keluhan yang dirasakan pasien..."
                >{{ old('complaint') }}</textarea>

                @error('complaint')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="form-hint">
                    Bagian ini boleh dikosongkan jika belum ada informasi keluhan.
                </small>
            </div>

            <div class="form-actions">
                <a href="{{ route('registrasi.index') }}"
                   class="btn btn-light border">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Registrasi
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
