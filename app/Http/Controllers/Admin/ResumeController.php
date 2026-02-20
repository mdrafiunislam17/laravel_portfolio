<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Resume;

class ResumeController extends Controller
{
    //

        private function uploadPdf($pdf): string
    {
        $uploadPath = public_path('uploads/pdf');

        // Create folder if it doesn't exist
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Clean original file name
        $originalName = pathinfo($pdf->getClientOriginalName(), PATHINFO_FILENAME);
        $originalName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $originalName);

        $pdfName = $originalName . '_' . time() . '.' . $pdf->getClientOriginalExtension();

        // Move the file
        $pdf->move($uploadPath, $pdfName);

        return $pdfName;
    }

     public function index()
    {
        $resume = Resume::all();
        return view('admin.resumes.index',compact('resume'));
    }

     public function create()
    {

        return view('admin.resumes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pdf' => 'nullable|mimes:pdf|max:10000',
        ]);
        try {
            $resume = new Resume();
            if ($request->hasFile('pdf')) {
                $pdfName = $this->uploadpdf($request->file('pdf'));
                $resume->pdf = $pdfName;
            }
            $resume->save();
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while uploading the resume: ' . $e->getMessage())->withInput();
        }
        return redirect()->route('admin.resumes.index')->with('success', 'Resume uploaded successfully.');
    }

      public  function edit(Resume $resume)
    {
        return view('admin.resumes.edit', compact('resume'));
    }


        public function show(Resume $resume)
    {
        return view('admin.resumes.show', compact('resume'));
    }

     public function update(Request $request , Resume $resume)
    {
        $request->validate([
            'pdf' => 'nullable|mimes:pdf|max:10000',
        ]);
        try {
            if ($request->hasFile('pdf')) {
                // Delete old PDF if exists
                if ($resume->pdf && file_exists(public_path('uploads/pdf/' . $resume->pdf))) {
                    unlink(public_path('uploads/pdf/' . $resume->pdf));
                }
                $pdfName = $this->uploadPdf($request->file('pdf'));
                $resume->pdf = $pdfName;
            }
            $resume->save();
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while updating the resume: ' . $e->getMessage())->withInput();
        }
        return redirect()->route('admin.resumes.index')->with('success', 'Resume updated successfully.');
    }

      public function destroy(Resume $resume){
        try {
            // Delete associated image if exists
            if ($resume->image && file_exists(public_path('uploads/resumes/' . $resume->image))) {
                unlink(public_path('uploads/resumes/' . $resume->image));
            }
            $resume->delete();
            return redirect()->route('admin.resumes.index')->with('success', 'Resume deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.resumes.index')->with('error', 'An error occurred while deleting the resume: ' . $e->getMessage());
        }
    }
}
