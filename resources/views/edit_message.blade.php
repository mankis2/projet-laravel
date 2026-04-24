<h2>Modifier message</h2>

<form method="POST" action="/messages/{{ $message->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="nom" value="{{ $message->nom }}">
    <br><br>

    <input type="email" name="email" value="{{ $message->email }}">
    <br><br>

    <input type="text" name="sujet" value="{{ $message->sujet }}">
    <br><br>

    <textarea name="message">{{ $message->message }}</textarea>
    <br><br>

    <button>Modifier</button>
</form>