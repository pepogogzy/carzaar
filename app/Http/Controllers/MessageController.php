<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Requests\UpdateMessageStatusRequest;
use App\Models\Message;
use App\Models\MessageReply;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(StoreMessageRequest $request, Vehicle $vehicle)
    {
        // Prevent users from contacting themselves
        if (Auth::user()->id === $vehicle->user_id) {
            return back()->with('error', 'You cannot contact yourself about your own listing.');
        }

        // Check if there's already an active message
        $existingMessage = Message::where('vehicle_id', $vehicle->id)
            ->where('buyer_id', Auth::user()->id)
            ->where('seller_id', $vehicle->user_id)
            ->where('status', '!=', 'closed')
            ->first();

        if ($existingMessage) {
            return back()->with('info', 'You already have an active message for this vehicle.');
        }

        Message::create([
            'vehicle_id' => $vehicle->id,
            'buyer_id' => Auth::user()->id,
            'seller_id' => $vehicle->user_id,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return back()->with('success', 'Your message has been sent to the seller!');
    }

    public function contactSeller(Vehicle $vehicle)
    {
        // Prevent users from contacting themselves
        if (Auth::user()->id === $vehicle->user_id) {
            return back()->with('error', 'You cannot contact yourself about your own listing.');
        }

        // Check if there's already an active message
        $existingMessage = Message::where('vehicle_id', $vehicle->id)
            ->where('buyer_id', Auth::user()->id)
            ->where('seller_id', $vehicle->user_id)
            ->where('status', '!=', 'closed')
            ->first();

        if ($existingMessage) {
            // Redirect to the chat/conversation
            return redirect()->route('messages.show', $existingMessage);
        }

        // If no existing conversation, show the contact modal
        return back()->with('showContactModal', true);
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isSeller()) {
            // Show messages received by this seller
            $messages = Message::where('seller_id', $user->id)
                ->with(['vehicle', 'buyer'])
                ->latest()
                ->get();
        } else {
            // Show messages sent by this buyer
            $messages = Message::where('buyer_id', $user->id)
                ->with(['vehicle', 'seller'])
                ->latest()
                ->get();
        }

        return view('messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        $user = Auth::user();

        // Only allow the buyer or seller to view the message
        if ($message->buyer_id !== $user->id && $message->seller_id !== $user->id) {
            abort(403);
        }

        // Mark unread replies as read for the current user
        $message->markRepliesAsReadForUser($user->id);

        return view('messages.show', compact('message'));
    }

    public function reply(Request $request, Message $message)
    {
        $user = Auth::user();

        // Only allow the buyer or seller to reply
        if ($message->buyer_id !== $user->id && $message->seller_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

        $reply = MessageReply::create([
            'message_id' => $message->id,
            'user_id' => $user->id,
            'reply' => $request->reply,
            'is_read' => false,
        ]);

        // Broadcast the new reply
        broadcast(new MessageSent($message->id, $reply));

        // Update message status if it's still 'new' and seller is replying
        if ($message->status === 'new' && $user->id === $message->seller_id) {
            $message->update(['status' => 'replied']);
        }

        return back()->with('success', 'Reply sent successfully!');
    }

    public function getUnreadCount()
    {
        $user = Auth::user();

        $messages = $user->account_type === 'seller'
            ? $user->receivedMessages()->where('status', '!=', 'closed')->get()
            : $user->messages()->where('status', '!=', 'closed')->get();

        $unreadCount = 0;
        foreach ($messages as $message) {
            $unreadCount += $message->getUnreadCountForUser($user->id);
        }

        return response()->json(['count' => $unreadCount]);
    }

    public function getReplies(Message $message)
    {
        $user = Auth::user();

        // Only allow buyer or seller to view replies
        if ($message->buyer_id !== $user->id && $message->seller_id !== $user->id) {
            abort(403);
        }

        $replies = $message->replies()->with('user')->orderBy('created_at')->get();

        return response()->json(['replies' => $replies]);
    }

    public function update(UpdateMessageStatusRequest $request, Message $message)
    {
        $user = Auth::user();

        // Only allow the seller to update the message status
        if ($message->seller_id !== $user->id) {
            abort(403);
        }

        $message->update(['status' => $request->status]);

        return back()->with('success', 'Message status updated successfully!');
    }
}
