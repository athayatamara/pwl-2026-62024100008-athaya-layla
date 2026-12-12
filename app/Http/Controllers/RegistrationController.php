<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $doctor_id = $request->doctor_id;
        $status = $request->status;
        $date = $request->date;

        $direction = $request->direction;

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        $registrations = Registration::with([
            'patient',
            'doctor',
            'queue'
        ])
            ->when($search, function ($query, $search) {
                $query->whereHas('patient', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
            })
            ->when($doctor_id, function ($query, $doctor_id) {
                $query->where('doctor_id', $doctor_id);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($date, function ($query, $date) {
                $query->whereDate('registration_date', $date);
            })
            ->orderBy('registration_date', $direction)
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        $statuses = Registration::select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        return view('registrasi.index', compact(
            'registrations',
            'doctors',
            'statuses'
        ));
    }

    public function create()
    {
        $patients = Patient::all();

        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('registrasi.create', compact(
            'patients',
            'doctors'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'registration_date' => 'required|date',
            'complaint' => 'nullable|string',
        ]);

        $doctor = Doctor::where('is_active', true)
            ->find($validated['doctor_id']);

        if (!$doctor) {
            return back()
                ->withErrors([
                    'doctor_id' => 'Dokter yang dipilih tidak aktif.'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {

            $registration = Registration::create([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $validated['doctor_id'],
                'registration_date' => $validated['registration_date'],
                'complaint' => $validated['complaint'] ?? null,
                'status' => 'waiting',
            ]);

            Queue::create([
                'registration_id' => $registration->id,
                'queue_number' => $this->nextQueueNumber(),
                'status' => 'waiting',
            ]);
        });

        return redirect()
            ->route('registrasi.index')
            ->with('success', 'Registrasi dan nomor antrean berhasil dibuat.');
    }

    private function nextQueueNumber()
    {
        $lastNumber = Queue::whereDate('created_at', today())
            ->max('queue_number');

        return ($lastNumber ?? 0) + 1;
    }

    public function startExamination($id)
    {
        $registration = Registration::with('queue')->findOrFail($id);

        if ($registration->status !== 'waiting') {
            return back()->with(
                'error',
                'Registrasi tidak dapat memulai pemeriksaan.'
            );
        }

        if (!$registration->queue) {
            return back()->with(
                'error',
                'Data antrean tidak ditemukan.'
            );
        }

        DB::transaction(function () use ($registration) {
            $registration->update([
                'status' => 'in_progress',
            ]);

            $registration->queue->update([
                'status' => 'in_progress',
            ]);
        });

        return back()->with(
            'success',
            'Pemeriksaan berhasil dimulai.'
        );
    }

    public function completeExamination($id)
    {
        $registration = Registration::with('queue')->findOrFail($id);

        if ($registration->status !== 'in_progress') {
            return back()->with(
                'error',
                'Pemeriksaan belum dimulai.'
            );
        }

        if (!$registration->queue) {
            return back()->with(
                'error',
                'Data antrean tidak ditemukan.'
            );
        }

        DB::transaction(function () use ($registration) {
            $registration->update([
                'status' => 'completed',
            ]);

            $registration->queue->update([
                'status' => 'completed',
            ]);
        });

        return back()->with(
            'success',
            'Pemeriksaan berhasil diselesaikan.'
        );
    }
}