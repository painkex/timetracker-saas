<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function dashboard(Request $request)
    {
        $userId = $request->user()->id;

        // Total hours worked
        $totalHours = TimeEntry::forUser($userId)
            ->completed()
            ->get()
            ->sum(function ($entry) {
                return $entry->duration;
            });

        // Total revenue (from billed invoices: sent, paid, overdue)
        $totalRevenue = Invoice::forUser($userId)
            ->billed()
            ->select(DB::raw('SUM(amount + vat_amount) as total'))
            ->first()
            ->total ?? 0;

        // Active projects count
        $activeProjects = Project::forUser($userId)
            ->active()
            ->count();

        // Pending invoices count
        $pendingInvoices = Invoice::forUser($userId)
            ->unpaid()
            ->count();

        // Recent time entries
        $recentTimeEntries = TimeEntry::forUser($userId)
            ->with('project')
            ->latest('start_time')
            ->limit(10)
            ->get();

        return response()->json([
            'totalHours' => round($totalHours, 2),
            'totalRevenue' => round($totalRevenue, 2),
            'activeProjects' => $activeProjects,
            'pendingInvoices' => $pendingInvoices,
            'recentTimeEntries' => $recentTimeEntries,
        ]);
    }

    public function projectStats(Request $request)
    {
        $userId = $request->user()->id;

        $projects = Project::forUser($userId)
            ->with(['timeEntries', 'invoices'])
            ->get()
            ->map(function ($project) {
                $hours = $project->timeEntries()
                    ->whereNotNull('end_time')
                    ->get()
                    ->sum(function ($entry) {
                        return $entry->duration;
                    });

                $revenue = $project->invoices()
                    ->billed()
                    ->select(DB::raw('SUM(amount + vat_amount) as total'))
                    ->first()
                    ->total ?? 0;

                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'hours' => round($hours, 2),
                    'revenue' => round($revenue, 2),
                ];
            });

        return response()->json([
            'projects' => $projects,
        ]);
    }

    public function timelineStats(Request $request)
    {
        $userId = $request->user()->id;
        $dateFrom = $request->input('date_from', Carbon::now()->subDays(30));
        $dateTo = $request->input('date_to', Carbon::now());

        // Group time entries by date
        $timeEntries = TimeEntry::forUser($userId)
            ->completed()
            ->whereBetween('start_time', [$dateFrom, $dateTo])
            ->get()
            ->groupBy(function ($entry) {
                return Carbon::parse($entry->start_time)->format('Y-m-d');
            })
            ->map(function ($entries) {
                return [
                    'hours' => round($entries->sum(function ($entry) {
                        return $entry->duration;
                    }), 2),
                ];
            });

        // Group invoices by month
        $invoices = Invoice::forUser($userId)
            ->whereBetween('issued_date', [$dateFrom, $dateTo])
            ->billed()
            ->get()
            ->groupBy(function ($invoice) {
                return Carbon::parse($invoice->issued_date)->format('Y-m');
            })
            ->map(function ($invoices) {
                return [
                    'revenue' => round($invoices->sum(function ($invoice) {
                        return $invoice->amount + $invoice->vat_amount;
                    }), 2),
                ];
            });

        return response()->json([
            'timeEntries' => $timeEntries,
            'invoices' => $invoices,
        ]);
    }
}
