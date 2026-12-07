<?php

declare(strict_types=1);

$email = $email ?? '';
$error = $error ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — Shop IT</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="shop-login-page">
    <div class="shop-bg" aria-hidden="true"></div>
    <main class="shop-modal-wrap">
        <section class="shop-card" aria-label="Connexion">
            <div class="shop-brand-mark" aria-label="SHOP IT">
                <span class="shop-brand-text">SHOP <span class="shop-brand-accent">IT</span></span>
            </div>

            <h1 class="shop-title">Sign in</h1>
            <p class="shop-subtitle">Enter your email and password to continue</p>

            <?php if ($error !== null) { ?>
                <div class="shop-alert" role="alert">
                    <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php } ?>

            <form class="shop-form" method="POST" action="/login" novalidate>
                <div class="shop-field">
                    <label for="email" class="sr-only">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Email"
                        autocomplete="email"
                    >
                </div>

                <div class="shop-field">
                    <label for="password" class="sr-only">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn-continue">Continue</button>
                <button type="button" class="btn-secondary">Sign up</button>
                <a href="/forgot">Forgot my password</a>
            </form>
        </section>
    </main>
</body>
</html>