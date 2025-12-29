<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Modules</h2>

<a href="/modules/create">➕ Ajouter Module</a>

<ul>
<?php foreach ($modules as $m): ?>
    <li>
        <?= $m->nom ?>
        <form method="POST" action="/modules/<?= $m->id ?>" style="display:inline;">
            <input type="hidden" name="_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="_method" value="DELETE">
            <button>Supprimer</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
