<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{

    public function index()
    {
        $conferences = Conference::where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('time')
            ->orderBy('title')
            ->get();

        return view('client.conferences.index', compact('conferences'));
    }

    // single confrence view
    public function show($id)
    {
        $conference = Conference::findOrFail($id);

        return view('client.conferences.show', compact('conference'));
    }


    public function register(Request $request, $id)
    {
        $conference = Conference::findOrFail($id);
        $user = Auth::user();

        //if already registerd
        if ($user->conferences()->where('conference_id', $id)->exists()) {
            return redirect()->route('client.conferences.show', $id)
                ->with('error', __('messages.already_registered'));
        }

        //if confrence is full
        if ($conference->registered >= $conference->max_participants) {
            return redirect()->route('client.conferences.show', $id)
                ->with('error', __('messages.conference_full'));
        }

        // register user to confrence
        $user->conferences()->attach($id);

        return redirect()->route('client.conferences.show', $id)
            ->with('success', __('messages.registration_success'));
    }
}
