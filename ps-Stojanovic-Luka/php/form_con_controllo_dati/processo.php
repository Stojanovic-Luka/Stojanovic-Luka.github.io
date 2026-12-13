<?php
//Costruire una pagina denominata form.php con una adeguato css che permetta di acquisire almeno una decina di dati anagrafici di suo comune.
//al submit i dati devono pervenire al file processo.php che:
//farà un test su metodo e presenza dei dati
//"sanificherà" i dati stessi (approfondire funzione ed uso di htmlspecialchars)
//li mostrerà in sola lettura in un form del tutto analogo a quello di origine
//aggiungerà un pulsante per ritornare al form.php



if ($_SERVER["REQUEST_METHOD"] != "GET") {
    die("Metodo non consentito.");
}

$campi = [
    "nome",
    "cognome",
    "data_nascita",
    "sesso",
    "luogo_nascita",
    "luogo_residenza",
    "via_residenza",
    "email"
];

foreach ($campi as $campo) {
    if (!isset($_GET[$campo]) || trim($_GET[$campo]) === "") {
        die("Errore: il campo " . htmlspecialchars($campo, ENT_QUOTES, 'UTF-8') . " è obbligatorio.");
    }
}


$nome = htmlspecialchars($_GET["nome"], ENT_QUOTES, 'UTF-8');
$cognome = htmlspecialchars($_GET["cognome"], ENT_QUOTES, 'UTF-8');
$data_nascita = htmlspecialchars($_GET["data_nascita"], ENT_QUOTES, 'UTF-8');
$sesso = htmlspecialchars($_GET["sesso"], ENT_QUOTES, 'UTF-8');
$luogo_nascita = htmlspecialchars($_GET["luogo_nascita"], ENT_QUOTES, 'UTF-8');
$luogo_residenza = htmlspecialchars($_GET["luogo_residenza"], ENT_QUOTES, 'UTF-8');
$via_residenza = htmlspecialchars($_GET["via_residenza"], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_GET["email"], ENT_QUOTES, 'UTF-8');

if (!in_array($_GET["sesso"], ["maschio", "femmina"], true)) {
    die("Errore: seleziona un sesso valido.");
}

if (!filter_var($_GET["email"], FILTER_VALIDATE_EMAIL)) {
    die("Errore: indirizzo email non valido.");
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Dati anagrafici</title>

   
</head>

<body>

<div class="contenitore">
    <h1>Dati anagrafici</h1>

    <form>
        <p for="nome">Nome:</p>
        <input type="text" id="nome" value="<?= $nome ?>" readonly>

        <p for="cognome">Cognome:</p>
        <input type="text" id="cognome" value="<?= $cognome ?>" readonly>

        <p for="data_nascita">Data di nascita:</p>
        <input type="date" id="data_nascita"
               value="<?= $data_nascita ?>" readonly>

        <p>Sesso:</p>
        <input type="text" value="<?= ucfirst($sesso) ?>" readonly>

        <p for="luogo_nascita">Luogo di nascita:</p>
        <input type="text" id="luogo_nascita"
               value="<?= $luogo_nascita ?>" readonly>

        <p for="luogo_residenza">Città di residenza:</p>
        <input type="text" id="luogo_residenza"
               value="<?= $luogo_residenza ?>" readonly>

        <p for="via_residenza">Via di residenza:</p>
        <input type="text" id="via_residenza"
               value="<?= $via_residenza ?>" readonly>

        <p for="email">Email:</p>
        <input type="email" id="email" value="<?= $email ?>" readonly>
    </form>
    <p> hai sbagliato un informazione? </p>
    <a href="index.html" class="pulsante">Torna al modulo</a>
</div>

</body>
</html>


