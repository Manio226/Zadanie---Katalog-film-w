<?php

declare(strict_types=1);

require_once __DIR__ . '/backend/includes/functions.php';

$id = (int) ($_GET['id'] ?? $_POST['film_id'] ?? 0);
$film = znajdzFilm($id);

if ($film === null) {
    http_response_code(404);
    $pageTitle = 'Nie znaleziono filmu';
    require __DIR__ . '/backend/includes/header.php';
    echo '<h1>Nie znaleziono filmu</h1><p><a href="index.php">Wróć do katalogu</a></p>';
    require __DIR__ . '/backend/includes/footer.php';
    exit;
}

$bledy = [];
$old = ['autor' => '', 'ocena' => '8', 'tresc' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['autor'] = (string) ($_POST['autor'] ?? '');
    $old['ocena'] = (string) ($_POST['ocena'] ?? '8');
    $old['tresc'] = (string) ($_POST['tresc'] ?? '');
    $wynik = dodajRecenzje($id, $old['autor'], (int) $old['ocena'], $old['tresc']);
    if ($wynik['ok']) {
        redirect('film.php?id=' . $id . '&ok=1');
    }
    $bledy = $wynik['bledy'];
}

$obsada = obsadaFilmu($id);
$recenzje = recenzjeFilmu($id);
$srednia = sredniaOcen($id);
$pageTitle = (string) $film['tytul'];

require __DIR__ . '/backend/includes/header.php';
?>

<p><a href="index.php">← Katalog</a></p>

<section class="detail">
    <article class="card">
        <span class="badge"><?= e((string) $film['gatunek']) ?></span>
        <h1><?= e((string) $film['tytul']) ?></h1>
        <p class="meta">
            <?= (int) $film['rok'] ?>
            <?php if ($srednia !== null): ?>
                · średnia <span class="rating"><?= e(number_format($srednia, 1, ',', ' ')) ?>/10</span>
                z <?= count($recenzje) ?> recenzji
            <?php else: ?>
                · brak ocen
            <?php endif; ?>
        </p>
        <p><?= nl2br(e((string) $film['opis'])) ?></p>
    </article>

    <aside class="card">
        <h2>Obsada</h2>
        <?php if ($obsada === []): ?>
            <p class="empty">Brak przypisanych aktorów.</p>
        <?php else: ?>
            <ul class="cast">
                <?php foreach ($obsada as $osoba): ?>
                    <li>
                        <a href="aktor.php?id=<?= (int) $osoba['id'] ?>">
                            <?= e($osoba['imie'] . ' ' . $osoba['nazwisko']) ?>
                        </a>
                        <?php if ($osoba['rola'] !== ''): ?>
                            <div class="meta">jako <?= e((string) $osoba['rola']) ?></div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>
</section>

<section class="card" style="margin-top:1.2rem">
    <h2>Recenzje</h2>

    <?php if (isset($_GET['ok'])): ?>
        <p class="ok">Recenzja została zapisana.</p>
    <?php endif; ?>

    <?php if ($recenzje === []): ?>
        <p class="empty">Nikt jeszcze nie ocenił tego filmu — bądź pierwszy.</p>
    <?php else: ?>
        <ul class="reviews">
            <?php foreach ($recenzje as $recenzja): ?>
                <li>
                    <strong><?= e((string) $recenzja['autor']) ?></strong>
                    <span class="rating"> · <?= (int) $recenzja['ocena'] ?>/10</span>
                    <div class="meta"><?= e((string) $recenzja['utworzono']) ?></div>
                    <p><?= nl2br(e((string) $recenzja['tresc'])) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h3>Dodaj opinię</h3>
    <?php if ($bledy !== []): ?>
        <div class="errors">
            <?php foreach ($bledy as $blad): ?>
                <p><?= e($blad) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="form-stack" method="post" action="film.php?id=<?= $id ?>" data-review-form>
        <input type="hidden" name="film_id" value="<?= $id ?>">
        <label>Autor
            <input type="text" name="autor" required minlength="2" maxlength="80" value="<?= e($old['autor']) ?>">
        </label>
        <label>Ocena (1–10)
            <input type="number" name="ocena" min="1" max="10" required value="<?= e($old['ocena']) ?>">
        </label>
        <label>Treść
            <textarea name="tresc" required minlength="10" maxlength="2000"><?= e($old['tresc']) ?></textarea>
        </label>
        <button type="submit">Zapisz recenzję</button>
    </form>
</section>

<?php require __DIR__ . '/backend/includes/footer.php'; ?>
