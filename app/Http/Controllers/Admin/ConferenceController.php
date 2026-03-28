<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\Request;

class ConferenceController extends Controller
{

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // all confernces list
    public function index()
    {
        $conferences = Conference::orderBy('id')->get();

        return view('admin.conferences.index', compact('conferences'));
    }

    // new conference form
    public function create()
    {
        return view('admin.conferences.create');
    }

    // saves new confrence
    public function store(ConferenceRequest $request)
    {
        Conference::create($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('success', __('messages.conference_created'));
    }

    // view single confrence
    public function show($id)
    {
        $conference = Conference::with('users')->findOrFail($id);

        return view('admin.conferences.show', compact('conference'));
    }

    // edit form
    public function edit($id)
    {
        $conference = Conference::findOrFail($id);

        return view('admin.conferences.edit', compact('conference'));
    }

    // update existing confrence
    public function update(ConferenceRequest $request, $id)
    {
        $conference = Conference::findOrFail($id);
        $conference->update($request->validated());

        return redirect()->route('admin.conferences.index')
            ->with('success', __('messages.conference_updated'));
    }

    // delete confrence (cant delete past ones)
    public function destroy($id)
    {
        $conference = Conference::findOrFail($id);

        // dont allow deleting past conferecnes
        if ($conference->is_past) {
            return redirect()->route('admin.conferences.index')
                ->with('error', __('messages.cannot_delete_past'));
        }

        $conference->delete();

        return redirect()->route('admin.conferences.index')
            ->with('success', __('messages.conference_deleted'));
    }
}
