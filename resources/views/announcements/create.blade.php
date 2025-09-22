@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Announcement</h2>

    <form method="POST" action="{{ route('announcements.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" rows="5" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Send Announcement</button>
    </form>
</div>
@endsection
