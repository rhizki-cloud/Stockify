<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\Request;

class UserActivityController extends Controller
{
    public function index(Request $request)
    {
        $users = User::orderBy('name')->get();

        $query = UserActivity::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('activity')) {
            $query->where('activity', 'like', '%' . $request->activity . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activities = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $summary = [
            'total_activities' => $activities->count(),
            'today_activities' => $activities->filter(function ($item) {
                return optional($item->created_at)->isToday();
            })->count(),
        ];

        return view('user_activities.index', compact('activities', 'users', 'summary'));
    }
}