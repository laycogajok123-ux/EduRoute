<div>
    {{-- 🔎 Search Box --}}
    <div class="flex items-center gap-2 mb-4">
        <input type="text" wire:model.live="search"
               placeholder="Search by ID, First, Last name..."
               class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-200 text-sm" />

        <button wire:click="$set('search','')" 
                class="px-3 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm">
            Reset
        </button>
    </div>

    {{-- 📋 Search Results --}}
    @if($searchMode)
        <h3 class="font-semibold mb-2">🔍 Search Results for "{{ $search }}"</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-xs">
                <thead class="bg-gray-50">
                    <tr class="text-gray-700">
                        <th class="px-2 py-1 border">ID</th>
                        <th class="px-2 py-1 border">Last</th>
                        <th class="px-2 py-1 border">First</th>
                        <th class="px-2 py-1 border">Middle</th>
                        <th class="px-2 py-1 border">Suffix</th>
                        <th class="px-2 py-1 border">Gender</th>
                        <th class="px-2 py-1 border">SY</th>
                        <th class="px-2 py-1 border">Course</th>
                        <th class="px-2 py-1 border">Year</th>
                        <th class="px-2 py-1 border">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50 text-gray-700">
                            {{-- lahat clickable --}}
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->studentID }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->lastName }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->firstName }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->middleName }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->suffix }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->gender }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->schoolYearTitle }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->courseTitle }}
                                </a>
                            </td>
                            <td class="px-2 py-1 border">
                                <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                    {{ $student->yearLevel }}
                                </a>
                            </td>

                            {{-- actions di clickable --}}
                            <td class="px-2 py-1 border flex space-x-1">
                                <a href="{{ route('students.edit', $student->id) }}" 
                                   class="px-2 py-0.5 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs shadow">
                                   ✏️ Edit
                                </a>
                                <form action="{{ route('students.destroy', $student->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Delete this student?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-2 py-0.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs shadow">
                                        🗑 Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-2 py-2 border text-center text-gray-400">
                                No results found for "{{ $search }}".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $students->links() }}
        </div>
    @else
        {{-- 📑 Year Tabs --}}
        <div class="flex border-b mb-4">
            @foreach ($studentsByYear as $yearLabel => $students)
                <button wire:click="setTab('{{ $yearLabel }}')"
                        class="px-4 py-2 focus:outline-none transition 
                            {{ $tab === $yearLabel ? 'border-b-4 border-blue-600 text-blue-600 font-semibold' : 'text-gray-600 hover:text-blue-600' }}">
                    {{ $yearLabel }}
                </button>
            @endforeach
        </div>

        {{-- 📋 Year-based Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-xs">
                <thead class="bg-gray-50">
                    <tr class="text-gray-700">
                        <th class="px-2 py-1 border">ID</th>
                        <th class="px-2 py-1 border">Last</th>
                        <th class="px-2 py-1 border">First</th>
                        <th class="px-2 py-1 border">Middle</th>
                        <th class="px-2 py-1 border">Suffix</th>
                        <th class="px-2 py-1 border">Gender</th>
                        <th class="px-2 py-1 border">SY</th>
                        <th class="px-2 py-1 border">Course</th>
                        <th class="px-2 py-1 border">Year</th>
                        <th class="px-2 py-1 border">Actions</th>
                    </tr>
                </thead>
                <tbody>
                  @forelse($studentsByYear[$tab] as $student)
                    <tr class="hover:bg-gray-50 text-gray-700">
                        {{-- lahat clickable --}}
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->studentID }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->lastName }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->firstName }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->middleName }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->suffix }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->gender }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->schoolYearTitle }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->courseTitle }}
                            </a>
                        </td>
                        <td class="px-2 py-1 border">
                            <a href="{{ route('grades.show', $student->studentID) }}" class="text-blue-600 hover:underline">
                                {{ $student->yearLevel }}
                            </a>
                        </td>

                        {{-- actions --}}
                        <td class="px-2 py-1 border flex space-x-1">
                            <a href="{{ route('students.edit', $student->id) }}" 
                               class="px-2 py-0.5 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs shadow">
                               ✏️ Edit
                            </a>
                            <form action="{{ route('students.destroy', $student->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Delete this student?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-2 py-0.5 bg-red-600 text-white rounded hover:bg-red-700 text-xs shadow">
                                    🗑 Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                  @empty
                    <tr>
                        <td colspan="10" class="px-2 py-2 border text-center text-gray-400">
                            No students found for {{ $tab }}.
                        </td>
                    </tr>
                  @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $studentsByYear[$tab]->links() }}
        </div>
    @endif
</div>
