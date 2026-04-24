<!DOCTYPE html>
<html>
<head>
    <title>Modifier projet</title>
</head>
<body>

<h2>Modifier le projet</h2>

<form method="POST" action="/projects/{{ $project->id }}">
    @csrf
    @method('PUT')

    <label>Titre</label>
    <input type="text" name="title" value="{{ $project->title }}">

    <br><br>

    <label>Description</label>
    <textarea name="description">{{ $project->description }}</textarea>

    <br><br>

    <button type="submit">Modifier</button>
</form>

</body>
</html>
