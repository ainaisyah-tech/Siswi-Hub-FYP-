<?php

namespace App\Http\Controllers;

use App\Helpers\AuditLogger;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->get();

        $staticPosters = collect(range(0, 10))->map(function ($i) {
            return [
                'type'  => 'static',
                'img'   => asset("img/news/{$i}.png"),
                'title' => 'Hostel Announcement',
                'desc'  => 'Notice from UPTM Hostel management.',
                'id'    => null,
            ];
        });

        return view('news', compact('announcements', 'staticPosters'));
    }

    public function create()
    {
        if (!Auth::user()->isAdmin()) abort(403);
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) abort(403);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'link'        => 'nullable|url|max:2048',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_2'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_3'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_4'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $path  = $request->file('image')->store('announcements', 'public');
        $path2 = $request->hasFile('image_2')
            ? $request->file('image_2')->store('announcements', 'public')
            : null;
        $path3 = $request->hasFile('image_3')
            ? $request->file('image_3')->store('announcements', 'public')
            : null;
        $path4 = $request->hasFile('image_4')
            ? $request->file('image_4')->store('announcements', 'public')
            : null;

        Announcement::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'link'         => $request->link,
            'image_path'   => $path,
            'image_path_2' => $path2,
            'image_path_3' => $path3,
            'image_path_4' => $path4,
            'user_id'      => Auth::id(),
        ]);

        AuditLogger::record('Posted Announcement', 'Announcements', "Posted announcement: '{$request->title}'");

        return redirect()->route('news')->with('success', 'Announcement posted successfully!');
    }

    public function edit(Announcement $announcement)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        if (!Auth::user()->isAdmin()) abort(403);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'link'        => 'nullable|url|max:2048',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_2'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_3'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_4'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $announcement->title       = $request->title;
        $announcement->description = $request->description;
        $announcement->link        = $request->link;

        if ($request->hasFile('image')) {
            if ($announcement->image_path) {
                Storage::disk('public')->delete($announcement->image_path);
            }
            $announcement->image_path = $request->file('image')->store('announcements', 'public');
        }

        if ($request->hasFile('image_2')) {
            if ($announcement->image_path_2) {
                Storage::disk('public')->delete($announcement->image_path_2);
            }
            $announcement->image_path_2 = $request->file('image_2')->store('announcements', 'public');
        }

        if ($request->hasFile('image_3')) {
            if ($announcement->image_path_3) {
                Storage::disk('public')->delete($announcement->image_path_3);
            }
            $announcement->image_path_3 = $request->file('image_3')->store('announcements', 'public');
        }

        if ($request->hasFile('image_4')) {
            if ($announcement->image_path_4) {
                Storage::disk('public')->delete($announcement->image_path_4);
            }
            $announcement->image_path_4 = $request->file('image_4')->store('announcements', 'public');
        }

        // Allow removing image 2 via a checkbox
        if ($request->boolean('remove_image_2') && !$request->hasFile('image_2')) {
            if ($announcement->image_path_2) {
                Storage::disk('public')->delete($announcement->image_path_2);
            }
            $announcement->image_path_2 = null;
        }

        // Allow removing image 3 via a checkbox
        if ($request->boolean('remove_image_3') && !$request->hasFile('image_3')) {
            if ($announcement->image_path_3) {
                Storage::disk('public')->delete($announcement->image_path_3);
            }
            $announcement->image_path_3 = null;
        }

        // Allow removing image 4 via a checkbox
        if ($request->boolean('remove_image_4') && !$request->hasFile('image_4')) {
            if ($announcement->image_path_4) {
                Storage::disk('public')->delete($announcement->image_path_4);
            }
            $announcement->image_path_4 = null;
        }

        $announcement->save();

        AuditLogger::record('Edited Announcement', 'Announcements', "Updated announcement: '{$announcement->title}'", $announcement);

        return redirect()->route('news')->with('success', 'Announcement updated successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        if (!Auth::user()->isAdmin()) abort(403);

        if ($announcement->image_path) {
            Storage::disk('public')->delete($announcement->image_path);
        }
        if ($announcement->image_path_2) {
            Storage::disk('public')->delete($announcement->image_path_2);
        }
        if ($announcement->image_path_3) {
            Storage::disk('public')->delete($announcement->image_path_3);
        }
        if ($announcement->image_path_4) {
            Storage::disk('public')->delete($announcement->image_path_4);
        }

        AuditLogger::record('Deleted Announcement', 'Announcements', "Deleted announcement: '{$announcement->title}'", $announcement);

        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }
}
