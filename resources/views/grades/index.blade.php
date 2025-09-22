<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📑 Grades Management
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- ✅ Import Grades --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-4">📥 Import Grades</h3>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('grades.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Select JSON File</label>
                    <input type="file" name="grades_file" accept=".json" class="border p-2 w-full">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    Import Grades
                </button>
            </form>
        </div>

        {{-- ✅ Grades List --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold text-lg mb-4">📋 Grades List</h3>

            {{-- Simple Search (non-Livewire) --}}
            <form method="GET" action="{{ route('grades.index') }}" class="mb-4">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search by ID, Name, Course..." 
                       class="w-full px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-200 text-sm">
            </form>

            <table class="min-w-full border border-gray-300 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">Student ID</th>
                        <th class="px-4 py-2 border">Name</th>
                        <th class="px-4 py-2 border">Course</th>
                        <th class="px-4 py-2 border">Year Level</th>
                        <th class="px-4 py-2 border">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grades as $student)
                        <tr>
                            <td class="px-4 py-2 border">{{ $student->studentID }}</td>
                            <td class="px-4 py-2 border">{{ $student->lastName }}, {{ $student->firstName }} {{ $student->middleName }}</td>
                            <td class="px-4 py-2 border">{{ $student->courseTitle }}</td>
                            <td class="px-4 py-2 border">{{ $student->yearLevel }}</td>
                            <td class="px-4 py-2 border text-center">
                                <a href="{{ route('grades.show', $student->studentID) }}" 
                                   class="bg-gradient-to-r from-indigo-500 to-purple-600 
                                          hover:from-indigo-600 hover:to-purple-700 
                                          text-white px-4 py-1.5 rounded-lg shadow-md 
                                          transition duration-200 ease-in-out transform hover:scale-105">
                                    🎓 View Transcript
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $grades->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
