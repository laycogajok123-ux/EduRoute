@extends('layouts.app')

@section('content')
<div class="container">
    <h2>📢 Announcements</h2>

    <a href="{{ route('announcements.create') }}" class="btn btn-success mb-3">➕ New Announcement</a>
@foreach ($announcements as $announcement)
    <div class="card mb-3">
        <div class="card-body">
            <h4>{{ $announcement->title }}</h4>
            <p>{{ $announcement->message }}</p>
            <small>📅 {{ $announcement->created_at->format('M d, Y h:i A') }}</small>
        </div>
    </div>
@endforeach

</div>
@endsection
