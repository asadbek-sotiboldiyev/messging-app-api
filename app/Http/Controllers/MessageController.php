<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyMessageRequest;
use App\Models\Message;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Requests\UpdateMessageRequest;
use App\Http\Resources\MessageResource;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $messages = Auth::user()->messages()->paginate(20);
        return MessageResource::collection($messages);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($chat_id, StoreMessageRequest $request)
    {
        $valideted_data = $request->validated();
        $user = Auth::user();
        $valideted_data['user_id'] = $user->id;
        $valideted_data['chat_id'] = $chat_id;
        $new_message = Message::create($valideted_data);
        return response()->json([
            'ok' => true,
            'message' => 'message sent'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Message $message)
    {
        return new MessageResource($message);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($chat_id, Message $message) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMessageRequest $request, Message $message)
    {
        $valideted_data = $request->validated();
        if ($message->message == $valideted_data["message"]) {
            return [
                "ok" => true,
                "message" => "nothing changed"
            ];
        }
        $message->update([
            "message" => $valideted_data["message"]
        ]);
        return response()->json([
            "ok" => true,
            "message" => "message edited",
            "data" => [
                "message" => $message
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroyMessageRequest $request, Message $message)
    {
        return [
            "ok" => true,
            "message" => "message deleted"
        ];
    }
}
