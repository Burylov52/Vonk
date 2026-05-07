<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Здесь можно сохранять в БД или отправлять email
        \Log::info('Support request from ' . Auth::user()->email, $validated);

        return redirect()->back()->with('support_success', 'Спасибо! Ваше обращение принято.');
    }
}