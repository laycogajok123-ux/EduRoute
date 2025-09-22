<div class="max-w-6xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold mb-6 text-gray-800 flex items-center gap-2">
        📘 Faculty Subjects
    </h1>

    @if(count($faculties) > 0)

        {{-- Search Inputs --}}
        <div class="mb-6 flex flex-col sm:flex-row gap-4">
            <input type="text" wire:model.debounce.300ms="searchFaculty"
                   placeholder="Search faculty..."
                   class="flex-1 border rounded px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none">

        </div>

        {{-- Faculties List --}}
        <div class="space-y-5">
            @forelse($filteredFaculties as $facultyName => $subjects)
                <div class="border rounded-xl shadow-md overflow-hidden bg-white">

                    {{-- Faculty Header --}}
                    <button wire:click="toggleFaculty('{{ $facultyName }}')"
                            class="flex justify-between items-center w-full px-6 py-4 bg-blue-600 text-black font-semibold text-lg hover:bg-blue-700 transition">
                        <span>👨‍🏫 {{ $facultyName }}</span>
                        <svg class="w-5 h-5 transform transition-transform duration-300
                            @if($expandedFaculty === $facultyName) rotate-180 @endif"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Subjects Accordion --}}
                    @if($expandedFaculty === $facultyName)
                        <div class="p-6 bg-gray-50 transition-all duration-300">

                            <h2 class="text-lg font-semibold text-gray-700 mb-3">📖 Handled Subjects</h2>

                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                                    <thead class="bg-gray-100 text-gray-700 text-sm">
                                        <tr>
                                            <th class="px-4 py-2 text-left cursor-pointer" wire:click="sortBy('subjectCode')">
                                                Code @if($sortColumn === 'subjectCode') {{ $sortDirection === 'asc' ? '↑' : '↓' }} @endif
                                            </th>
                                            <th class="px-4 py-2 text-left cursor-pointer" wire:click="sortBy('subjectTitle')">
                                                Title @if($sortColumn === 'subjectTitle') {{ $sortDirection === 'asc' ? '↑' : '↓' }} @endif
                                            </th>
                                            <th class="px-4 py-2 text-center cursor-pointer" wire:click="sortBy('units')">
                                                Units @if($sortColumn === 'units') {{ $sortDirection === 'asc' ? '↑' : '↓' }} @endif
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($subjects as $subject)
                                            <tr class="hover:bg-blue-50 cursor-pointer"
                                                wire:click="toggleSubject('{{ $facultyName }}', '{{ $subject['subjectCode'] }}')">
                                                <td class="px-4 py-2 font-medium">{{ $subject['subjectCode'] }}</td>
                                                <td class="px-4 py-2">{{ $subject['subjectTitle'] }}</td>
                                                <td class="px-4 py-2 text-center">{{ $subject['units'] }}</td>
                                            </tr>

                                            {{-- Students List --}}
                                            @if($expandedSubject === $subject['subjectCode'])
                                                <tr>
                                                    <td colspan="3" class="p-6 bg-white">
                                                        <h3 class="font-semibold text-gray-700 mb-4">👨‍🎓 Enrolled Students</h3>
                                                        <div class="overflow-x-auto">
                                                            <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                                                                <thead class="bg-gray-100 text-gray-700 text-sm">
                                                                    <tr>
                                                                        <th class="px-4 py-2 text-left">Student ID</th>
                                                                        <th class="px-4 py-2 text-left">Name</th>
                                                                        <th class="px-4 py-2 text-center">Final Grade</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="divide-y divide-gray-200">
                                                                    @forelse($students as $index => $student)
                                                                        <tr class="hover:bg-gray-50">
                                                                            <td class="px-4 py-2">{{ $student['studentID'] }}</td>
                                                                            <td class="px-4 py-2">{{ $student['name'] }}</td>
                                                                            <td class="px-4 py-2 text-center">
                                                                                <input type="text"
                                                                                       class="w-20 border rounded px-2 py-1 text-center focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                                                                       wire:model.lazy="students.{{ $index }}.grade">
                                                                            </td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="3" class="text-center text-gray-500 py-3">
                                                                                No students enrolled.
                                                                            </td>
                                                                        </tr>
                                                                    @endforelse
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif

                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center py-10 text-gray-400">
                    <p class="text-lg">No faculties or subjects match your search.</p>
                </div>
            @endforelse
        </div>

    @else
        <div class="text-center py-10 text-gray-400">
            <p class="text-lg">No subjects found.</p>
        </div>
    @endif

</div>
