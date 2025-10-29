<?php

namespace App\Http\Controllers;

use App\Models\ChatUsers;
use App\Http\Requests\StoreChatUsersRequest;
use App\Http\Requests\UpdateChatUsersRequest;

class ChatUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoreChatUsersRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ChatUsers $chatUsers)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ChatUsers $chatUsers)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChatUsersRequest $request, ChatUsers $chatUsers)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChatUsers $chatUsers)
    {
        //
    }
}
