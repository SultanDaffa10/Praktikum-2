<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pemesanan Barang</title>
    <link rel="stylesheet" href="assets/css/output.css">
</head>
<body>
    <header>
        <nav>
            <a href="#">Home</a>
            <a href="#">Register</a>
            <a href="#">Policy</a>
            <a href="#">About</a>
        </nav>
    </header>

    <main>
        <h2>Hasil Form Pemesanan Barang</h2>
        <div class="form-group">
            <label>Title:</label>
            <p><?= htmlspecialchars($_POST['title']) ?></p>
        </div>

        <div class="form-group">
            <label>Description:</label>
            <p><?= htmlspecialchars($_POST['description']) ?></p>
        </div>

        <div class="form-group">
            <label>Year:</label>
            <p><?= htmlspecialchars($_POST['year']) ?></p>
        </div>

        <div class="form-group">
            <label>Model:</label>
            <p><?= htmlspecialchars($_POST['model']) ?></p>
        </div>

        <div class="form-group">
            <label>Condition:</label>
            <p><?= htmlspecialchars($_POST['condition']) ?></p>
        </div>

        <div class="form-group">
            <label>Bank:</label>
            <p><?= htmlspecialchars($_POST['bank']) ?></p>
        </div>

        <div class="form-group">
            <label>Account Holder:</label>
            <p><?= htmlspecialchars($_POST['account_holder']) ?></p>
        </div>

        <div class="form-group">
            <label>Account Number:</label>
            <p><?= htmlspecialchars($_POST['account_number']) ?></p>
        </div>

        <div class="form-group">
            <label>Send to Mobile:</label>
            <p><?= htmlspecialchars($_POST['mobile']) ?></p>
        </div>

        <div class="form-group">
            <label>Send to Email:</label>
            <p><?= htmlspecialchars($_POST['email']) ?></p>
        </div>

        <div class="form-group">
            <a href="form_pemesanan.html"><button type="button">Back to Form</button></a>
        </div>
    </main>
</body>
</html>