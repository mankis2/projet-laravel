<!DOCTYPE html>
<html>
<head>
    <title>Messages reçus</title>
</head>
<body>

<h2>Messages reçus</h2>

@foreach($messages as $msg)
    <div style="border:1px solid #ccc; padding:10px; margin:10px;">

        <p><strong>Nom:</strong> {{ $msg->nom }}</p>
        <p><strong>Email:</strong> {{ $msg->email }}</p>
        <p><strong>Sujet:</strong> {{ $msg->sujet }}</p>
        <p>{{ $msg->message }}</p>

        <a href="/messages/{{ $msg->id }}/edit">
            Modifier
        </a>

        <!-- 🔴 SUPPRIMER -->
        <form method="POST" action="/messages/{{ $msg->id }}">
            @csrf
            @method('DELETE')

            <button style="background:red;color:white;">
                Supprimer
            </button>
        </form>

    </div>
@endforeach

</body>
</html>