<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index()
    {
        $section1 = DB::select(
            'SELECT period, name, teacher, room FROM courses
             WHERE day = 1
             ORDER BY period, name, teacher, room'
        );

        $section2 = DB::select(
            "SELECT name, credits FROM courses
             WHERE required = 'true'
             ORDER BY code"
        );

        return view('timetable', [
            'section1' => $section1,
            'section2' => $section2,
        ]);
    }
}
