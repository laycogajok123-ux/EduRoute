<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Grade;

class GradeController extends Controller
{
    /**
     * 📂 Grades main page (List view tabs)
     */
    public function index()
    {
        $grades = Grade::select(
                'studentID',
                'lastName',
                'firstName',
                'middleName',
                'suffix',
                'gender',
                'schoolYearTitle',
                'courseTitle',
                'yearLevel'
            )
            ->groupBy(
                'studentID',
                'lastName',
                'firstName',
                'middleName',
                'suffix',
                'gender',
                'schoolYearTitle',
                'courseTitle',
                'yearLevel'
            )
            ->orderByRaw("CAST(yearLevel AS UNSIGNED) ASC")
            ->orderBy('lastName', 'ASC')
            ->paginate(25);

        return view('grades.index', compact('grades'));
    }

    /**
     * 🎓 Show student transcript by ID
     */
    public function show($studentID)
    {
        $grades = Grade::where('studentID', $studentID)
            ->orderBy('yearLevel')
            ->orderBy('subjectCode')
            ->get();

        if ($grades->isEmpty()) {
            return redirect()->route('grades.index')
                ->withErrors(['not_found' => 'No grades found for this student.']);
        }

        $student = $grades->first();

        return view('grades.show', [
            'grades'  => $grades,
            'student' => $student,
        ]);
    }

    /**
     * 📥 Load and filter DR.OYANDO, JAMES subjects from JSON
     */
    public function oyando()
    {
        // Check if the JSON file exists
        if (!Storage::exists('BAPgrade-1.json')) {
            return redirect()->back()->withErrors(['error' => '❌ File "BAPgrade-1.json" not found in storage/app.']);
        }

        // Load JSON from storage/app
        $json = Storage::get('BAPgrade-1.json');

        // Decode JSON as associative array
        $data = json_decode($json, true);

        // Check for invalid JSON
        if (is_null($data)) {
            return redirect()->back()->withErrors(['error' => '❌ Invalid JSON format in BAPgrade-1.json.']);
        }

        // Filter entries by Faculty = "DR.OYANDO, JAMES"
        $filtered = array_values(array_filter($data, function ($entry) {
            return isset($entry['Faculty']) && $entry['Faculty'] === 'DR.OYANDO, JAMES';
        }));

        // Optional: Save filtered results
        Storage::put('Dr_Oyando_Subjects.json', json_encode($filtered, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Show in Blade view
        return view('grades.oyando', ['subjects' => $filtered]);
    }
}
