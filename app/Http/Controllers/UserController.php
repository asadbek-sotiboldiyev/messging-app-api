<?php

namespace App\Http\Controllers;

use App\Http\Resources\ChatResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array {
        return [
            new Middleware('auth:sanctum', only: ['index', 'chats'])
        ];
    }
    /**
     * Display authenticated user data
    */
    public function index(Request $request){
        return $request->user();
    }

    /**
     * Display user data by $id
    */
    public function get_user($id){
        return new UserResource(User::find($id));
    }

    /**
     * Display user's messages by $id
    */
    public function messages($id){
        return User::find($id)->messages;
    }

    /**
     * Display user's chats by $id
    */
    public function user_chats($id){
        return ChatResource::collection(User::find($id)->chats);
    }

    /**
     * Display authenticated user's chats
    */
    public function chats(){
        return ChatResource::collection(Auth::user()->chats);
    }
}
