<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Course Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Course Title --}}
                <h1 class="text-2xl font-bold mb-6">
                    {{ $curriculum->course_no }} - {{ $curriculum->descriptive_title }}
                </h1>

                {{-- Course Info Table --}}
                <table class="table-auto w-full border border-gray-300 text-left">
                    <tbody>
                        <tr>
                            <th class="px-4 py-2 border bg-gray-100 w-1/3">Units</th>
                            <td class="px-4 py-2 border">{{ $curriculum->units }}</td>
                        </tr>
                        <tr>
                            <th class="px-4 py-2 border bg-gray-100">Lecture Hours</th>
                            <td class="px-4 py-2 border">{{ $curriculum->lec }}</td>
                        </tr>
                        <tr>
                            <th class="px-4 py-2 border bg-gray-100">Lab Hours</th>
                            <td class="px-4 py-2 border">{{ $curriculum->lab }}</td>
                        </tr>
                        <tr>
                            <th class="px-4 py-2 border bg-gray-100">Prerequisite</th>
                            <td class="px-4 py-2 border">
                                {{ $curriculum->prerequisite ?? 'None' }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                {{-- Action Buttons --}}
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('curriculum.index') }}" 
                       class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                        Back
                    </a>
                    <a href="{{ route('curriculum.edit', $curriculum->id) }}" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Edit
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
