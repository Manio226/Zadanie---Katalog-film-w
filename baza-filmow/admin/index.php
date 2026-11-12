<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/backend/includes/functions.php';

$filmy = listaFilmow();
$aktorzy = listaAktorow();
$pageTitle = 'Panel';

require dirname(__DIR__) . '/backend/includes/header.php';
?>

<section class="hero">
    <h1>Panel administracyjny</h1>
    <p class="lede">Dodawaj i edytuj filmy oraz aktorów. Panel jest lokalny i nie wymaga logowania.</p>
    <p class="actions">
        <a class="btn" href="film.php">Nowy film</a>
        <a class="btn btn-ghost" href="aktor.php">Nowy aktor</a>
    </p>
</section>

<section class="card">
    <h2>Filmy</h2>
    <table>
        <thead>
            <tr><th>Tytuł</th><th>Rok</th><th>Gatunek</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($filmy as $film): ?>
            <tr>
                <td><?= e((string) $film['tytul']) ?></td>
                <td><?= (int) $film['rok'] ?></td>
                <td><?= e((string) $film['gatunek']) ?></td>
                <td class="actions">
                    <a href="film.php?id=<?= (int) $film['id'] ?>">Edytuj</a>
                    <form method="post" action="film.php" onsubmit="return confirm('Usunąć film i powiązane recenzje?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $film['id'] ?>">
                        <button class="btn-danger" type="submit">Usuń</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="card" style="margin-top:1.2rem">
    <h2>Aktorzy</h2>
    <table>
        <thead>
            <tr><th>Imię i nazwisko</th><th>Filmy</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($aktorzy as $aktor): ?>
            <tr>
                <td><?= e($aktor['imie'] . ' ' . $aktor['nazwisko']) ?></td>
                <td><?= (int) $aktor['liczba_filmow'] ?></td>
                <td class="actions">
                    <a href="aktor.php?id=<?= (int) $aktor['id'] ?>">Edytuj</a>
                    <form method="post" action="aktor.php" onsubmit="return confirm('Usunąć aktora?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $aktor['id'] ?>">
                        <button class="btn-danger" type="submit">Usuń</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php require dirname(__DIR__) . '/backend/includes/footer.php'; ?>
