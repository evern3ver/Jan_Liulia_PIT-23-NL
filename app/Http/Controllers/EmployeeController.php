<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // employes can see all conferences
    public function index()
    {
        $conferences = Conference::orderBy('date')
            ->orderBy('time')
            ->orderBy('title')
            ->get();

        return view('employee.conferences.index', compact('conferences'));
    }


    public function show($id)
    {
        $conference = Conference::with('users')->findOrFail($id);

        return view('employee.conferences.show', compact('conference'));
    }
}
