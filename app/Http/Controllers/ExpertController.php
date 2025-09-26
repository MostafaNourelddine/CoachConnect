<?php
namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Http\Request;

class ExpertController extends Controller
{

    public function index()
    {
        $experts = Expert::paginate(10);
        return view('Admin.Expert.index', compact('experts'));
    }
    public function create()
    {
        return view('Admin.Expert.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'sex'              => 'required|string|max:10',
            'age'              => 'required|integer',
            'phone_number'     => 'nullable|string|max:20',
            'facebook_link'    => 'nullable|url',
            'instagram_link'   => 'nullable|url',
            'whatsapp_link'    => 'nullable|url',
            'tiktok_link'      => 'nullable|url',
            'expert_image_url' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('expert_image_url')) {
            $file     = $request->file('expert_image_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['expert_image_url'] = 'images/' . $filename;
        }

        Expert::create($validated);

        return redirect()->route('experts.index')->with('success', 'Expert added successfully.');
    }
    public function edit($id)
    {
        $expert = Expert::findOrFail($id);
        return view('Admin.Expert.edit', compact('expert'));
    }
    public function update(Request $request, $id)
    {
        $expert = Expert::findOrFail($id);

        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'sex'              => 'required|in:male,female,other',
            'age'              => 'required|integer|min:10|max:100',
            'expert_image_url' => 'nullable|url',
            'phone_number'     => 'nullable|string|max:20',
            'facebook_link'    => 'nullable|url',
            'instagram_link'   => 'nullable|url',
            'whatsapp_link'    => 'nullable|url',
            'tiktok_link'      => 'nullable|url',
        ]);

        $expert->update($validated);
        return redirect()->route('experts.index')->with('success', 'Expert updated successfully.');
    }
    public function destroy($id)
    {
        $expert = Expert::findOrFail($id);
        $expert->delete();
        return redirect()->route('experts.index')->with('success', 'Expert deleted successfully.');
    }
    public function show($id)
    {
        $expert = Expert::findOrFail($id);
        return view('Admin.Expert.show', compact('expert'));
    }

}
