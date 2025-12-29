<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Ajouter Salle</h2>

<form method="POST" action="/salles">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
    <input name="nom" placeholder="Nom de la salle">
    <input type="number" name="capacite" placeholder="Capacité">
    <button>Ajouter</button>
</form>
