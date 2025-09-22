<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use League\Csv\Reader;
use League\Csv\Statement;
use League\Csv\Exception;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

class StudentController extends Controller
{
    /**
     * 📥 Import Students using Laravel Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,txt'
        ]);

        Excel::import(new StudentsImport, $request->file('file'));

        return back()->with('success', 'Students imported successfully!');
    }

    /**
     * 📑 List + Search Students
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $searchLower = strtolower($search);

            $searchResults = Student::query()
                ->whereRaw('LOWER(studentID) LIKE ?', ["%{$searchLower}%"])
                ->orWhereRaw('LOWER(lastName) LIKE ?', ["%{$searchLower}%"])
                ->orWhereRaw('LOWER(firstName) LIKE ?', ["%{$searchLower}%"])
                ->orWhereRaw('LOWER(courseTitle) LIKE ?', ["%{$searchLower}%"])
                ->orWhereRaw('LOWER(schoolYearTitle) LIKE ?', ["%{$searchLower}%"])
                ->orWhereRaw('CAST(yearLevel AS CHAR) LIKE ?', ["%{$searchLower}%"])
                ->orderBy('yearLevel')
                ->orderBy('schoolYearTitle')
                ->paginate(25);

            return view('students.index', [
                'search'        => $search,
                'searchResults' => $searchResults,
                'studentsByYear'=> null,
            ]);
        }

        $baseQuery = Student::query()
            ->orderByRaw("CASE 
                WHEN yearLevel LIKE '1%' THEN 1
                WHEN yearLevel LIKE '2%' THEN 2
                WHEN yearLevel LIKE '3%' THEN 3
                WHEN yearLevel LIKE '4%' THEN 4
                ELSE 5 END
            ")
            ->orderBy('schoolYearTitle', 'asc');

        $studentsByYear = [
            '1st Year' => (clone $baseQuery)->where('yearLevel', 'like', '1%')->paginate(25, ['*'], 'first_year_page'),
            '2nd Year' => (clone $baseQuery)->where('yearLevel', 'like', '2%')->paginate(25, ['*'], 'second_year_page'),
            '3rd Year' => (clone $baseQuery)->where('yearLevel', 'like', '3%')->paginate(25, ['*'], 'third_year_page'),
            '4th Year' => (clone $baseQuery)->where('yearLevel', 'like', '4%')->paginate(25, ['*'], 'fourth_year_page'),
        ];

        return view('students.index', [
            'search'        => null,
            'searchResults' => null,
            'studentsByYear'=> $studentsByYear,
        ]);
    }

    /**
     * 📄 Show single student
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * 📥 CSV Import Form
     */
    public function importForm()
    {
        return view('students.import');
    }

    /**
     * 📥 Import Students via CSV (League CSV)
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        try {
            $csv = Reader::createFromPath($request->file('file')->getRealPath(), 'r');
            $csv->setHeaderOffset(0);

            $records = Statement::create()->process($csv);

            DB::beginTransaction();
            foreach ($records as $record) {
                Student::updateOrCreate(
                    ['studentID' => $record['studentID']],
                    [
                        'firstName'       => $record['firstName'] ?? null,
                        'lastName'        => $record['lastName'] ?? null,
                        'middleName'      => $record['middleName'] ?? null,
                        'suffix'          => $record['suffix'] ?? null,
                        'gender'          => isset($record['gender']) ? strtoupper($record['gender']) : null,
                        'schoolYearTitle' => $record['schoolYearTitle'] ?? null,
                        'courseID'        => $record['courseID'] ?? null,
                        'courseTitle'     => $record['courseTitle'] ?? null,
                        'yearLevel'       => $record['yearLevel'] ?? null,
                    ]
                );
            }
            DB::commit();

            return redirect()->back()->with('success', '✅ CSV Imported Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', '❌ CSV Import failed: ' . $e->getMessage());
        }
    }

    /**
     * ✏️ Edit Student
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * 💾 Update Student
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'studentID'       => 'required|string|max:255',
            'lastName'        => 'required|string|max:255',
            'firstName'       => 'required|string|max:255',
            'middleName'      => 'nullable|string|max:255',
            'suffix'          => 'nullable|string|max:50',
            'gender'          => 'required|in:MALE,FEMALE',
            'schoolYearTitle' => 'required|string|max:255',
            'courseID'        => 'required|string|max:255',
            'courseTitle'     => 'required|string|max:255',
            'yearLevel'       => 'required|integer',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', '✅ Student updated successfully!');
    }

    /**
     * 🗑️ Delete Student
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', '🗑️ Student deleted successfully!');
    }
}
