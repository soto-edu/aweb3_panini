<?php
require_once dirname(__DIR__, 2) . '/src/Config/env.php';
$appName = $_ENV['APP_NAME'];
?>
<h1><?= $appName; ?></h1>
PAGE_ACCUEIL
<p><a href="/equipes">Équipes</a></p>
<?php if (!empty($_SESSION['user_id'])): ?>
    <form method="post" action="/logout">
        <button type="submit">Déconnexion</button>
    </form>
<?php else: ?>
    <p><a href="/login">Connexion</a></p>
<?php endif; ?>
