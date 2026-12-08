<p><a href="/">Accueil</a></p>

<h1>Connexion</h1>

<?php if (!empty($erreur)): ?>
    <p><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post" action="/login">
    <p>
        <label>
            Email
            <input type="email" name="email" required>
        </label>
    </p>
    <p>
        <label>
            Mot de passe
            <input type="password" name="password" required>
        </label>
    </p>
    <p>
        <button type="submit">Se connecter</button>
    </p>
</form>
