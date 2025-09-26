<?php
namespace App\Http\Controllers;

use App\Models\Program;

class ProgramsPageController extends Controller
{
    public function index()
    {
        $programs = Program::all();
        return view('Programs/Programs', compact('programs'));
    }

    public function show($id)
    {
        $program = Program::findOrFail($id);
        return view('Programs/ProgramDetails', compact('program'));
    }
}
