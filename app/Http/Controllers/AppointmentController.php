<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function create()
    {
        $services = Service::where('is_active', true)->get();
        $barbers = User::where('role', 'barber')->where('is_active', true)->get();
        return view('appointments.create', compact('services', 'barbers'));
    }

    public function getAvailableSlots(Request $request)
    {
        $date = Carbon::parse($request->date);
        $barberId = $request->barber_id;
        $serviceId = $request->service_id;

        // Validar se o barbeiro existe
        $barber = User::find($barberId);
        if (!$barber) {
            return response()->json(['slots' => []]);
        }

        // Validar se o serviço existe
        $service = Service::find($serviceId);
        if (!$service) {
            return response()->json(['slots' => []]);
        }

        // Buscar o horário de funcionamento do barbeiro para o dia da semana
        $schedule = $barber->schedules()
            ->where('day_of_week', $date->format('l'))
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            return response()->json(['slots' => []]);
        }

        $slots = [];
        $startTime = Carbon::createFromTimeString($schedule->start_time);
        $endTime = Carbon::createFromTimeString($schedule->end_time);
        $duration = $service->duration_minutes;

        while ($startTime->copy()->addMinutes($duration)->lte($endTime)) {
            $slotStart = $startTime->copy();
            $slotEnd = $startTime->copy()->addMinutes($duration);

            // Verificar se existe agendamento conflitante
            $existingAppointment = Appointment::where('barber_id', $barberId)
                ->whereDate('appointment_date', $date)
                ->where('status', '!=', 'cancelled')
                ->where(function($query) use ($slotStart, $slotEnd) {
                    $query->whereBetween('start_time', [$slotStart->format('H:i:s'), $slotEnd->format('H:i:s')])
                          ->orWhereBetween('end_time', [$slotStart->format('H:i:s'), $slotEnd->format('H:i:s')]);
                })
                ->first();

            // Se não há conflito, adicionar o horário disponível como string simples
            if (!$existingAppointment) {
                $slots[] = $slotStart->format('H:i');
            }

            $startTime->addMinutes($duration);
        }

        return response()->json(['slots' => $slots]);
    }

    public function store(Request $request)
    {
        // Permitir agendamentos para hoje ou após
        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'phone' => 'required|string|min:11|max:11',
            'phone_whatsapp' => 'required|string|min:11',
            'service_id' => 'required|exists:services,id',
            'barber_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
        ], [
            'appointment_date.after_or_equal' => 'A data deve ser hoje ou posterior'
        ]);

        $customer = Customer::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'name' => $validated['name'],
                'email' => '',
                'phone_whatsapp' => $validated['phone_whatsapp'],
            ]
        );

        $service = Service::find($validated['service_id']);
        $endTime = Carbon::createFromTimeString($validated['start_time'])
            ->addMinutes($service->duration_minutes)
            ->format('H:i:s');

        $appointment = Appointment::create([
            'customer_id' => $customer->id,
            'barber_id' => $validated['barber_id'],
            'service_id' => $validated['service_id'],
            'appointment_date' => $validated['appointment_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $endTime,
            'status' => 'pending',
            'price' => $service->price,
        ]);

        return response()->json([
            'success' => true,
            'whatsapp_link' => $appointment->getWhatsAppLink(),
            'message' => 'Agendamento realizado com sucesso!',
        ]);
    }
}
