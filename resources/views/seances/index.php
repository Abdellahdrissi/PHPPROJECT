<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Séances</h2>

<a href="/seances/create">➕ Ajouter Séance</a>

<ul>
<?php foreach ($seances as $s): ?>
    <li>
        <?= $s->date ?> | <?= $s->heure_debut ?> |
        Prof #<?= $s->professeur_id ?> |
        Groupe #<?= $s->groupe_id ?> |
        Salle #<?= $s->salle_id ?>

        <form method="POST" action="/seances/<?= $s->id ?>" style="display:inline;">
            <input type="hidden" name="_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="_method" value="DELETE">
            <button>Supprimer</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
