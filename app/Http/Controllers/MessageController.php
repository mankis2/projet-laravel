<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Afficher les messages
    public function index()
    {
        $messages = Message::all();
        return view('messages', compact('messages'));
    }

    // Enregistrer un message
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Message::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'sujet' => $request->sujet,
            'message' => $request->message,
        ]);

        return redirect()->back();
    }
    public function destroy($id)
        {
            $message = Message::findOrFail($id);
            $message->delete();

            return redirect('/messages');
        }
    public function edit($id)
{
    $message = Message::findOrFail($id);
    return view('edit_message', compact('message'));
}
public function update(Request $request, $id)
{
    $message = Message::findOrFail($id);

    $message->update([
        'nom' => $request->nom,
        'email' => $request->email,
        'sujet' => $request->sujet,
        'message' => $request->message,
    ]);

    return redirect('/messages');
}
}