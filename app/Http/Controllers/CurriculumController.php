<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curriculum;
use PhpOffice\PhpWord\IOFactory;

class CurriculumController extends Controller
{
    // Display grouped curriculums
public function index()
{
    $courses = Curriculum::orderBy('year_level')
        ->orderByRaw("FIELD(semester, '1st','2nd')")
        ->get();

    $groupedCourses = [];
    $yearImplementations = [];

    foreach ($courses as $course) {
        $year = $course->year_level;
        $sem = ($course->semester === '1st') ? 1 : 2;

        $groupedCourses[$year][$sem][] = $course;

        // ✅ Save per year_level implementation
        if (!isset($yearImplementations[$year])) {
            $yearImplementations[$year] = $course->year_of_implementation;
        }
    }

    return view('curriculum.index', compact('groupedCourses', 'yearImplementations'));
}



    // Show import DOCX view
    public function importView()
    {
        return view('curriculum.import');
    }

    // Helper: Get text content from a DOCX table cell
    private function getCellText($cell)
    {
        $text = '';
        foreach ($cell->getElements() as $element) {
            if (method_exists($element, 'getText')) {
                $text .= $element->getText() . ' ';
            }
        }
        return trim($text);
    }

    // Helper: Extract number from strings like "1ST YEAR" or "2ND SEMESTER"
    private function extractNumber($text)
    {
        preg_match('/\d+/', $text, $matches);
        return $matches ? (int) $matches[0] : null;
    }

    // Import DOCX
    public function importDocx(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:doc,docx',
        ]);

        $file = $request->file('file');
        if (!$file) {
            return back()->with('error', 'No file uploaded!');
        }

        $phpWord = IOFactory::load($file->getPathName());

        $currentYear = null;
        $currentSemester = null;

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getText')) {
                    $text = strtoupper(trim($element->getText()));

                    if (str_contains($text, 'YEAR')) {
                        $currentYear = $this->extractNumber($text); // Store as integer
                    }

                    if (str_contains($text, 'SEMESTER')) {
                        $currentSemester = $this->extractNumber($text); // Store as integer
                    }
                }

                if (method_exists($element, 'getRows')) {
                    foreach ($element->getRows() as $rowIndex => $row) {
                        if ($rowIndex === 0) continue; // Skip header row

                        $cells = $row->getCells();
                        if (count($cells) >= 6) {
                            Curriculum::create([
                                'course_no'         => $this->getCellText($cells[0]) ?: 'N/A',
                                'descriptive_title' => $this->getCellText($cells[1]) ?: 'Untitled',
                                'units'             => (int) $this->getCellText($cells[2]),
                                'lec'               => (int) $this->getCellText($cells[3]),
                                'lab'               => (int) $this->getCellText($cells[4]),
                                'prerequisite'      => $this->getCellText($cells[5]) ?: null,
                                'year_level'        => $currentYear,
                                'semester'          => $currentSemester,
                            ]);
                        }
                    }
                }
            }
        }

        return back()->with('success', 'Curriculum imported successfully!');
    }
}
