<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contn act</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Conact Us</h1>
        <p>leave a message</p>

        <form action="send.php" method="POST" id="contactForm">
            <div class="form-group">
                <input type="text" name="name" placeholder="name" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="email" required>
            </div>
            <div class="form-group">
                <input type="text" name="subject" placeholder="subject" required>
            </div>
            <div class="form-group">
                <textarea name="message" rows="6" placeholder="message..." required></textarea>
            </div>
            <button type="submit" name="submit">Send</button>
        </form>
    </div>

    <script>
        <?php if (isset($_GET['status'])): ?>
            alert("<?= $_GET['status'] === 'success' ? 'sended' : 'Error' ?>");
        <?php endif; ?>
    </script>
</body>
</html>