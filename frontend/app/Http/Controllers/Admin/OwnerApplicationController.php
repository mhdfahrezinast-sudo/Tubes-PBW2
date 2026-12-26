<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class OwnerApplicationController extends Controller
{
    private const OWNER_ROLE = 'pemilik_wisata';

    public function index()
    {
        $pending = User::where('owner_status', 'pending')
            ->orderBy('created_at')
            ->get();

        $reviewed = User::whereIn('owner_status', ['approved', 'rejected'])
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get();

        return view('admin.owners.index', compact('pending', 'reviewed'));
    }

    public function approve(User $user)
    {
        abort_unless($user->owner_status === 'pending', 404);

        $user->role = self::OWNER_ROLE;
        $user->owner_status = 'approved';
        $user->save();

        return back()->with('success', $user->name . ' disetujui sebagai pemilik wisata.');
    }

    public function reject(User $user)
    {
        abort_unless($user->owner_status === 'pending', 404);

        $user->owner_status = 'rejected';
        $user->save();

        return back()->with('success', 'Pendaftaran ' . $user->name . ' ditolak.');
    }
}