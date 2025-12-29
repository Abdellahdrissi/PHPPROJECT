<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Ajouter Groupe</h2>

<form method="POST" action="/groupes">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
    <input name="nom" placeholder="Nom du groupe">
    <button>Ajouter</button>
</form>
