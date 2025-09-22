<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Enrollment; // Make sure this is your correct model path

class FacultyFilter extends Component
{
    public $selectedFaculty = '';
    public $selectedSubject = '';
    public $selectedYear = '';

    public $faculties = [];
    public $subjects = [];
    public $years = [];

    public $records = [];

    public function mount()
    {
        // Load distinct filter options
        $this->faculties = Enrollment::select('faculty')->distinct()->pluck('faculty')->toArray();
        $this->subjects = Enrollment::select('subject_code')->distinct()->pluck('subject_code')->toArray();
        $this->years = Enrollment::select('school_year_title')->distinct()->pluck('school_year_title')->toArray();

        $this->loadRecords();
    }

    public function updated($propertyName)
    {
        $this->loadRecords();
    }

    public function loadRecords()
    {
        $query = Enrollment::query();

        if ($this->selectedFaculty) {
            $query->where('faculty', $this->selectedFaculty);
        }
        if ($this->selectedSubject) {
            $query->where('subject_code', $this->selectedSubject);
        }
        if ($this->selectedYear) {
            $query->where('school_year_title', $this->selectedYear);
        }

        $this->records = $query->get();
    }

    public function render()
    {
        return view('livewire.faculty-filter');
    }
}
