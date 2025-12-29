<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Ajouter Séance</h2>

<form method="POST" action="/seances">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">

    <input type="date" name="date" required><br><br>
    <input type="time" name="heure_debut" required><br><br>
    <input type="number" name="duree" placeholder="Durée (min)" required><br><br>

    <select name="professeur_id">
        <?php foreach ($professeurs as $p): ?>
            <option value="<?= $p->id ?>"><?= $p->nom ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <select name="groupe_id">
        <?php foreach ($groupes as $g): ?>
            <option value="<?= $g->id ?>"><?= $g->nom ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <select name="salle_id">
        <?php foreach ($salles as $s): ?>
            <option value="<?= $s->id ?>"><?= $s->nom ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <select name="module_id">
        <?php foreach ($modules as $m): ?>
            <option value="<?= $m->id ?>"><?= $m->nom ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button>Créer Séance</button>
</form>
