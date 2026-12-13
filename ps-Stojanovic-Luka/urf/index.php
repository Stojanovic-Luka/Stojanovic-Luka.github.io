<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modulo di registrazione</title>
    <style>
        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
        }

        .form-card {
            max-width: 520px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .required {
            color: red;
        }

        .fields {
            display: grid;
            grid-template-columns: 1fr ;
            gap: 12px;
        }

        .field-wide {
            grid-column: 1 / -1;
        }

        input {
            box-sizing: border-box;
            width: 100%;
            padding: 8px;
        }

        button {
            margin-top: 16px;
        }

        @media (max-width: 480px) {
            .fields {
                grid-template-columns: 1fr;
            }

            .field-wide {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>
    <main class="form-card">
        <h1>User Registration Form</h1>
        <p class="intro"><span class="required">*</span> required field</p>

        <form id="registration-form">
            <div class="fields">
                <div class="field">
                    <label for="nome">Name:  <span class="required">*</span></label>
                    <input id="nome" name="nome" type="text" autocomplete="given-name" required>
                </div>
                <div class="field">
                    <label for="cognome">Last name:   <span class="required">*</span></label>
                    <input id="cognome" name="cognome" type="text" autocomplete="family-name" required>
                </div>
                <div class="field field-wide">
                    <label for="email">E-mail:  <span class="required">*</span></label>
                    <input id="email" name="email" type="email" autocomplete="email" required>
                </div>
                <div class="field field-wide">
                    <label for="indirizzo">Address:</label>
                    <input id="indirizzo" name="indirizzo" type="text" autocomplete="street-address" required>
                </div>
                <div class="field">
                    <label for="telefono">Phone</label>
                    <input id="telefono" name="telefono" type="tel" autocomplete="tel" required>
                </div>
                <div class="field">
                    <label for="carta">Credit card number:</label>
                    <input id="carta" name="carta" type="text" inputmode="numeric" autocomplete="cc-number" required>
                </div>
                <div class="field">
                    <label for="password">Password:  <span class="required">*</span></label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="field">
                    <label for="conferma-password">password Confirmation:    <span class="required">*</span></label>
                    <input id="conferma-password" name="conferma-password" type="password" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="checkbox-field">
    <input type="checkbox" id="termini" name="termini" required>
    <label for="termini">
        Privacy
        <span class="required">*</span>
    </label>
</div>
            </div>
            <button type="submit">Submit</button>
            
        </form>
    </main>

<?php



?>
</body>
</html>
