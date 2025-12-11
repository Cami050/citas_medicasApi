<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index()
    {
        return response()->json(Appointment::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string',
            'doctor_name' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
            'reason' => 'nullable|string',
            'status' => ['required', Rule::in(['pendiente', 'realizada', 'cancelada'])]
        ]);

        $appointment = Appointment::create($request->all());

        return response()->json([
            'message' => 'Cita creada correctamente',
            'data' => $appointment
        ], 201);
    }

    public function show($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json(['error' => 'Cita no encontrada'], 404);
        }

        return response()->json($appointment, 200);
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json(['error' => 'Cita no encontrada'], 404);
        }

        $request->validate([
            'patient_name' => 'sometimes|required|string',
            'doctor_name' => 'sometimes|required|string',
            'date' => 'sometimes|required|date',
            'time' => 'sometimes|required|string',
            'reason' => 'nullable|string',
            'status' => ['sometimes', 'required', Rule::in(['pendiente', 'realizada', 'cancelada'])]
        ]);

        $appointment->update($request->all());

        return response()->json([
            'message' => 'Cita actualizada correctamente',
            'data' => $appointment
        ], 200);
    }

    public function destroy($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json(['error' => 'Cita no encontrada'], 404);
        }

        $appointment->delete();

        return response()->json(['message' => 'Cita eliminada'], 200);
    }
}