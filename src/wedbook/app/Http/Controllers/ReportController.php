<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'super_admin') {
            abort(403);
        }

        $events = Event::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('reports.index', compact('events'));
    }
}
