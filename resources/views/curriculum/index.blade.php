@extends('layouts.app')

@section('content')
<style>
    table {
        font-family: Arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
        font-size: 12px; /* Slightly smaller for fitting */
    }

    td, th {
        border: 1px solid black;
        text-align: left;
        padding: 6px;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    th {
        background-color: #f8f9fa;
    }

    .semester-wrapper {
        display: flex;
        gap: 10px;
    }

    .semester-table {
        width: 50%;
    }

    .year-title {
        text-align: center;
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .year-block {
        border: 1px solid black;
        padding: 10px;
        margin-bottom: 15px;
    }

    .year-header {
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    /* Print settings for A4 single page */
    @page {
        size: A4;
        margin: 10mm;
    }

    @media print {
        #printBtn {
            display: none;
        }
        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .container {
            zoom: 80%; /* Shrinks to fit one page */
        }
    }
</style>

<div class="container">

    <!-- Print Button -->
    <div style="text-align: right; margin-bottom: 15px;">
        <button id="printBtn" onclick="window.print()" 
            style="background-color: #007bff; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer;">
            🖨️ Print
        </button>
    </div>

    @php
        $yearLabels = [
            1 => 'FIRST YEAR',
            2 => 'SECOND YEAR',
            3 => 'THIRD YEAR',
            4 => 'FOURTH YEAR'
        ];
    @endphp

    @foreach($groupedCourses as $year => $semesters)
        
        <!-- Year of Implementation OUTSIDE the tables -->
        <div class="year-title">
            Year of Implementation: {{ $yearImplementations[$year] ?? 'N/A' }}
        </div>

        <div class="year-block">
            <h3 class="year-header">{{ $yearLabels[$year] ?? $year . ' Year' }}</h3>

            <div class="semester-wrapper">
                {{-- First Semester --}}
                <table class="semester-table">
                    <thead>
                        <tr>
                            <th colspan="6" style="text-align: center">First Semester</th>
                        </tr>
                        <tr>
                            <th>Course No.</th>
                            <th>Descriptive Title</th>
                            <th>Units</th>
                            <th>Lec</th>
                            <th>Lab</th>
                            <th>Pre-requisite</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semesters[1] ?? [] as $course)
                            <tr>
                                <td>{{ $course->course_no }}</td>
                                <td>{{ $course->descriptive_title }}</td>
                                <td>{{ $course->units }}</td>
                                <td>{{ $course->lec }}</td>
                                <td>{{ $course->lab }}</td>
                                <td>{{ $course->prerequisite }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Second Semester --}}
                <table class="semester-table">
                    <thead>
                        <tr>
                            <th colspan="6" style="text-align: center">Second Semester</th>
                        </tr>
                        <tr>
                            <th>Course No.</th>
                            <th>Descriptive Title</th>
                            <th>Units</th>
                            <th>Lec</th>
                            <th>Lab</th>
                            <th>Pre-requisite</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semesters[2] ?? [] as $course)
                            <tr>
                                <td>{{ $course->course_no }}</td>
                                <td>{{ $course->descriptive_title }}</td>
                                <td>{{ $course->units }}</td>
                                <td>{{ $course->lec }}</td>
                                <td>{{ $course->lab }}</td>
                                <td>{{ $course->prerequisite }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
@endsection
