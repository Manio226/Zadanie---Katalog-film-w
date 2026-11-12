<?php

declare(strict_types=1);

require_once __DIR__ . '/backend/includes/functions.php';

$aktorzy = listaAktorow();
$pageTitle = 'Aktorzy';

require __DIR__ . '/backend/includes/header.php';
?>

<section class="hero">
    <h1>Aktorzy</h1>
    <p class="lede">Osoby powiązane z filmami w katalogu. Wejdź na profil, aby zobaczyć filmografię.</p>
</section>

<div class="grid">
    <?php foreach ($aktorzy as $aktor): ?>
        <article class="card">
            <h2>
                <a href="aktor.php?id=<?= (int) $aktor['id'] ?>">
                    <?= e($aktor['imie'] . ' ' . $aktor['nazwisko']) ?>
                </a>
            </h2>
            <p class="meta"><?= (int) $aktor['liczba_filmow'] ?>
                <?= (int) $aktor['liczba_filmow'] === 1 ? 'film' : 'filmów' ?> w bazie</p>
        </article>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/backend/includes/footer.php'; ?>
