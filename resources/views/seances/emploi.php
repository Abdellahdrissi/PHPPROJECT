<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Emploi du temps</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Date</th>
        <th>Heure</th>
        <th>Durée</th>
        <th>Module</th>
        <th>Professeur</th>
        <th>Groupe</th>
        <th>Salle</th>
    </tr>

<?php foreach ($seances as $s): ?>
    <tr>
        <td><?= $s->date ?></td>
        <td><?= $s->heure_debut ?></td>
        <td><?= $s->duree ?> min</td>
        <td><?= $s->module_id ?></td>
        <td><?= $s->professeur_id ?></td>
        <td><?= $s->groupe_id ?></td>
        <td><?= $s->salle_id ?></td>
    </tr>
<?php endforeach; ?>

</table>
