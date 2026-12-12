<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\NotificationFilterRequest;
use App\Http\Resources\NotificationResource;

class NotificationController extends Controller
{
    public function index(NotificationFilterRequest $request)
    {
        $filters = $request->filters();
        $notifications = $request->user()->notifications();
        if($filters['status'] === 'unread'){
            $notifications->whereNull('read_at');
        }elseif($filters['status'] === 'read'){
            $notifications->whereNotNull('read_at');
        }

        return NotificationResource::collection($notifications->paginate(10)->appends($filters));
    }
    
    public function read(Request $request, $id)
    {
        $notification = $request->user()->notifications()->find($id);
        if (!$notification) {
            return response()->json(['message' => 'Notification not found'], 404);
        }
        $notification->markAsRead();
        return response()->json(['message' => 'Notification marked as read']);
    }
    
    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);
        return response()->json(['message' => 'All notifications marked as read']);
    }
}
