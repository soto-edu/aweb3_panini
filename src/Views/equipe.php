<?php
/** @var App\Models\Equipe $equipe */
/** @var App\Models\Joueur[] $joueurs */
/** @var App\Models\Vignette[] $vignettes */
?>
<p><a href="/equipes">← Retour aux équipes</a></p>

<h1><?= htmlspecialchars($equipe->getPays()) ?></h1>

<h2>Joueurs</h2>
<?php if ($joueurs === []): ?>
    <p>Aucun joueur pour cette équipe.</p>
<?php else: ?>
    <ul>
    <?php foreach ($joueurs as $joueur): ?>
        <li>
            #<?= $joueur->getNumeroMaillot() ?>
            <?= htmlspecialchars($joueur->getNomComplet()) ?>
            (<?= htmlspecialchars($joueur->getPosition()) ?>)
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2>Vignettes</h2>
<?php if ($vignettes === []): ?>
    <p>Aucune vignette pour cette équipe.</p>
<?php else: ?>
    <ul>
    <?php foreach ($vignettes as $vignette): ?>
        <li>
            Vignette n°<?= $vignette->getNumero() ?>
            — type : <?= htmlspecialchars($vignette->getType()) ?>
            <?php if ($vignette instanceof App\Models\VignetteJoueur): ?>
                <?php $joueur = $vignette->getJoueur(); ?>
                <?php if ($joueur !== null): ?>
                    — <?= htmlspecialchars($joueur->getNomComplet()) ?>
                <?php endif; ?>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
