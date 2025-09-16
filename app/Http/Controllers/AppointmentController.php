<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;

class AppointmentController extends Controller
{
    // 🔹 MÉTODO INDEX (FALTANTE) - Agrégalo aquí
    public function index()
    {
        $appointments = Appointment::where('patient_id', auth()->id())
            ->with('doctor')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    // 🔹 MÉTODO STORE - Para crear turnos
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
        ]);

        Appointment::create([
            'doctor_id' => $request->doctor_id,
            'patient_id' => auth()->id(),
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'reservado',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Turno reservado correctamente.');
    }

    // 🔹 MÉTODO CANCEL - Para cancelar turnos
    public function cancel($id)
    {
        try {
            // Buscar el turno
            $appointment = Appointment::findOrFail($id);
            
            // Verificar que el turno pertenece al usuario actual
            if ($appointment->patient_id !== auth()->id()) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No puedes cancelar este turno'
                    ], 403);
                }
                return redirect()->back()->with('error', 'No puedes cancelar este turno');
            }
            
            // Verificar que no esté ya cancelado
            if ($appointment->status === 'cancelado') {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'El turno ya está cancelado'
                    ], 400);
                }
                return redirect()->back()->with('error', 'El turno ya está cancelado');
            }
            
            // Actualizar el estado a cancelado
            $appointment->update([
                'status' => 'cancelado',
                'updated_at' => now()
            ]);
            
            // Responder con JSON para AJAX
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Turno cancelado exitosamente'
                ]);
            }
            
            return redirect()->back()->with('success', 'Turno cancelado exitosamente');
            
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al cancelar el turno'
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Error al cancelar el turno');
        }
    }
}