<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        $query = Registration::query();

        if ($request->filled('start_date')) {
            $query->whereDate(
                'registration_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $query->whereDate(
                'registration_date',
                '<=',
                $request->end_date
            );
        }

        $total = (clone $query)->count();

        // Menghitung status Menunggu
        $waiting = (clone $query)
            ->whereIn('status', ['waiting', 'Menunggu'])
            ->count();

        // Menghitung status Sedang Diperiksa
        $inProgress = (clone $query)
            ->where('status', 'in_progress')
            ->count();

        // Menghitung status Selesai
        $completed = (clone $query)
            ->where('status', 'completed')
            ->count();

        $registrations = (clone $query)
            ->with(['patient', 'doctor'])
            ->orderBy('registration_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('laporan.pendaftaran', compact(
            'registrations',
            'total',
            'waiting',
            'inProgress',
            'completed'
        ));
    }
}
