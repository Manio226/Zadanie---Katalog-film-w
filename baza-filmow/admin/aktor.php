<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/backend/includes/functions.php';

if (($_POST['action'] ?? '') === 'delete') {
    usunAktora((int) ($_POST['id'] ?? 0));
    redirect('index.php');
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$aktor = $id ? znajdzAktora($id) : null;
$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') !== 'delete') {
    try {
        $aktorId = zapiszAktora(
            $id ?: null,
            (string) ($_POST['imie'] ?? ''),
            (string) ($_POST['nazwisko'] ?? ''),
            (string) ($_POST['biografia'] ?? '')
        );
        redirect('aktor.php?id=' . $aktorId . '&ok=1');
    } catch (Throwable $e) {
        $blad = $e->getMessage();
        $aktor = [
            'imie' => $_POST['imie'] ?? '',
            'nazwisko' => $_POST['nazwisko'] ?? '',
            'biografia' => $_POST['biografia'] ?? '',
        ];
    }
}

$pageTitle = $id ? 'Edycja aktora' : 'Nowy aktor';
require dirname(__DIR__) . '/backend/includes/header.php';
?>

<p><a href="index.php">← Panel</a></p>
<h1><?= $id ? 'Edycja aktora' : 'Nowy aktor' ?></h1>

<?php if (isset($_GET['ok'])): ?>
    <p class="ok">Zapisano aktora.</p>
<?php endif; ?>
<?php if ($blad !== ''): ?>
    <p class="errors"><?= e($blad) ?></p>
<?php endif; ?>

<form class="form-stack card" method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Imię
        <input name="imie" required value="<?= e((string) ($aktor['imie'] ?? '')) ?>">
    </label>
    <label>Nazwisko
        <input name="nazwisko" required value="<?= e((string) ($aktor['nazwisko'] ?? '')) ?>">
    </label>
    <label>Biografia
        <textarea name="biografia"><?= e((string) ($aktor['biografia'] ?? '')) ?></textarea>
    </label>
    <button type="submit">Zapisz</button>
</form>

<?php require dirname(__DIR__) . '/backend/includes/footer.php'; ?>
