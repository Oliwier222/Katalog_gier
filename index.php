<?php
// Polaczenie z baza danych
$polaczenie = mysqli_connect("localhost", "root", "", "katalog_gier");

if (!$polaczenie) {
    die("Blad polaczenia z baza danych");
}

mysqli_set_charset($polaczenie, "utf8");

// Zmienna na komunikaty
$komunikat = "";

// Dodawanie gry
if (isset($_POST['dodaj'])) {
    $tytul = trim($_POST['tytul']);
    $gatunek = trim($_POST['gatunek']);
    $platforma = trim($_POST['platforma']);
    $rok = (int)$_POST['rok'];
    $ocena = (float)$_POST['ocena'];

    if ($tytul != "" && $gatunek != "" && $platforma != "" && $rok > 0 && $ocena >= 0 && $ocena <= 10) {
        $sql = "INSERT INTO gry (tytul, gatunek, platforma, rok_wydania, ocena)
                VALUES (?, ?, ?, ?, ?)";

        $zapytanie = mysqli_prepare($polaczenie, $sql);
        mysqli_stmt_bind_param($zapytanie, "sss id", $tytul, $gatunek, $platforma, $rok, $ocena);
        mysqli_stmt_execute($zapytanie);
        mysqli_stmt_close($zapytanie);

        $komunikat = "Dodano nowa gre!";
    } else {
        $komunikat = "Wypelnij poprawnie wszystkie pola!";
    }
}

// Usuwanie gry
if (isset($_POST['usun'])) {
    $id = (int)$_POST['id'];

    $sql = "DELETE FROM gry WHERE id = ?";
    $zapytanie = mysqli_prepare($polaczenie, $sql);
    mysqli_stmt_bind_param($zapytanie, "i", $id);
    mysqli_stmt_execute($zapytanie);
    mysqli_stmt_close($zapytanie);

    $komunikat = "Usunieto gre!";
}

// Edytowanie gry
if (isset($_POST['zapisz'])) {
    $id = (int)$_POST['id'];
    $tytul = trim($_POST['tytul']);
    $gatunek = trim($_POST['gatunek']);
    $platforma = trim($_POST['platforma']);
    $rok = (int)$_POST['rok'];
    $ocena = (float)$_POST['ocena'];

    if ($tytul != "" && $gatunek != "" && $platforma != "" && $rok > 0 && $ocena >= 0 && $ocena <= 10) {
        $sql = "UPDATE gry SET tytul=?, gatunek=?, platforma=?, rok_wydania=?, ocena=? WHERE id=?";

        $zapytanie = mysqli_prepare($polaczenie, $sql);
        mysqli_stmt_bind_param($zapytanie, "sssid i", $tytul, $gatunek, $platforma, $rok, $ocena, $id);
        mysqli_stmt_execute($zapytanie);
        mysqli_stmt_close($zapytanie);

        $komunikat = "Zapisano zmiany!";
    } else {
        $komunikat = "Wypelnij poprawnie wszystkie pola!";
    }
}

// Pobieranie gry do edycji
$edytowanaGra = null;

if (isset($_GET['edytuj'])) {
    $id = (int)$_GET['edytuj'];

    $sql = "SELECT * FROM gry WHERE id = ?";
    $zapytanie = mysqli_prepare($polaczenie, $sql);
    mysqli_stmt_bind_param($zapytanie, "i", $id);
    mysqli_stmt_execute($zapytanie);

    $wynikEdycji = mysqli_stmt_get_result($zapytanie);
    $edytowanaGra = mysqli_fetch_assoc($wynikEdycji);

    mysqli_stmt_close($zapytanie);
}

// Wyszukiwanie gier
$szukaj = "";

if (isset($_GET['szukaj'])) {
    $szukaj = trim($_GET['szukaj']);
}

$sql = "SELECT * FROM gry WHERE tytul LIKE ? OR gatunek LIKE ? ORDER BY id DESC";
$zapytanie = mysqli_prepare($polaczenie, $sql);

$szukanaFraza = "%" . $szukaj . "%";
mysqli_stmt_bind_param($zapytanie, "ss", $szukanaFraza, $szukanaFraza);
mysqli_stmt_execute($zapytanie);

$wynik = mysqli_stmt_get_result($zapytanie);

// Przepisanie danych do tablicy
$gry = [];

while ($wiersz = mysqli_fetch_assoc($wynik)) {
    $gry[] = $wiersz;
}

