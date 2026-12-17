<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageRequest;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Boîte de réception de l'utilisateur connecté, groupée par interlocuteur.
     */
    public function index()
    {
        $user = Auth::user();

        $messages = $user->sentMessages()
            ->orWhereIn('id', $user->receivedMessages()->pluck('id'))
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->groupBy(fn ($message) => $message->sender_id === $user->id ? $message->receiver_id : $message->sender_id);

        return view('messages.index', compact('messages'));
    }

    public function store(MessageRequest $request)
    {
        Auth::user()->sentMessages()->create($request->validated());

        return back()->with('success', 'Message envoyé.');
    }
}
