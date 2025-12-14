<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admission;
use Barryvdh\DomPDF\Facade\Pdf as PDF; 

class AdmissionController extends Controller
{
    public function index()
    {
        $admissions = Admission::all();
        return view('admissions.index', compact('admissions'));
    }

    public function show($id)
    {
        $admission = Admission::findOrFail($id);
        return view('admissions.show', compact('admission'));
    }

    public function downloadPDF($id)
    {
        $admission = Admission::findOrFail($id);
        
        $pdf = PDF::loadView('admissions.pdf', compact('admission'));
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Download PDF with filename
        return $pdf->download('admission-acknowledgement-' . $admission->gst_roll . '.pdf');
    }

    public function viewPDF($id)
    {
        $admission = Admission::findOrFail($id);
        
        $pdf = PDF::loadView('admissions.pdf', compact('admission'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('admission-acknowledgement-' . $admission->gst_roll . '.pdf');
    }

    public function create()
    {
        return view('admissions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit' => 'required|string|max:50',
            'gst_roll' => 'required|string|max:20',
            'candidate_name' => 'required|string|max:100',
            'father_name' => 'required|string|max:100',
            'mother_name' => 'required|string|max:100',
            'quota' => 'required|string|max:50',
            'pending_bills' => 'nullable|array',
            'paid_bills' => 'nullable|array',
            'subject_choices' => 'nullable|array',
            'payment_instructions' => 'nullable|string',
        ]);

        // Convert arrays to JSON
        $validated['pending_bills'] = isset($validated['pending_bills']) ? 
            json_encode($validated['pending_bills']) : null;
        $validated['paid_bills'] = isset($validated['paid_bills']) ? 
            json_encode($validated['paid_bills']) : null;
        $validated['subject_choices'] = isset($validated['subject_choices']) ? 
            json_encode($validated['subject_choices']) : null;

        Admission::create($validated);

        return redirect()->route('admissions.index')
            ->with('success', 'Admission record created successfully!');
    }
}