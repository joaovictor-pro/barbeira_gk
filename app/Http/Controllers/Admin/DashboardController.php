<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('barber');
    }

    public function index()
    {
        $this->cleanupOldTransactions();
        $barber = Auth::user();
        $today = Carbon::today();

        if ($barber->isAdmin()) {
            // Mostrar todos os agendamentos de hoje
            $todayAppointments = Appointment::whereDate('appointment_date', $today)
                ->with('customer', 'service', 'barber')
                ->get();

            // Contar apenas concluídos
            $completedToday = $todayAppointments->where('status', 'completed')->count();

            $nextAppointment = Appointment::whereDate('appointment_date', $today)
                ->where('status', '!=', 'cancelled')
                ->with('customer', 'service', 'barber')
                ->orderBy('start_time')
                ->first();

            // Ganhos vêm das transações (apenas concluídos)
            $dailyEarnings = Transaction::whereDate('transaction_date', $today)
                ->where('type', 'income')
                ->sum('amount');

            $weeklyEarnings = Transaction::whereBetween('transaction_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
                ->where('type', 'income')
                ->sum('amount');

            $monthlyEarnings = Transaction::whereYear('transaction_date', now()->year)
                ->whereMonth('transaction_date', now()->month)
                ->where('type', 'income')
                ->sum('amount');
        } else {
            $todayAppointments = Appointment::where('barber_id', $barber->id)
                ->whereDate('appointment_date', $today)
                ->with('customer', 'service')
                ->get();

            $completedToday = $todayAppointments->where('status', 'completed')->count();

            $nextAppointment = Appointment::where('barber_id', $barber->id)
                ->whereDate('appointment_date', $today)
                ->where('status', '!=', 'cancelled')
                ->with('customer', 'service')
                ->orderBy('start_time')
                ->first();

            $dailyEarnings = $this->getDailyEarnings($barber, $today->toDateString());
            $weeklyEarnings = $this->getWeeklyEarnings($barber);
            $monthlyEarnings = $this->getMonthlyEarnings($barber);
        }

        $chartData = $this->getEarningsData($barber);

        return view('admin.dashboard', compact(
            'todayAppointments',
            'completedToday',
            'nextAppointment',
            'dailyEarnings',
            'weeklyEarnings',
            'monthlyEarnings',
            'chartData'
        ));
    }

    public function getDashboardData()
    {
        $this->cleanupOldTransactions();
        $barber = Auth::user();
        $today = Carbon::today();

        if ($barber->isAdmin()) {
            $todayAppointments = Appointment::whereDate('appointment_date', $today)
                ->with('customer', 'service', 'barber')
                ->get();

            $completedToday = $todayAppointments->where('status', 'completed')->count();

            $dailyEarnings = Transaction::whereDate('transaction_date', $today)
                ->where('type', 'income')
                ->sum('amount');

            $weeklyEarnings = Transaction::whereBetween('transaction_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
                ->where('type', 'income')
                ->sum('amount');

            $monthlyEarnings = Transaction::whereYear('transaction_date', now()->year)
                ->whereMonth('transaction_date', now()->month)
                ->where('type', 'income')
                ->sum('amount');
        } else {
            $todayAppointments = Appointment::where('barber_id', $barber->id)
                ->whereDate('appointment_date', $today)
                ->with('customer', 'service')
                ->get();

            $completedToday = $todayAppointments->where('status', 'completed')->count();

            $dailyEarnings = $this->getDailyEarnings($barber, $today->toDateString());
            $weeklyEarnings = $this->getWeeklyEarnings($barber);
            $monthlyEarnings = $this->getMonthlyEarnings($barber);
        }

        $chartData = $this->getEarningsData($barber);

        // Retornar apenas os concluídos para lista
        $completedAppointments = $todayAppointments->where('status', 'completed');

        return response()->json([
            'todayCount' => $completedToday,
            'dailyEarnings' => $dailyEarnings,
            'weeklyEarnings' => $weeklyEarnings,
            'monthlyEarnings' => $monthlyEarnings,
            'chartData' => $chartData,
            'appointments' => $completedAppointments->map(function($apt) {
                return [
                    'customer_name' => $apt->customer->name,
                    'start_time' => $apt->start_time,
                    'service_name' => $apt->service->name,
                    'barber_name' => $apt->barber->name ?? 'N/A',
                    'price' => $apt->price,
                ];
            })->values(),
        ]);
    }

    private function getDailyEarnings($barber, $date)
    {
        if ($barber->isAdmin()) {
            return Transaction::whereDate('transaction_date', $date)
                ->where('type', 'income')
                ->sum('amount');
        }
        return $barber->transactions()
            ->whereDate('transaction_date', $date)
            ->where('type', 'income')
            ->sum('amount');
    }

    private function getWeeklyEarnings($barber)
    {
        if ($barber->isAdmin()) {
            return Transaction::whereBetween('transaction_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
                ->where('type', 'income')
                ->sum('amount');
        }
        return $barber->transactions()
            ->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->where('type', 'income')
            ->sum('amount');
    }

    private function getMonthlyEarnings($barber)
    {
        if ($barber->isAdmin()) {
            return Transaction::whereYear('transaction_date', now()->year)
                ->whereMonth('transaction_date', now()->month)
                ->where('type', 'income')
                ->sum('amount');
        }
        return $barber->transactions()
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->where('type', 'income')
            ->sum('amount');
    }

    private function getEarningsData($barber)
    {
        $days = [];
        $amounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $days[] = Carbon::parse($date)->format('d/m');

            if ($barber->isAdmin()) {
                $amount = Transaction::whereDate('transaction_date', $date)
                    ->where('type', 'income')
                    ->sum('amount');
            } else {
                $amount = $barber->transactions()
                    ->whereDate('transaction_date', $date)
                    ->where('type', 'income')
                    ->sum('amount');
            }

            $amounts[] = $amount;
        }

        return [
            'labels' => $days,
            'data' => $amounts,
        ];
    }

    private function cleanupOldTransactions()
    {
        // Essa função pode ser expandida para limpeza automática
        // Por enquanto, os dados são mantidos no banco para histórico
    }
}