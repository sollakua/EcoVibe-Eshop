<?php
// Απαραίτητο για να έχουμε πρόσβαση στο session
session_start();

// 1. ΔΙΑΧΕΙΡΙΣΗ ΓΛΩΣΣΑΣ
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: success.php");
    exit();
}

include 'languages.php';

// Προεπιλογή τα Ελληνικά αν δεν έχει οριστεί γλώσσα
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';
$words = $lang_data[$current_lang];

// Εδώ "καθαρίζουμε" το καλάθι αφού η παραγγελία θεωρείται ότι έγινε
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EcoVibe | <?php echo ($current_lang == 'el') ? 'Επιτυχία Παραγγελίας' : 'Order Success'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; position: relative; min-height: 100vh; }
        .success-card { max-width: 600px; margin: 100px auto; border-radius: 20px; }
        .check-icon { font-size: 80px; color: #198754; }
        
        /* Απόλυτη θέση για την υδρόγειο πάνω δεξιά στη σελίδα */
        .lang-container {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .lang-dropdown .dropdown-toggle::after { display: none; }
        .lang-dropdown .btn-lang { color: #198754; padding: 8px 16px; border-radius: 20px; transition: 0.2s; border: 1px solid rgba(25, 135, 84, 0.4); }
        .lang-dropdown .btn-lang:hover { background: rgba(25, 135, 84, 0.1); }
    </style>
</head>
<body>

    <div class="lang-container">
        <div class="dropdown lang-dropdown">
            <button class="btn btn-link btn-lang text-decoration-none dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-globe fs-5 me-1"></i>
                <span class="text-uppercase small fw-bold"><?php echo $current_lang; ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li>
                    <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="success.php?lang=el">
                        <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="success.php?lang=en">
                        <span class="me-2">🇬🇧</span> English (EN)
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="container">
        <div class="card success-card shadow-lg p-5 text-center border-0">
            <div class="mb-4">
                <span class="check-icon">✔</span>
            </div>
            <h1 class="display-5 fw-bold text-success">
                <?php echo ($current_lang == 'el') ? 'Συγχαρητήρια!' : 'Congratulations!'; ?>
            </h1>
            <p class="lead mb-4">
                <?php echo ($current_lang == 'el') 
                    ? 'Η παραγγελία σας ολοκληρώθηκε με επιτυχία. Θα λάβετε σύντομα email επιβεβαίωσης.' 
                    : 'Your order has been completed successfully. You will receive a confirmation email shortly.'; ?>
            </p>
            <hr>
            <p class="text-muted">
                <?php echo ($current_lang == 'el') 
                    ? 'Ευχαριστούμε που επιλέξατε την <strong>EcoVibe</strong> για τις οικολογικές σας αγορές.' 
                    : 'Thank you for choosing <strong>EcoVibe</strong> for your eco-friendly purchases.'; ?>
            </p>
            <div class="mt-4">
                <a href="index.php" class="btn btn-success btn-lg px-5">
                    <?php echo ($current_lang == 'el') ? 'Επιστροφή στην Αρχική' : 'Back to Home'; ?>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>