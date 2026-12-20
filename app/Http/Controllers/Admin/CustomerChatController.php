<?php

namespace App\Http\Controllers\Admin;

use App\Events\NewCustomerChatMessage;
use App\Http\Controllers\Controller;
use App\Models\CustomerChatMessage;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class CustomerChatController extends Controller
{
    /**
     * Tampilkan daftar semua percakapan.
     */
    public function index()
    {
        $allConversations = CustomerChatMessage::getConversationsList();
        $perPage = 15;
        $currentPage = max(1, (int) request('page', 1));
        $totalPages = max(1, (int) ceil(count($allConversations) / $perPage));
        $currentPage = min($currentPage, $totalPages);
        $conversations = array_slice($allConversations, ($currentPage - 1) * $perPage, $perPage);
        $totalUnread = CustomerChatMessage::countUnreadConversations();

        return view('dashboard.pages.admin.customer-chats', compact(
            'conversations', 'totalUnread', 'currentPage', 'totalPages'
        ));
    }

    /**
     * Tampilkan detail percakapan.
     */
    public function show($identifier)
    {
        $parts = explode('_', $identifier, 2);
        $type = $parts[0]; // 'user' or 'guest'
        $id = $parts[1] ?? '';

        $userId = null;
        $sessionId = null;

        if ($type === 'user') {
            $userId = (int) $id;
            $user = User::find($userId);
            $conversationName = $user ? ($user->fullname ?? $user->name ?? 'User #' . $user->id) : 'Unknown User';
            // Mark all as read
            CustomerChatMessage::markConversationAsRead(userId: $userId);
        } else {
            $sessionId = $id;
            $conversationName = 'Guest #' . substr($sessionId, 0, 8) . '...';
            // Mark all as read
            CustomerChatMessage::markConversationAsRead(sessionId: $sessionId);
        }

        $messages = CustomerChatMessage::where(function ($q) use ($userId, $sessionId) {
            if ($userId) {
                $q->where('user_id', $userId);
            }
            if ($sessionId) {
                $q->whereNull('user_id')->where('session_id', $sessionId);
            }
        })
        ->oldest()
        ->get();

        if ($request->expectsJson()) {
            return response()->json(['messages' => $messages]);
        }

        return view('dashboard.pages.admin.customer-chat-show', compact('messages', 'conversationName', 'identifier', 'userId', 'sessionId'));
    }

    /**
     * Kirim balasan admin.
     */
    public function reply(Request $request, $identifier)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $parts = explode('_', $identifier, 2);
        $type = $parts[0];
        $id = $parts[1] ?? '';

        $userId = null;
        $sessionId = null;

        if ($type === 'user') {
            $userId = (int) $id;
        } else {
            $sessionId = $id;
        }

        $chatMessage = CustomerChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'message' => $validated['message'],
            'sender_type' => 'admin',
            'is_read' => true, // Admin message, auto read
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'customer_chat_reply_sent',
            'auditable_type' => CustomerChatMessage::class,
            'auditable_id' => $chatMessage->id,
            'metadata' => ['conversation' => $identifier],
        ]);

        // Broadcast event
        broadcast(new NewCustomerChatMessage($chatMessage))->toOthers();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim',
                'data' => $chatMessage
            ]);
        }

        return redirect()->route('admin.customer-chats.show', $identifier)
            ->with('success', 'Pesan berhasil dikirim');
    }
}
