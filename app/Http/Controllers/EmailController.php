<?php

namespace App\Http\Controllers;

use App\Models\Email;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailController extends Controller
{
    public function inbox()
    {
        if (!Auth::check()) {
            $emails = collect();
            return view('welcome', compact('emails'));
        }

        $emails = Email::where('recipient_email', Auth::user()->email)
                        ->where('is_deleted', false)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('welcome', compact('emails'));
    }

    public function sent()
    {
        if (!Auth::check()) return redirect()->route('login');

        $emails = Email::where('sender_id', Auth::id())
                        ->where('is_deleted', false)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('welcome', compact('emails'));
    }

    public function starred()
    {
        if (!Auth::check()) return redirect()->route('login');

        $emails = Email::where(function ($query) {
                            $query->where('recipient_email', Auth::user()->email)
                                  ->orWhere('sender_id', Auth::id());
                        })
                        ->where('is_starred', true)
                        ->where('is_deleted', false)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('welcome', compact('emails'));
    }

    public function trash()
    {
        if (!Auth::check()) return redirect()->route('login');

        $emails = Email::where(function ($query) {
                            $query->where('recipient_email', Auth::user()->email)
                                  ->orWhere('sender_id', Auth::id());
                        })
                        ->where('is_deleted', true)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('welcome', compact('emails'));
    }

    public function send(Request $request)
    {
        if (!Auth::check()) return redirect()->route('login');

        $validator = \Validator::make($request->all(), [
            'recipient_email' => 'required|email|exists:users,email',
            'subject'         => 'required|string|max:255',
            'body'            => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->withFragment('compose-modal'); // ← открывает модальное окно
        }

        Email::create([
            'sender_id'       => Auth::id(),
            'recipient_email' => $request->recipient_email,
            'subject'         => $request->subject,
            'body'            => $request->body ?? '',
        ]);

        // После успешной отправки перенаправляем в «Отправленные»
        return redirect()->route('emails.sent')
                         ->with('success', 'Письмо отправлено!');
    }

    public function toggleStar($id)
    {
        if (!Auth::check()) return redirect()->route('login');

        $email = Email::findOrFail($id);
        $email->is_starred = !$email->is_starred;
        $email->save();

        return redirect()->route('emails.inbox')
                         ->with('success', $email->is_starred ? 'Письмо добавлено в избранное' : 'Письмо убрано из избранного');
    }

    public function destroy($id)
    {
        if (!Auth::check()) return redirect()->route('login');

        $email = Email::findOrFail($id);
        $email->is_deleted = true;
        $email->save();

        return redirect()->route('emails.inbox')
                         ->with('success', 'Письмо перемещено в корзину');
    }

    public function forceDestroy($id)
{
    if (!Auth::check()) return redirect()->route('login');

    $email = Email::findOrFail($id);
    // Дополнительно можно проверить, что письмо принадлежит пользователю или адресовано ему
    // Но для безопасности лучше удалять только свои или только те, что в корзине.
    $email->delete(); // hard delete

    return redirect()->route('emails.trash')
                     ->with('success', 'Письмо удалено навсегда.');
}

    public function show($id)
    {
        if (!Auth::check()) return redirect()->route('login');

        $email = Email::findOrFail($id);

        if ($email->recipient_email === Auth::user()->email && !$email->is_read) {
            $email->is_read = true;
            $email->save();
        }

        return view('emails.show', compact('email'));
    }

    public function search(Request $request)
    {
        if (!Auth::check()) return redirect()->route('login');

        $q = $request->input('q');

        $emails = Email::where(function ($query) use ($q) {
                            $query->where('subject', 'like', "%{$q}%")
                                  ->orWhere('body', 'like', "%{$q}%")
                                  ->orWhere('recipient_email', 'like', "%{$q}%");
                        })
                        ->where(function ($query) {
                            $query->where('recipient_email', Auth::user()->email)
                                  ->orWhere('sender_id', Auth::id());
                        })
                        ->where('is_deleted', false)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('welcome', compact('emails'));
    }
}