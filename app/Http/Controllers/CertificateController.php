<?php

// app/Http/Controllers/CertificateController.php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::latest()->get();
        return view('Admin.Certificate.index', compact('certificates'));
    }

    public function create()
    {
        return view('Admin.Certificate.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image_url')) {
            $image    = $request->file('image_url');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/certificates'), $filename);
            $data['image_url'] = 'images/certificates/' . $filename;
        }

        Certificate::create($data);
        return redirect()->route('certificates.index')->with('success', 'Certificate added successfully.');
    }

    public function edit(Certificate $certificate)
    {
        return view('Admin.Certificate.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image_url')) {
            $image    = $request->file('image_url');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/certificates'), $filename);
            $data['image_url'] = 'images/certificates/' . $filename;
        }

        $certificate->update($data);
        return redirect()->route('certificates.index')->with('success', 'Certificate updated successfully.');
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return redirect()->route('certificates.index')->with('success', 'Certificate deleted successfully.');
    }
}
