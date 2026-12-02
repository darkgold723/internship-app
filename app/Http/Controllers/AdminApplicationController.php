<?php

namespace App\Http\Controllers;

use App\Models\InternshipApplication;
use Illuminate\Http\Request;

class AdminApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = InternshipApplication::with('user')->where('status', 'pending');

        if ($request->has('sort_state') && $request->sort_state != '') {
            $query->where('state', $request->sort_state);
        }

        $applications = $query->latest()->get();
        return view('admin.applications', compact('applications'));
    }

    public function approve(InternshipApplication $application)
    {
        $application->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Application approved successfully!');
    }

    public function reject(Request $request, InternshipApplication $application)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:500'
        ]);

        $application->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason
        ]);
        
        return redirect()->back()->with('success', 'Application rejected.');
    }

    public function history()
    {
        $applications = InternshipApplication::with('user')
            ->whereIn('status', ['approved', 'rejected'])
            ->latest()
            ->get();
            
        return view('admin.history', compact('applications'));
    }
}