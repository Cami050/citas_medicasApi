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
        // Validation
        // dd($request->all());
        $validatedData = $request->validate([
            'patient_name' => 'required|string|max:255',
            'doctor_name' => 'required|string|max:255',
            'date'  => 'required|date_format:Y-m-d|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'reason' => 'required|string|max:255',
            'status' => 'required|string|max:50',
            'descripcion' => 'required|string|max:255',
        ]);

        // Create appointment
        $appointment = Appointment::create($validatedData);

        return response()->json([
            'message' => 'Appointment created successfully',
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
            'status' => ['sometimes', 'required', Rule::in(['pendiente', 'realizada', 'cancelada'])],
            'descripcion' => 'sometimes|required|string',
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