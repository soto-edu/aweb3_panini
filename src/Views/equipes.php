<?php
/** @var App\Models\Equipe[] $equipes */
?>
<p><a href="/">Accueil</a></p>

<h1>Équipes</h1>
<ul>
<?php foreach ($equipes as $equipe): ?>
    <li>
        <a href="/equipes/<?= $equipe->getId() ?>">
            <?= htmlspecialchars($equipe->getPays()) ?>
        </a>
    </li>
<?php endforeach; ?>
</ul>
