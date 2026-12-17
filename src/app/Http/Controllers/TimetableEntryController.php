<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::orderBy('day_of_week')
            ->orderBy('period')
            ->get();

        return view('entries.index', compact('entries'));
    }
}
