<x-app-layout>
    <x-slot name="header">
        <h2>Add New Student</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Student ID</label>
                <input type="text" name="studentID" class="border p-2 w-full" required>
            </div>
            <div class="mb-4">
                <label>First Name</label>
                <input type="text" name="firstName" class="border p-2 w-full" required>
            </div>
            <div class="mb-4">
                <label>Last Name</label>
                <input type="text" name="lastName" class="border p-2 w-full" required>
            </div>
            <div class="mb-4">
                <label>Middle Name</label>
                <input type="text" name="middleName" class="border p-2 w-full">
            </div>
            <div class="mb-4">
                <label>Suffix</label>
                <input type="text" name="suffix" class="border p-2 w-full">
            </div>
            <div class="mb-4">
                <label>Gender</label>
                <input type="text" name="gender" class="border p-2 w-full">
            </div>
            <div class="mb-4">
                <label>School Year</label>
                <input type="text" name="schoolYearTitle" class="border p-2 w-full">
            </div>
            <div class="mb-4">
                <label>Course ID</label>
                <input type="text" name="courseID" class="border p-2 w-full">
            </div>
            <div class="mb-4">
                <label>Course Title</label>
                <input type="text" name="courseTitle" class="border p-2 w-full">
            </div>
            <div class="mb-4">
                <label>Year Level</label>
                <input type="text" name="yearLevel" class="border p-2 w-full">
            </div>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Add Student</button>
        </form>
    </div>
</x-app-layout>
