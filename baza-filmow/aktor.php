<?php

declare(strict_types=1);

require_once __DIR__ . '/backend/includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$aktor = znajdzAktora($id);

if ($aktor === null) {
    http_response_code(404);
    $pageTitle = 'Nie znaleziono aktora';
    require __DIR__ . '/backend/includes/header.php';
    echo '<h1>Nie znaleziono aktora</h1><p><a href="aktorzy.php">Wróć do listy</a></p>';
    require __DIR__ . '/backend/includes/footer.php';
    exit;
}

$filmy = filmyAktora($id);
$pageTitle = $aktor['imie'] . ' ' . $aktor['nazwisko'];

require __DIR__ . '/backend/includes/header.php';
?>

<p><a href="aktorzy.php">← Aktorzy</a></p>

<article class="card">
    <h1><?= e($aktor['imie'] . ' ' . $aktor['nazwisko']) ?></h1>
    <?php if (!empty($aktor['biografia'])): ?>
        <p><?= nl2br(e((string) $aktor['biografia'])) ?></p>
    <?php endif; ?>
</article>

<section class="card" style="margin-top:1.2rem">
    <h2>Filmy</h2>
    <?php if ($filmy === []): ?>
        <p class="empty">Ten aktor nie jest jeszcze przypisany do żadnego tytułu.</p>
    <?php else: ?>
        <ul class="cast">
            <?php foreach ($filmy as $film): ?>
                <li>
                    <a href="film.php?id=<?= (int) $film['id'] ?>"><?= e((string) $film['tytul']) ?></a>
                    <div class="meta"><?= (int) $film['rok'] ?> · <?= e((string) $film['gatunek']) ?>
                        <?php if ($film['rola'] !== ''): ?> · rola: <?= e((string) $film['rola']) ?><?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/backend/includes/footer.php'; ?>
