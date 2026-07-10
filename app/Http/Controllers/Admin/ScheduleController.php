<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('barber');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $appointments = Appointment::with('customer', 'service', 'barber')
                ->orderBy('appointment_date', 'desc')
                ->paginate(15);
        } else {
            $appointments = Appointment::where('barber_id', $user->id)
                ->with('customer', 'service', 'barber')
                ->orderBy('appointment_date', 'desc')
                ->paginate(15);
        }

        return view('admin.appointments', compact('appointments'));
    }

    public function confirm(Appointment $appointment)
    {
        $user = Auth::user();

        // Verificar permissão
        if (!$user->isAdmin() && $appointment->barber_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Não autorizado'], 403);
        }

        // Se já está concluído, não fazer nada
        if ($appointment->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Este agendamento já foi marcado como concluído'
            ]);
        }

        // Atualizar status para concluído
        $appointment->update(['status' => 'completed']);

        // Verificar se transação já existe
        $existingTransaction = Transaction::where('appointment_id', $appointment->id)->first();

        if (!$existingTransaction) {
            // Criar transação com ganho (DATA DE HOJE para o cálculo funcionar)
            Transaction::create([
                'barber_id' => $appointment->barber_id,
                'appointment_id' => $appointment->id,
                'amount' => $appointment->price,
                'type' => 'income',
                'description' => "Serviço: {$appointment->service->name} - Cliente: {$appointment->customer->name}",
                'transaction_date' => now()->toDateString(), // Sempre hoje
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Atendimento confirmado! R$ " . number_format($appointment->price, 2, ',', '.') . " adicionado aos ganhos de hoje",
            'amount' => $appointment->price
        ]);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $appointment->barber_id !== $user->id) {
            return response()->json(['success' => false], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
        ]);

        $appointment->update($validated);

        return response()->json(['success' => true]);
    }
}