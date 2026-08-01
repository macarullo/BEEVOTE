<?php

namespace App\Http\Controllers;

use App\Models\UserActivity;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class UserActivityController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        $activities = $request->input('activities', []);

        foreach ($activities as $activity) {
            UserActivity::create([
                'user_id' => auth()->id(),
                'session_id' => $request->session()->getId(),
                'url' => $activity['url'] ?? $request->header('referer'),
                'action_type' => $activity['action_type'],
                'duration_seconds' => $activity['duration_seconds'] ?? null,
                'element_details' => $activity['element_details'] ?? null,
                'created_at' => isset($activity['timestamp']) ? date('Y-m-d H:i:s', $activity['timestamp'] / 1000) : now(),
            ]);
        }

        return $this->sendSuccess('Activities logged');
    }
}
