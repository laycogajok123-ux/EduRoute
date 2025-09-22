<aside class="sidebar">
<nav>
    {{-- Logo on top --}}
    <div style="text-align: center; margin-bottom: 1.5rem;">
    <img src="{{ asset('images/bap2.jpg') }}" alt="School Logo" 
         style="max-width: 120px; height: auto; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); user-select: none;">
</div>


    @php
        $role = trim(strtolower(auth()->user()->role));
    @endphp

    @if ($role === 'instructor')
        <a href="{{ route('grades.index') }}" class="nav-link">🎓 Grades</a>
        <a href="{{ route('enrolled.index') }}" class="nav-link">📝 Enrolled Students</a>

    @elseif ($role === 'programhead')
    <a href="{{ route('curriculum.index') }}" class="nav-link">📘 Curriculum</a>
    <a href="{{ route('students.index') }}" class="nav-link">👩‍🎓 Students</a>
    <a href="{{ route('grades.index') }}" class="nav-link">🎓 Grades</a>
    <a href="{{ route('instructors.index') }}" class="nav-link">👨‍🏫 Instructors</a>
    <a href="{{ route('faculty-subjects') }}" class="nav-link">📚 Faculty Subjects</a>
    <a href="{{ route('announcements.index') }}" class="nav-link">📢 Announcements</a>

    @elseif ($role === 'dean')
        <a href="{{ route('curriculum.index') }}" class="nav-link">📘 Curriculum</a>
        <a href="{{ route('students.index') }}" class="nav-link">👩‍🎓 Students</a>

    @else
        <a href="{{ route('curriculum.index') }}" class="nav-link">📘 Curriculum</a>
        <a href="{{ route('students.index') }}" class="nav-link">👩‍🎓 Students</a>
        <a href="{{ route('grades.index') }}" class="nav-link">🎓 Grades</a>
        <a href="{{ route('enrolled.index') }}" class="nav-link">📝 Enrolled Students</a>
        <a href="{{ route('instructors.index') }}" class="nav-link">👨‍🏫 Instructors</a>
        <a href="{{ route('accounts.index') }}" class="nav-link">⚙️ Accounts</a>
    @endif

    <!-- Logout Button -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-button">🚪 Logout</button>
    </form>
</nav>

</aside>

<div class="main-content">
    <!-- Logo Section -->
    <div class="logo-section">
        <img src="{{ asset('images/bap.jpg') }}" alt="School Logo" class="logo">
        <h1 class="school-name">Bachelor of Arts in Psychology</h1>
    </div>

    <!-- Vision and Mission Section -->
    <section class="vision-mission">
        <h2>Our Vision</h2>
        <p>
            UIP 2030: A Smart, globally competitive, and responsive state university.
        </p>

        <h2>Our Mission</h2>
        <p>
            UIP is committed to producing globally competent and virtuous human resources,
            generating advanced knowledge, and developing innovative technologies for the sustainable
            development of society.
        </p>
    </section>

        <!-- 🔽 Faculty Filter Component -->
<livewire:faculty-filter />

<!-- Latest Announcements -->
@php
    $latestAnnouncements = \App\Models\Announcement::latest()->take(3)->get();
@endphp

<div class="sidebar-announcements" style="margin-top: 2rem;">
    <h3 style="color: #010205ff; font-size: 1.1rem;">📢 Announcements</h3>
    @foreach($latestAnnouncements as $ann)
        <p style="font-size: 0.9rem; color: #010205ff; margin-bottom: 0.5rem;">
            <strong>{{ $ann->title }}:</strong> {{ \Illuminate\Support\Str::limit($ann->message, 50) }}
        </p>
    @endforeach
</div>



<style>
/* Sidebar container */
.sidebar {
    width: 16rem;
    background-color: #800000;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 8px 24px rgba(0, 13, 255, 0.3);
    border-radius: 16px;
    height: 100vh;
    padding: 2rem 1.5rem;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    position: fixed;
    top: 0;
    left: 0;
}

/* Navigation container */
nav {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

/* Links styling */
.nav-link {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 12px 20px;
    font-weight: 600;
    font-size: 1rem;
    color: #e0e7ff;
    border-radius: 12px;
    transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    user-select: none;
    text-decoration: none;
    box-shadow: inset 0 0 0 0 #fff;
}

.nav-link:hover {
    background-color: #4c6ef5;
    color: #fff;
    transform: translateX(6px);
    box-shadow: 0 8px 15px rgba(76, 110, 245, 0.4);
}

.nav-link:focus,
.nav-link.active {
    background-color: #800000;
    color: #fff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.6);
}

.nav-link > *:first-child {
    font-size: 1.3rem;
}

/* Logout Button */
.logout-button {
    margin-top: auto;
    background-color: transparent;
    border: none;
    width: 100%;
    padding: 12px 20px;
    font-weight: 700;
    font-size: 1rem;
    color: #ff6b6b;
    cursor: pointer;
    border-radius: 12px;
    transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease;
    text-align: left;
    user-select: none;
}

.logout-button:hover {
    background-color: #ff6b6b;
    color: #fff;
    box-shadow: 0 8px 15px rgba(255, 107, 107, 0.5);
    transform: translateX(4px);
}

/* Main Content */
.main-content {
    margin-left: 18rem;
    padding: 3rem 4rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f9fafc;
    min-height: 100vh;
    color: #1e293b;
}

/* Logo Section */
.logo-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.logo {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
}


.school-name {
    font-size: 2rem;
    font-weight: 700;
    color: #800000;
}

/* Vision and Mission Styling */
.vision-mission {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-top: 2rem;
    padding: 2rem;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: #800000;
}

.vision-mission h2 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    color: #334155;
    font-weight: 700;
    text-shadow: #800000; /* maroon shadow */
}

.vision-mission p {
    font-size: 1.125rem;
    line-height: 1.6;
    margin-bottom: 2rem;
    max-width: 700px;
    color: #800000;
    text-shadow: #800000; /* lighter maroon shadow */
}


/* Scrollbar for sidebar */
.sidebar::-webkit-scrollbar {
    width: 6px;
}
.sidebar::-webkit-scrollbar-track {
    background: transparent;
}
.sidebar::-webkit-scrollbar-thumb {
    background-color: rgba(255, 255, 255, 0.3);
    border-radius: 3px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        border-radius: 0;
        box-shadow: none;
        padding: 1rem 1.5rem;
    }

    .main-content {
        margin-left: 0;
        padding: 2rem 1.5rem;
    }

    .logo-section {
        flex-direction: column;
        align-items: flex-start;
    }

    .school-name {
        font-size: 1.5rem;
    }

    .vision-mission {
        padding: 1.5rem;
    }
}
</style>
