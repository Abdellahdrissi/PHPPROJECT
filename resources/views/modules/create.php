<?php include __DIR__ . '/../partials/menu.php'; ?>

<h2>Ajouter Module</h2>

<form method="POST" action="/modules">
    <input type="hidden" name="_token" value="<?= csrf_token() ?>">
    <input name="nom" placeholder="Nom du module">
    <button>Ajouter</button>
</form>
