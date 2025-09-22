@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Subjects Handled by Dr. Oyando</h1>

        @if(count($subjects))
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Subject Code</th>
                        <th>Subject Title</th>
                        <th>Faculty</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                        <tr>
                            <td>{{ $subject['SubjectCode'] ?? 'N/A' }}</td>
                            <td>{{ $subject['SubjectTitle'] ?? 'N/A' }}</td>
                            <td>{{ $subject['Faculty'] ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No subjects found for Dr. Oyando.</p>
        @endif
    </div>
@endsection