mysqli_stmt_close($zapytanie);

// Zamkniecie polaczenia z baza
mysqli_close($polaczenie);

// Funkcja zabezpieczajaca wyswietlanie tekstu
function bezpiecznyTekst($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog gier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="kontener">

    <header>
        <h1>Katalog gier komputerowych</h1>
        <p>Dodawaj, edytuj i przegladaj swoje ulubione gry</p>
    </header>

    <main>

        <?php if ($komunikat != "") { ?>
            <p class="komunikat"><?php echo bezpiecznyTekst($komunikat); ?></p>
        <?php } ?>

        <section class="formularz">
            <h2><?php echo $edytowanaGra ? "Edytuj gre" : "Dodaj nowa gre"; ?></h2>

            <?php if ($edytowanaGra) { ?>
                <form method="POST" action="index.php">
                    <input type="hidden" name="id" value="<?php echo $edytowanaGra['id']; ?>">

                    <label>Tytul gry:</label>
                    <input type="text" name="tytul" required value="<?php echo bezpiecznyTekst($edytowanaGra['tytul']); ?>">

                    <label>Gatunek:</label>
                    <input type="text" name="gatunek" required value="<?php echo bezpiecznyTekst($edytowanaGra['gatunek']); ?>">

                    <label>Platforma:</label>
                    <input type="text" name="platforma" required value="<?php echo bezpiecznyTekst($edytowanaGra['platforma']); ?>">

                    <label>Rok wydania:</label>
                    <input type="number" name="rok" required value="<?php echo $edytowanaGra['rok_wydania']; ?>">

                    <label>Ocena (0-10):</label>
                    <input type="number" name="ocena" min="0" max="10" step="0.1" required value="<?php echo $edytowanaGra['ocena']; ?>">

                    <button type="submit" name="zapisz">Zapisz zmiany</button>
                    <a class="anuluj" href="index.php">Anuluj</a>
                </form>

            <?php } else { ?>

                <form method="POST" action="index.php">
                    <label>Tytul gry:</label>
                    <input type="text" name="tytul" required>

                    <label>Gatunek:</label>
                    <input type="text" name="gatunek" required>

                    <label>Platforma:</label>
                    <input type="text" name="platforma" required>

                    <label>Rok wydania:</label>
                    <input type="number" name="rok" required>

                    <label>Ocena (0-10):</label>
                    <input type="number" name="ocena" min="0" max="10" step="0.1" required>

                    <button type="submit" name="dodaj">Dodaj gre</button>
                </form>

            <?php } ?>
        </section>

        <section class="lista">
            <h2>Lista gier</h2>

            <form method="GET" action="index.php" class="wyszukiwarka">
                <input type="text" name="szukaj" placeholder="Wpisz tytul lub gatunek..." value="<?php echo bezpiecznyTekst($szukaj); ?>">
                <button type="submit">Szukaj</button>
                <a href="index.php" class="anuluj">Wyczysc</a>
            </form>

            <div class="tabela">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Tytul</th>
                        <th>Gatunek</th>
                        <th>Platforma</th>
                        <th>Rok</th>
                        <th>Ocena</th>
                        <th>Akcje</th>
                    </tr>

                    <?php foreach ($gry as $gra) { ?>
                        <tr>
                            <td><?php echo $gra['id']; ?></td>
                            <td><?php echo bezpiecznyTekst($gra['tytul']); ?></td>
                            <td><?php echo bezpiecznyTekst($gra['gatunek']); ?></td>
                            <td><?php echo bezpiecznyTekst($gra['platforma']); ?></td>
                            <td><?php echo $gra['rok_wydania']; ?></td>
                            <td><?php echo $gra['ocena']; ?>/10</td>
                            <td>
                                <a class="edytuj" href="index.php?edytuj=<?php echo $gra['id']; ?>">Edytuj</a>

                                <form method="POST" action="index.php" class="usun-form">
                                    <input type="hidden" name="id" value="<?php echo $gra['id']; ?>">
                                    <button type="submit" name="usun" class="usun" onclick="return confirm('Czy na pewno usunac gre?')">Usun</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (count($gry) == 0) { ?>
                        <tr>
                            <td colspan="7">Brak gier w bazie danych.</td>
                        </tr>
                    <?php } ?>

                </table>
            </div>
        </section>

    </main>

    <footer>
        <p>Projekt szkolny - Katalog gier komputerowych</p>
    </footer>

</div>

</body>
</html>