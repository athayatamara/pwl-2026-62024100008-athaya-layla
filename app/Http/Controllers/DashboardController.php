<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total pasien
        $jumlahPasien = Patient::count();

        // Menghitung jumlah dokter aktif
        $jumlahDokter = Doctor::where('is_active', true)->count();

        // Menghitung total poli
        $jumlahPoli = Poli::count();

        // Menghitung pendaftaran hari ini
        $pendaftaranHariIni = Registration::whereDate(
            'registration_date',
            today()
        )->count();

        // Menghitung pasien yang masih menunggu hari ini
        $pasienMenunggu = Registration::whereDate(
            'registration_date',
            today()
        )->whereIn('status', ['waiting', 'Menunggu'])->count();

        // Menghitung pasien yang sedang diperiksa hari ini
        $pasienDiperiksa = Registration::whereDate(
            'registration_date',
            today()
        )->where('status', 'in_progress')->count();

        // Menghitung pemeriksaan yang selesai hari ini
        $pasienSelesai = Registration::whereDate(
            'registration_date',
            today()
        )->where('status', 'completed')->count();

        // Mengambil 5 pendaftaran terbaru beserta relasinya
        $pendaftaranTerbaru = Registration::with([
            'patient',
            'doctor'
        ])
            ->orderBy('registration_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'jumlahPasien',
            'jumlahDokter',
            'jumlahPoli',
            'pendaftaranHariIni',
            'pasienMenunggu',
            'pasienDiperiksa',
            'pasienSelesai',
            'pendaftaranTerbaru'
        ));
    }
}
