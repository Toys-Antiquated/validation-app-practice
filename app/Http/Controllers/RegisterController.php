<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class RegisterController extends Controller
{
    public function create()
    {
        return view('register');
    }
    public function store(RegisterRequest $request)
    {
        // ユーザーを作成
        User::create($request -> validated());
        return view('register_success');
    }
}
