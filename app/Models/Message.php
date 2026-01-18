<?php

namespace App\Models;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Database\Eloquent\BroadcastsEvents;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use BroadcastsEvents;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'receiver_id',
        'content',
        'image',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function broadcastAfterCommit(): bool
    {
        return true;
    }

    public function broadcastOn(): array
    {
        $participants = Conversation::find($this->conversation_id)->participants;
        $receiver_id = $participants->where('user_id', '!=', $this->sender_id)->first()->user_id;
        return [
            new PrivateChannel('Chat.' . $receiver_id),
            new PrivateChannel('Chat.' . $this->sender_id),
            new PrivateChannel('Chat.Conversation.' . $receiver_id),
            new PrivateChannel('Chat.Conversation.' . $this->sender_id),
        ];
    }

    public function broadcastWith(): array
    {
        $participants = Conversation::find($this->conversation_id)->participants;
        $receiver_id = $participants->where('user_id', '!=', $this->sender_id)->first()->user_id;
        return [
            'conversation_id' => $this->conversation_id,
            'id' => $this->id,
            'sender' => [
                'id' => $this->sender->id,
                'name' => $this->sender->name,
                'email' => $this->sender->email,
                'avatar' => $this->sender->avatar,
            ],
//                'receiver' => [
//                    'id' => $this->receiver->id,
//                    'name' => $this->receiver->name,
//                    'email' => $this->receiver->email,
//                    'avatar' => $this->receiver->avatar,
//                ],
            'content' => $this->content,
            'image' => $this->image,
            'created_at' => $this->created_at,
            'created_at_for_humans' => $this->created_at->diffForHumans(),
            'total_unread' => UnreadMessage::whereUserId($this->sender_id)->count(),
            'total_unread_receiver' => UnreadMessage::whereUserId($receiver_id)->count()
        ];
    }
}
