<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Models\Doctor;
use App\Models\Patient;
use App\Events\ChatMessageSent;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * Patient chat view — list doctors to chat with
     */
    public function patientView()
    {
        $doctors = Doctor::with('user')->get();
        $myId    = auth()->id();

        $unreadCounts = ChatMessage::where('receiver_id', $myId)
            ->where('is_read', false)
            ->selectRaw('sender_id, count(*) as count')
            ->groupBy('sender_id')
            ->pluck('count', 'sender_id');

        return view('patient.chat', compact('doctors', 'unreadCounts'));
    }

    /**
     * Doctor chat view — shows ALL patients + existing conversations
     */
    public function doctorView()
    {
        $myId = auth()->id();

        // All existing conversation user IDs
        $conversationUserIds = ChatMessage::where('sender_id', $myId)
            ->orWhere('receiver_id', $myId)
            ->selectRaw('IF(sender_id = ?, receiver_id, sender_id) as user_id', [$myId])
            ->pluck('user_id')
            ->unique();

        $conversationUsers = \App\Models\User::whereIn('id', $conversationUserIds)
            ->with('patient')
            ->get();

        // ALL patients (for new chat initiation)
        $allPatients = Patient::with('user')
            ->whereNotIn('user_id', $conversationUserIds->toArray())
            ->get();

        $unreadCounts = ChatMessage::where('receiver_id', $myId)
            ->where('is_read', false)
            ->selectRaw('sender_id, count(*) as count')
            ->groupBy('sender_id')
            ->pluck('count', 'sender_id');

        return view('doctor.chat', compact('conversationUsers', 'allPatients', 'unreadCounts'));
    }

    /**
     * Get message history between two users
     */
    public function history(int $userId)
    {
        $myId = auth()->id();

        $messages = ChatMessage::where(function ($q) use ($myId, $userId) {
                $q->where('sender_id', $myId)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($myId, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $myId);
            })
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark received messages as read
        ChatMessage::where('sender_id', $userId)
            ->where('receiver_id', $myId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    /**
     * Send a text message
     */
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message'     => 'required_without:file|nullable|string|max:2000',
        ]);

        $message = ChatMessage::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message'     => $request->message ?? '',
            'type'        => 'text',
        ]);

        $message->load('sender');

        $messageData = $this->formatMessageData($message);
        broadcast(new ChatMessageSent($messageData));

        return response()->json(['success' => true, 'message' => $messageData]);
    }

    /**
     * Upload and send a file attachment
     */
    public function sendFile(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'file'        => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,gif,doc,docx,txt,csv',
        ]);

        $file     = $request->file('file');
        $path     = $file->store('chat-files/' . date('Y/m'), 'public');
        $fileType = str_contains($file->getMimeType(), 'image') ? 'image' : 'file';

        $message = ChatMessage::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message'     => $file->getClientOriginalName(),
            'type'        => $fileType,
            'file_path'   => $path,
            'file_name'   => $file->getClientOriginalName(),
            'file_size'   => $file->getSize(),
            'file_mime'   => $file->getMimeType(),
        ]);

        $message->load('sender');

        $messageData = array_merge($this->formatMessageData($message), [
            'file_url'  => asset('storage/' . $path),
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $this->humanFileSize($file->getSize()),
            'file_mime' => $file->getMimeType(),
        ]);

        broadcast(new ChatMessageSent($messageData));

        return response()->json(['success' => true, 'message' => $messageData]);
    }

    /**
     * Get unread count
     */
    public function unreadCount()
    {
        $count = ChatMessage::where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    private function formatMessageData(ChatMessage $message): array
    {
        return [
            'id'          => $message->id,
            'sender_id'   => auth()->id(),
            'receiver_id' => $message->receiver_id,
            'sender_name' => auth()->user()->name,
            'sender_role' => auth()->user()->role,
            'message'     => $message->message,
            'type'        => $message->type,
            'file_path'   => $message->file_path ? asset('storage/' . $message->file_path) : null,
            'file_name'   => $message->file_name,
            'created_at'  => $message->created_at->toDateTimeString(),
        ];
    }

    private function humanFileSize(int $bytes): string
    {
        if ($bytes < 1024)     return $bytes . ' B';
        if ($bytes < 1048576)  return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }
}
