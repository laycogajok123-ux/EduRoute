<?php

namespace App\Livewire;

use Livewire\Component;

class FacultySubjects extends Component
{
    public $subjects = [];
    public $faculties = [];
    public $expandedFaculty = null;
    public $expandedSubject = null;
    public $students = [];

    public $searchFaculty = '';
    public $searchSubject = '';

    public $sortColumn = 'subjectCode';
    public $sortDirection = 'asc';

    public function mount()
    {
        $path = storage_path('app/BAPgrade-1.json');

        if (file_exists($path)) {
            $json = file_get_contents($path);
            $data = json_decode($json, true);

            if (isset($data['studentID'])) {
                $data = [$data];
            }

            $this->subjects = $data;

            $this->faculties = collect($data)
                ->groupBy('Faculty')
                ->map(function ($items) {
                    return $items->unique(function ($subj) {
                        return $subj['subjectCode'] . '-' . $subj['subjectTitle'];
                    })->values();
                })
                ->sortKeys()
                ->toArray();
        }
    }

    public function sortBy($column)
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function getFilteredFacultiesProperty()
    {
        $faculties = collect($this->faculties);

        // Filter by faculty
        if ($this->searchFaculty) {
            $faculties = $faculties->filter(function ($subjects, $facultyName) {
                return stripos($facultyName, $this->searchFaculty) !== false;
            });
        }

        // Filter by subject
        if ($this->searchSubject) {
            $faculties = $faculties->map(function ($subjects) {
                return collect($subjects)->filter(function ($subject) {
                    return stripos($subject['subjectTitle'], $this->searchSubject) !== false
                        || stripos($subject['subjectCode'], $this->searchSubject) !== false;
                })->values();
            })->filter(function ($subjects) {
                return count($subjects) > 0;
            });
        }

        // Sort subjects
        $faculties = $faculties->map(function ($subjects) {
            $subjectsCollection = collect($subjects);
            if ($this->sortDirection === 'asc') {
                return $subjectsCollection->sortBy($this->sortColumn)->values();
            } else {
                return $subjectsCollection->sortByDesc($this->sortColumn)->values();
            }
        });

        return $faculties->toArray();
    }

    public function toggleFaculty($facultyName)
    {
        if ($this->expandedFaculty === $facultyName) {
            $this->expandedFaculty = null;
            $this->expandedSubject = null;
            $this->students = [];
        } else {
            $this->expandedFaculty = $facultyName;
            $this->expandedSubject = null;
            $this->students = [];
        }
    }

    public function toggleSubject($facultyName, $subjectCode)
    {
        if ($this->expandedSubject === $subjectCode) {
            $this->expandedSubject = null;
            $this->students = [];
        } else {
            $this->expandedSubject = $subjectCode;

            $this->students = collect($this->subjects)
                ->where('Faculty', $facultyName)
                ->where('subjectCode', $subjectCode)
                ->map(function ($row) {
                    return [
                        'studentID' => $row['studentID'],
                        'name'      => $row['lastName'] . ', ' . $row['firstName'],
                        'grade'     => $row['Final Rating'] ?? null,
                    ];
                })
                ->unique('studentID')
                ->values()
                ->toArray();
        }
    }

    public function render()
    {
        $filteredFaculties = $this->filteredFaculties;
        return view('livewire.faculty-subjects', compact('filteredFaculties'))
            ->layout('layouts.app');
    }
}
