<?php

namespace App\Http\Controllers;

use App\Models\TimeEntry;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class TimeEntryController extends Controller
{
    public function index(Request $request)
    {
        $query = TimeEntry::with(['project', 'user'])
            ->forUser($request->user()->id);

        if ($request->has('project_id')) {
            $query->forProject($request->project_id);
        }

        if ($request->has('date_from')) {
            $query->where('start_time', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('start_time', '<=', $request->date_to);
        }

        $timeEntries = $query->latest('start_time')->paginate(20);

        // Check for running timer
        $runningTimer = TimeEntry::forUser($request->user()->id)
            ->running()
            ->with('project')
            ->first();

        return Inertia::render('TimeTracking/Index', [
            'timeEntries' => $timeEntries,
            'runningTimer' => $runningTimer,
            'projects' => Project::forUser($request->user()->id)->active()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'notes' => 'nullable|string',
        ]);

        $timeEntry = $request->user()->timeEntries()->create($validated);

        return redirect()->back()->with('success', 'Time entry created successfully');
    }

    public function startTimer(Request $request)
    {
        // Check if there's already a running timer
        $runningTimer = TimeEntry::forUser($request->user()->id)
            ->running()
            ->first();

        if ($runningTimer) {
            return redirect()->back()->with('error', 'You already have a running timer');
        }

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'notes' => 'nullable|string',
        ]);

        $timeEntry = $request->user()->timeEntries()->create([
            'project_id' => $validated['project_id'],
            'start_time' => Carbon::now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Timer started successfully');
    }

    public function stopTimer(Request $request, TimeEntry $timeEntry)
    {
        $this->authorize('update', $timeEntry);

        if ($timeEntry->end_time) {
            return redirect()->back()->with('error', 'This timer is already stopped');
        }

        $timeEntry->update([
            'end_time' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Timer stopped successfully');
    }

    public function update(Request $request, TimeEntry $timeEntry)
    {
        $this->authorize('update', $timeEntry);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'notes' => 'nullable|string',
        ]);

        $timeEntry->update($validated);

        return redirect()->back()->with('success', 'Time entry updated successfully');
    }

    public function destroy(TimeEntry $timeEntry)
    {
        $this->authorize('delete', $timeEntry);

        $timeEntry->delete();

        return redirect()->back()->with('success', 'Time entry deleted successfully');
    }
}
