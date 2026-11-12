<?php

declare(strict_types=1);

require_once __DIR__ . '/backend/includes/functions.php';

$q = trim((string) ($_GET['q'] ?? ''));
$filmy = listaFilmow($q === '' ? null : $q);
$pageTitle = 'Katalog filmów';

require __DIR__ . '/backend/includes/header.php';
?>

<section class="hero">
    <h1>Katalog filmów</h1>
    <p class="lede">Przeglądaj tytuły, sprawdzaj obsadę i czytaj recenzje. Wyszukaj film po tytule, gatunku albo fragmencie opisu.</p>
</section>

<form class="search" method="get" action="index.php" role="search">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Szukaj filmu…" aria-label="Szukaj filmu">
    <button type="submit">Szukaj</button>
</form>

<?php if ($filmy === []): ?>
    <p class="empty">Brak filmów spełniających kryteria.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($filmy as $film): ?>
            <article class="card">
                <span class="badge"><?= e((string) $film['gatunek']) ?></span>
                <h2><a href="film.php?id=<?= (int) $film['id'] ?>"><?= e((string) $film['tytul']) ?></a></h2>
                <p class="meta"><?= (int) $film['rok'] ?>
                    <?php if ($film['srednia'] !== null): ?>
                        · <span class="rating"><?= e(number_format((float) $film['srednia'], 1, ',', ' ')) ?>/10</span>
                        (<?= (int) $film['liczba_recenzji'] ?>)
                    <?php endif; ?>
                </p>
                <p><?= e(mb_strimwidth((string) $film['opis'], 0, 160, '…')) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/backend/includes/footer.php'; ?>
