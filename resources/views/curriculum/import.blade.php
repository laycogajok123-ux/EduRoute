<x-app-layout>
    <x-slot name="header">
        <h2>Import Curriculum DOCX</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto">
        @if(session('success'))
            <div class="bg-green-100 p-2 mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 p-2 mb-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('curriculum.import.docx') }}" method="POST" enctype="multipart/form-data">
            @csrf
           
            <div class="mb-4">
                <label>DOCX File:</label>
                <input type="file" name="file" accept=".doc,.docx" class="border px-2 py-1 rounded" required>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Upload</button>
        </form>
    </div>
</x-app-layout>
