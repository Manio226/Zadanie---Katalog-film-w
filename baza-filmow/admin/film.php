<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/backend/includes/functions.php';

if (($_POST['action'] ?? '') === 'delete') {
    usunFilm((int) ($_POST['id'] ?? 0));
    redirect('index.php');
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$film = $id ? znajdzFilm($id) : null;
$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') !== 'delete') {
    try {
        $filmId = zapiszFilm(
            $id ?: null,
            (string) ($_POST['tytul'] ?? ''),
            (int) ($_POST['rok'] ?? 0),
            (string) ($_POST['gatunek'] ?? ''),
            (string) ($_POST['opis'] ?? '')
        );

        $aktorIds = $_POST['aktor_id'] ?? [];
        $role = $_POST['rola'] ?? [];
        $pozycje = [];
        if (is_array($aktorIds)) {
            foreach ($aktorIds as $i => $aktorId) {
                $pozycje[] = [
                    'aktor_id' => (int) $aktorId,
                    'rola' => (string) ($role[$i] ?? ''),
                ];
            }
        }
        zapiszObsade($filmId, $pozycje);
        redirect('film.php?id=' . $filmId . '&ok=1');
    } catch (Throwable $e) {
        $blad = $e->getMessage();
        $film = [
            'id' => $id,
            'tytul' => $_POST['tytul'] ?? '',
            'rok' => $_POST['rok'] ?? '',
            'gatunek' => $_POST['gatunek'] ?? '',
            'opis' => $_POST['opis'] ?? '',
        ];
    }
}

$aktorzy = listaAktorow();
$obsada = $id ? obsadaFilmu($id) : [];
if ($obsada === []) {
    $obsada = [['id' => '', 'rola' => '']];
}

$pageTitle = $id ? 'Edycja filmu' : 'Nowy film';
require dirname(__DIR__) . '/backend/includes/header.php';
?>

<p><a href="index.php">← Panel</a></p>
<h1><?= $id ? 'Edycja filmu' : 'Nowy film' ?></h1>

<?php if (isset($_GET['ok'])): ?>
    <p class="ok">Zapisano film i obsadę.</p>
<?php endif; ?>
<?php if ($blad !== ''): ?>
    <p class="errors"><?= e($blad) ?></p>
<?php endif; ?>

<form class="form-stack card" method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Tytuł
        <input name="tytul" required value="<?= e((string) ($film['tytul'] ?? '')) ?>">
    </label>
    <label>Rok
        <input type="number" name="rok" required min="1888" max="2100" value="<?= e((string) ($film['rok'] ?? date('Y'))) ?>">
    </label>
    <label>Gatunek
        <input name="gatunek" required value="<?= e((string) ($film['gatunek'] ?? '')) ?>">
    </label>
    <label>Opis
        <textarea name="opis" required><?= e((string) ($film['opis'] ?? '')) ?></textarea>
    </label>

    <h2>Obsada</h2>
    <p class="lede">Przypisz aktorów i role. Puste wiersze zostaną pominięte.</p>
    <div id="obsada-list">
        <?php foreach ($obsada as $wiersz): ?>
            <div class="obsada-row">
                <select name="aktor_id[]">
                    <option value="0">— wybierz aktora —</option>
                    <?php foreach ($aktorzy as $aktor): ?>
                        <option value="<?= (int) $aktor['id'] ?>" <?= (int) ($wiersz['id'] ?? 0) === (int) $aktor['id'] ? 'selected' : '' ?>>
                            <?= e($aktor['imie'] . ' ' . $aktor['nazwisko']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input name="rola[]" placeholder="Rola" value="<?= e((string) ($wiersz['rola'] ?? '')) ?>">
            </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="btn-ghost" id="add-cast">Dodaj wiersz obsady</button>
    <button type="submit">Zapisz</button>
</form>

<template id="obsada-tpl">
    <div class="obsada-row">
        <select name="aktor_id[]">
            <option value="0">— wybierz aktora —</option>
            <?php foreach ($aktorzy as $aktor): ?>
                <option value="<?= (int) $aktor['id'] ?>"><?= e($aktor['imie'] . ' ' . $aktor['nazwisko']) ?></option>
            <?php endforeach; ?>
        </select>
        <input name="rola[]" placeholder="Rola">
    </div>
</template>
<script>
document.getElementById('add-cast')?.addEventListener('click', () => {
    const tpl = document.getElementById('obsada-tpl');
    const list = document.getElementById('obsada-list');
    if (tpl && list) {
        list.appendChild(tpl.content.cloneNode(true));
    }
});
</script>

<?php require dirname(__DIR__) . '/backend/includes/footer.php'; ?>
