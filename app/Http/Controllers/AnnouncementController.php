<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\User;
use App\Mail\MyAnnouncementMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of announcements.
     */
    public function index()
    {
        $announcements = Announcement::latest()->get();
        return view('announcements.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create()
    {
        return view('announcements.create');
    }

    /**
     * Store a newly created announcement and send emails to all users.
     */
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'title' => 'required',
            'message' => 'required',
        ]);

        // Save the announcement to database
        $announcement = Announcement::create($request->only('title', 'message'));

        // Gmail accounts to send from
        $fromEmails = [
            'romajavier0726@gmail.com',
        ];

        // Send announcement to all users
        $users = User::all();
        foreach ($users as $user) {
            // Pick a Gmail account randomly
            $fromEmail = $fromEmails[array_rand($fromEmails)];

            // Send using MyAnnouncementMail
            Mail::to($user->email)->send(new MyAnnouncementMail($fromEmail, $announcement));
        }

        return redirect()->route('announcements.index')
                         ->with('success', 'Announcement sent successfully!');
    }
}
