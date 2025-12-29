<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Groupes</h2>

<a href="/groupes/create">➕ Ajouter Groupe</a>

<ul>
<?php foreach ($groupes as $g): ?>
    <li>
        <?= $g->nom ?>
        <form method="POST" action="/groupes/<?= $g->id ?>" style="display:inline;">
            <input type="hidden" name="_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="_method" value="DELETE">
            <button>Supprimer</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
