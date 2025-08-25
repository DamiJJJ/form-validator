<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularz Kontaktowy</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background-color: white; padding: 2em; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .form-group { margin-bottom: 1em; }
        label { display: block; margin-bottom: 0.5em; }
        input, textarea { width: 100%; padding: 0.8em; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 0.8em 1.5em; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .error { color: red; margin-bottom: 1em; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Skontaktuj się z nami</h2>
        <?php 
            if (isset($_GET['status']) && $_GET['status'] == 'success') {
                echo '<p style="color: green;">Wiadomość została wysłana pomyślnie!</p>';
            } elseif (isset($_GET['status']) && $_GET['status'] == 'error') {
                echo '<p class="error">Wystąpił błąd. Spróbuj ponownie.</p>';
            }
        ?>

        <form id="contactForm" action="process_form.php" method="POST">
            <div class="form-group">
                <label for="name">Imię:</label>
                <input type="text" id="name" name="name">
            </div>
            <div class="form-group">
                <label for="email">Adres E-mail:</label>
                <input type="email" id="email" name="email">
            </div>
            <div class="form-group">
                <label for="message">Wiadomość:</label>
                <textarea id="message" name="message" rows="5"></textarea>
            </div>
            <button type="submit">Wyślij</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('contactForm');
        form.addEventListener('submit', function(event) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            
            if (name === '' || email === '' || message === '') {
                event.preventDefault(); //Stop sending form
                alert('Wszystkie pola muszą być wypełnione!');
            }
        });
    </script>
</body>
</html>