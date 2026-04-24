<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio Laravel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        .section {
            margin-bottom: 40px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        button {
            padding: 10px 15px;
            background: #4f46e5;
            color: white;
            border: none;
            cursor: pointer;
        }

        .project {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 10px;
        }

        .delete-btn {
            background: red;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- 🟣 PRESENTATION -->
    <div class="section">
        <h1>Bienvenue sur mon portfolio</h1>
        <p>Développeur web passionné Laravel</p>
    </div>

    <!-- 🟢 CREATE PROJECT -->
    <div class="section">
        <h2>Contact</h2>

        <form method="POST" action="/contact">
        @csrf

        <input type="text" name="nom" placeholder="Nom" required>
        <br><br>

        <input type="email" name="email" placeholder="Email" required>
        <br><br>

        <input type="text" name="sujet" placeholder="Sujet">
        <br><br>

        <textarea name="message" placeholder="Message" required></textarea>
        <br><br>

        <button type="submit">Envoyer</button>
    </form>
    </div>

    <!-- 🔵 READ PROJECTS -->
    <div class="section">
        <h2>Mes projets</h2>

        @foreach($projects as $project)
            <div class="project">

                <h3>{{ $project->title }}</h3>
                <p>{{ $project->description }}</p>
                <!-- 🔵 BOUTON MODIFIER -->
                <a href="/projects/{{ $project->id }}/edit">
                    Modifier
                </a>

                <!-- 🔴 DELETE -->
                <form method="POST" action="/projects/{{ $project->id }}">
                    @csrf
                    @method('DELETE')

                    <button class="delete-btn" type="submit">
                        Supprimer
                    </button>
                </form>

            </div>
        @endforeach

    </div>

</div>

</body>
</html>