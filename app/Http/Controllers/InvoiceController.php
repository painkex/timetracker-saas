<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\TimeEntry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['project.client', 'user'])
            ->forUser($request->user()->id);

        if ($request->has('status')) {
            $query->byStatus($request->status);
        }

        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $invoices = $query->latest()->paginate(15);

        return Inertia::render('Invoices/Index', [
            'invoices' => $invoices,
            'projects' => Project::forUser($request->user()->id)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'status' => 'required|in:draft,sent,paid,overdue',
            'issued_date' => 'nullable|date',
            'due_date' => 'nullable|date|after:issued_date',
        ]);

        // Calculate total hours from time entries
        $totalHours = TimeEntry::where('project_id', $validated['project_id'])
            ->whereNotNull('end_time')
            ->get()
            ->sum(function ($entry) {
                return $entry->duration;
            });

        $user = $request->user();
        $project = Project::find($validated['project_id']);
        $hourlyRate = $project->hourly_rate ?? $user->hourly_rate ?? 0;
        $amount = $totalHours * $hourlyRate;
        $vatAmount = $amount * ($user->vat_rate / 100);

        $invoice = $request->user()->invoices()->create([
            'project_id' => $validated['project_id'],
            'total_hours' => $totalHours,
            'hourly_rate' => $hourlyRate,
            'amount' => $amount,
            'vat_amount' => $vatAmount,
            'status' => $validated['status'],
            'issued_date' => $validated['issued_date'] ?? now(),
            'due_date' => $validated['due_date'] ?? now()->addDays(30),
        ]);

        return redirect()->back()->with('success', 'Invoice created successfully');
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        $invoice->load(['project.client', 'user']);

        return Inertia::render('Invoices/Show', [
            'invoice' => $invoice,
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $validated = $request->validate([
            'status' => 'required|in:draft,sent,paid,overdue',
            'issued_date' => 'nullable|date',
            'due_date' => 'nullable|date|after:issued_date',
        ]);

        $invoice->update($validated);

        return redirect()->back()->with('success', 'Invoice updated successfully');
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorize('delete', $invoice);

        $invoice->delete();

        return redirect()->back()->with('success', 'Invoice deleted successfully');
    }

    public function generatePDF(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        $invoice->load(['project.client', 'user']);

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
        ]);

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
