<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight text-center">
            🎓 Transcript of Records 
            <span class="text-indigo-600">({{ $student->lastName }}, {{ $student->firstName }})</span>
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-6">

                <!-- 🧾 Student Info -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 text-center">
                    <p class="text-gray-700"><strong>📌 Student ID:</strong> {{ $student->studentID }}</p>
                    <p class="text-gray-700"><strong>🎓 Course:</strong> {{ $student->courseTitle }}</p>
                </div>

                @php
                    // Group by year level
                    $groupedByYear = $grades->groupBy('yearLevel');

                    // Map year level number to text
                    $yearMap = [
                        '1' => 'FIRST YEAR',
                        '2' => 'SECOND YEAR',
                        '3' => 'THIRD YEAR',
                        '4' => 'FOURTH YEAR',
                        '5' => 'FIFTH YEAR',
                    ];
                @endphp

                @foreach($groupedByYear as $yearLevel => $yearGrades)
                    <!-- Year Level Header -->
                    <h2 class="text-2xl font-bold text-center text-black mt-10 mb-6">
                         {{ $yearMap[$yearLevel] ?? strtoupper($yearLevel) }}
                    </h2>

                    @php
                        // Group per semester and remove duplicates by subjectCode
                        $firstSem = $yearGrades
                            ->filter(fn($g) => str_contains(strtolower($g->schoolYearTitle), '1st semester'))
                            ->unique('subjectCode');

                        $secondSem = $yearGrades
                            ->filter(fn($g) => str_contains(strtolower($g->schoolYearTitle), '2nd semester'))
                            ->unique('subjectCode');

                        // Compute total units
                        $firstSemUnits = $firstSem->sum('units');
                        $secondSemUnits = $secondSem->sum('units');
                        $yearTotalUnits = $firstSemUnits + $secondSemUnits;
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- First Semester -->
                        <div class="border rounded-lg shadow overflow-hidden">
                            <h3 class="text-md font-bold text-black bg-indigo-600 px-4 py-2 text-center">
                               First Semester
                            </h3>
                            <table class="w-full border text-sm">
                                <thead class="bg-gray-100 text-gray-700">
                                    <tr>
                                        <th class="px-3 py-2 border">Course No.</th>
                                        <th class="px-3 py-2 border">Descriptive Title</th>
                                        <th class="px-3 py-2 border text-center">Units</th>
                                        <th class="px-3 py-2 border text-center">Final</th>
                                        <th class="px-3 py-2 border text-center">Re-exam</th>
                                        <th class="px-3 py-2 border text-center">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($firstSem as $grade)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 border">{{ $grade->subjectCode }}</td>
                                            <td class="px-3 py-2 border">{{ $grade->subjectTitle }}</td>
                                            <td class="px-3 py-2 text-center border">{{ $grade->units }}</td>
                                            <td class="px-3 py-2 text-center border
                                                @if($grade->final_rating && $grade->final_rating > 3.0) text-red-600 font-semibold @endif">
                                                {{ $grade->final_rating ?? '—' }}
                                            </td>
                                            <td class="px-3 py-2 text-center border text-indigo-700 font-medium">
                                                {{ $grade->retake_grade ?? '—' }}
                                            </td>
                                            <td class="px-3 py-2 text-center border font-semibold
                                                @if($grade->final_rating && $grade->final_rating <= 3.0)
                                                    text-green-600
                                                @elseif($grade->final_rating && $grade->final_rating > 3.0)
                                                    text-red-600
                                                @endif">
                                                @if(is_null($grade->final_rating))
                                                    —
                                                @elseif($grade->final_rating <= 3.0)
                                                    PASSED
                                                @else
                                                    FAILED
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-gray-500 py-2">
                                                No subjects for this semester.
                                            </td>
                                        </tr>
                                    @endforelse

                                    @if($firstSem->count())
                                        <tr class="bg-gray-100 font-bold">
                                            <td colspan="2" class="px-3 py-2 text-right border">Total Units:</td>
                                            <td class="px-3 py-2 text-center border">{{ $firstSemUnits }}</td>
                                            <td colspan="3" class="border"></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Second Semester -->
                        <div class="border rounded-lg shadow overflow-hidden">
                            <h3 class="text-md font-bold text-black bg-indigo-600 px-4 py-2 text-center">
                                Second Semester
                            </h3>
                            <table class="w-full border text-sm">
                                <thead class="bg-gray-100 text-gray-700">
                                    <tr>
                                        <th class="px-3 py-2 border">Course No.</th>
                                        <th class="px-3 py-2 border">Descriptive Title</th>
                                        <th class="px-3 py-2 border text-center">Units</th>
                                        <th class="px-3 py-2 border text-center">Final</th>
                                        <th class="px-3 py-2 border text-center">Re-exam</th>
                                        <th class="px-3 py-2 border text-center">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($secondSem as $grade)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 border">{{ $grade->subjectCode }}</td>
                                            <td class="px-3 py-2 border">{{ $grade->subjectTitle }}</td>
                                            <td class="px-3 py-2 text-center border">{{ $grade->units }}</td>
                                            <td class="px-3 py-2 text-center border
                                                @if($grade->final_rating && $grade->final_rating > 3.0) text-red-600 font-semibold @endif">
                                                {{ $grade->final_rating ?? '—' }}
                                            </td>
                                            <td class="px-3 py-2 text-center border text-indigo-700 font-medium">
                                                {{ $grade->retake_grade ?? '—' }}
                                            </td>
                                            <td class="px-3 py-2 text-center border font-semibold
                                                @if($grade->final_rating && $grade->final_rating <= 3.0)
                                                    text-green-600
                                                @elseif($grade->final_rating && $grade->final_rating > 3.0)
                                                    text-red-600
                                                @endif">
                                                @if(is_null($grade->final_rating))
                                                    —
                                                @elseif($grade->final_rating <= 3.0)
                                                    PASSED
                                                @else
                                                    FAILED
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-gray-500 py-2">
                                                No subjects for this semester.
                                            </td>
                                        </tr>
                                    @endforelse

                                    @if($secondSem->count())
                                        <tr class="bg-gray-100 font-bold">
                                            <td colspan="2" class="px-3 py-2 text-right border">Total Units:</td>
                                            <td class="px-3 py-2 text-center border">{{ $secondSemUnits }}</td>
                                            <td colspan="3" class="border"></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</x-app-layout>
