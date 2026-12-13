<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Dati anagrafici</title>
    <?php
  
    $form_inviato = isset($_GET["nome"]) && trim($_GET["nome"]) !== "";

    
    $nome = $cognome = $email  = $via_residenza = $numtel = $numcarta = $password = $confpassword = "";

    
    if ($form_inviato) {
        $campi = ["nome", "cognome", "email", "via_residenza", "numtel", "numcarta", "password", "confpassword"];

        foreach ($campi as $campo) {
            if (!isset($_GET[$campo]) || trim($_GET[$campo]) === "") {
                die("Errore: il campo " . htmlspecialchars($campo, ENT_QUOTES, 'UTF-8') . " è obbligatorio.");
            }
        }

        $nome = htmlspecialchars($_GET["nome"], ENT_QUOTES, 'UTF-8');
        $cognome = htmlspecialchars($_GET["cognome"], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($_GET["email"], ENT_QUOTES, 'UTF-8');
        $via_residenza = htmlspecialchars($_GET["via_residenza"], ENT_QUOTES, 'UTF-8');
        $numtel = htmlspecialchars($_GET["numtel"], ENT_QUOTES, 'UTF-8');
        $numcarta = htmlspecialchars($_GET["numcarta"], ENT_QUOTES, 'UTF-8');
        $password = htmlspecialchars($_GET["password"], ENT_QUOTES, 'UTF-8');
        $confpassword = htmlspecialchars($_GET["confpassword"], ENT_QUOTES, 'UTF-8');

        if ($password !== $confpassword) {
            die("Errore: le password non corrispondono.");
        }

        if (preg_match('/^(?=.*\d)(?=.*[^a-zA-Z0-9]).+$/', $password)) {
            
        }else {
            die("Errore: la password deve contenere almeno un numero e un carattere speciale.");
        }

        if (!preg_match("/^[0-9]{2,20}$/", $_GET["numtel"])) {
            die("Errore: il numero di telefono deve contenere da 2 a 20 cifre.");
        }

        if (!preg_match("/^[0-9]{16}$/", $_GET["numcarta"])) {
            die("Errore: il numero di carta di credito deve contenere esattamente 16 cifre.");
        }

        if (!filter_var($_GET["email"], FILTER_VALIDATE_EMAIL)) {
            die("Errore: indirizzo email non valido.");
        }
    }
    $password = password_hash($password, PASSWORD_DEFAULT);
    $confpassword = password_hash($confpassword, PASSWORD_DEFAULT);
    ?>
    <style>
        body { background-color: #dad0d0; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .contenitore { box-sizing: border-box; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; width: 400px; padding: 20px; margin: 50px auto; background-color: rgb(130, 164, 194); }
        h1 { font-weight: bold; font-size: 20px; margin-bottom: 20px; margin-top: 0; color: #333; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="date"], input[type="email"], select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; background-color: #fff; color: #000; transition: background-color 0.3s ease; font-family: Arial, sans-serif; font-size: 14px; }
        input[type="password"] { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; background-color: #fff; color: #000; transition: background-color 0.3s ease; font-family: Arial, sans-serif; font-size: 14px; }
        input[type="tel"] { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; background-color: #fff; color: #000; transition: background-color 0.3s ease; font-family: Arial, sans-serif; font-size: 14px; }
        input[readonly], select[disabled] { background-color: #eee; color: #555; }
        
        .avviso-errore { margin-top: 20px; font-style: italic; text-align: center; color: #333; }
        .pulsante, button.pulsante { display: block; text-align: center; box-sizing: border-box; margin-top: 10px; width: 100%; padding: 10px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; font-size: 16px; font-weight: bold; border: none; cursor: pointer; }
        .pulsante:hover { background-color: #45a049; }
        button.pulsante { background-color: #315b7d; }
        button.pulsante:hover { background-color: #244661; }
        #btn-salva { background-color: #ff9800; display: none; }
        #btn-salva:hover { background-color: #e68a00; }
    </style>
</head>
<body>
    <div class="contenitore">
        
        <?php if (!$form_inviato): ?>
            
            <h1>Inserimento Dati Anagrafici</h1>
            <form action="" method="GET">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>

                <label for="cognome">Cognome:</label>
                <input type="text" id="cognome" name="cognome" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="via_residenza">Via di residenza:</label>
                <input type="text" id="via_residenza" name="via_residenza" required>

                <label for="numtel">Numero di telefono:</label>
                <input type="tel" id="numtel" name="numtel" required>

                <label for="numcarta">Numero di carta di credito:</label>
                <input type="text" id="numcarta" name="numcarta" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                
                <label for="confpassword">Conferma Password:</label>
                <input type="password" id="confpassword" name="confpassword" required>


                <button type="submit" class="pulsante">Invia Dati</button>
            </form>

        <?php else: ?>
            
            <h1>Riepilogo Dati Anagrafici</h1>
            <form id="form-riepilogo" action="" method="GET">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?= $nome ?>" readonly required>

                <label for="cognome">Cognome:</label>
                <input type="text" id="cognome" name="cognome" value="<?= $cognome ?>" readonly required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= $email ?>" readonly required>

                
                <label for="via_residenza">Via di residenza:</label>
                <input type="text" id="via_residenza" name="via_residenza" value="<?= $via_residenza ?>" readonly required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= $email ?>" readonly required>

                <label for="via_residenza">Via di residenza:</label>
                <input type="text" id="via_residenza" name="via_residenza" value="<?= $via_residenza ?>" readonly required>

                <label for="numtel">Numero di telefono:</label>
                <input type="tel" id="numtel" name="numtel" value="<?= $numtel ?>" readonly required>
                
                <label for="numcarta">Numero di carta di credito:</label>
                <input type="text" id="numcarta" name="numcarta" value="<?= $numcarta ?>" readonly required>

                //password criptata
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" value="<?= $password ?>" readonly required>

                <button type="submit" id="btn-salva" class="pulsante">Salva modifiche</button>
            </form>
            
            <p class="avviso-errore">Hai sbagliato un'informazione?</p>
            <button type="button" id="btn-sblocca" class="pulsante">Sblocca dati</button>
            <a href="?" class="pulsante" style="background-color: #777;">Torna al modulo vuoto</a>
        <?php endif; ?>

    </div>
    <script src="sblocco_dati.js"></script>
</body>
</html>
