<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Salles</h2>

<a href="/salles/create">➕ Ajouter Salle</a>

<ul>
<?php foreach ($salles as $s): ?>
    <li>
        <?= $s->nom ?> (<?= $s->capacite ?> places)
        <form method="POST" action="/salles/<?= $s->id ?>" style="display:inline;">
            <input type="hidden" name="_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="_method" value="DELETE">
            <button>Supprimer</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
