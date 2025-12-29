<!DOCTYPE html>
<html><?php include __DIR__ . '/../partials/menu.php'; ?>

<head>
    <title>Professeurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
    <h2>Liste des professeurs</h2>

    <a href="/professeurs/create" class="btn btn-primary mb-3">➕ Ajouter</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($professeurs as $p): ?>
        <tr>
            <td><?= $p->id ?></td>
            <td><?= $p->nom ?></td>
            <td><?= $p->email ?></td>
            <td>
                <a href="/professeurs/<?= $p->id ?>/edit" class="btn btn-warning btn-sm">✏️</a>

                <form method="POST" action="/professeurs/<?= $p->id ?>" style="display:inline;">
                    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="_method" value="DELETE">
                    <button class="btn btn-danger btn-sm">🗑️</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
