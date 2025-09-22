<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Student;

class StudentSearch extends Component
{
    use WithPagination;

    public $search = '';   // 🔎 search box
    public $tab = '1st Year'; // default tab

    protected $updatesQueryString = ['search', 'tab']; // para pwede mag back/forward sa browser

    public function updatingSearch()
    {
        $this->resetPage(); // reset pagination kapag nagbago search
    }

    public function setTab($year)
    {
        $this->tab = $year;
        $this->resetPage();
    }

    public function render()
    {
        // 🔎 Search logic
        $query = Student::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('lastName', 'like', '%' . $this->search . '%')
                  ->orWhere('firstName', 'like', '%' . $this->search . '%')
                  ->orWhere('studentID', 'like', '%' . $this->search . '%');
            });

            return view('livewire.student-search', [
                'students' => $query->paginate(25),
                'searchMode' => true,
            ]);
        }

        
        $studentsByYear = [
            '1st Year'  => Student::where('yearLevel', '1st Year')->paginate(25, ['*'], 'page1'),
            '2nd Year'  => Student::where('yearLevel', '2nd Year')->paginate(25, ['*'], 'page2'),
            '3rd Year'  => Student::where('yearLevel', '3rd Year')->paginate(25, ['*'], 'page3'),
            '4th Year'  => Student::where('yearLevel', '4th Year')->paginate(25, ['*'], 'page4'),
        ];

        return view('livewire.student-search', [
            'studentsByYear' => $studentsByYear,
            'searchMode' => false,
        ]);
    }
}
