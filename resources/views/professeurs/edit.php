<!DOCTYPE html>
<html>
<head>
    <title>Modifier Professeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
    <h2>Modifier professeur</h2>

    <form method="POST" action="/professeurs/<?= $professeur->id ?>">
        <input type="hidden" name="_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="_method" value="PUT">

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= $professeur->nom ?>">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= $professeur->email ?>">
        </div>

        <button class="btn btn-primary">Modifier</button>
        <a href="/professeurs" class="btn btn-secondary">Retour</a>
    </form>
</div>

</body>
</html>
