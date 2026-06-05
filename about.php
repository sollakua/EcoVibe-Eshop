<?php
include 'config.php';
session_start();

// Αν ο χρήστης πάτησε αλλαγή γλώσσας
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    
    // Κρατάμε τις υπάρχουσες παραμέτρους αν υπάρχουν
    $params = $_GET;
    unset($params['lang']);
    $queryString = http_build_query($params);
    
    header("Location: about.php" . ($queryString ? '?' . $queryString : ''));
    exit();
}

// Λογική για το καλάθι (διατήρηση ακριβώς της ίδιας λειτουργικότητας)
if (isset($_GET['buy'])) {
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    $_SESSION['cart'][] = intval($_GET['buy']);
    header("Location: about.php");
    exit();
}
include 'languages.php';

// Προεπιλογή τα Ελληνικά
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';
$words = $lang_data[$current_lang];
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EcoVibe | About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .navbar-brand { font-weight: bold; color: #fff !important; }
        
        /* Στυλ αποκλειστικά για το περιεχόμενο του About Us */
        .about-card {
            border-radius: 15px;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 40px;
            margin-top: 20px;
        }
        .about-section-box {
            margin-bottom: 35px;
            border-left: 4px solid #198754; /* Bootstrap Success Πράσινο */
            padding-left: 20px;
        }
        .about-section-box h2 {
            color: #198754;
            font-size: 1.6rem;
            font-weight: bold;
            margin-top: 0;
        }
        .about-section-box p {
            line-height: 1.7;
            font-size: 1.1rem;
            color: #555;
            text-align: justify;
            white-space: pre-line; /* Διατηρεί τις αλλαγές παραγράφων */
        }

        /* Στυλ για το custom dropdown της γλώσσας */
        .lang-dropdown .dropdown-toggle::after { display: none; }
        .lang-dropdown .btn-lang { color: white; padding: 6px 12px; border-radius: 20px; transition: 0.2s; }
        .lang-dropdown .btn-lang:hover { background: rgba(255,255,255,0.15); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow sticky-top">
        <div class="container">
            <a class="navbar-brand fs-3" href="index.php"><i class="bi bi-leaf-fill"></i> ECOVIBE</a>
            
            <div class="ms-auto d-flex align-items-center text-white">
                
                <div class="dropdown lang-dropdown me-3">
                    <button class="btn btn-link btn-lang text-decoration-none dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-globe fs-5 me-1"></i>
                        <span class="text-uppercase small fw-bold"><?php echo $current_lang; ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li>
                            <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="about.php?lang=el">
                                <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="about.php?lang=en">
                                <span class="me-2">🇬🇧</span> English (EN)
                            </a>
                        </li>
                    </ul>
                </div>

                <?php if(isset($_SESSION['user_name'])): ?>
                    <span class="me-3 small d-none d-md-inline"><?php echo $words['welcome']; ?>, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <a href="admin.php" class="btn btn-sm btn-warning me-2 fw-bold">Admin</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-sm btn-outline-light me-3">Logout</a>
                <?php else: ?>
                    <a href="signin.php" class="btn btn-sm btn-outline-light me-3">Login</a>
                <?php endif; ?>

                <a href="checkout.php" class="text-white text-decoration-none fs-5 position-relative">
                    <i class="bi bi-cart3"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6em;">
                        <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                    </span>
                </a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="about-card">
            
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-success"><?php echo isset($words['about_title']) ? $words['about_title'] : 'Η Φιλοσοφία της EcoVibe'; ?></h2>
                <p class="lead text-muted"><?php echo isset($words['about_subtitle']) ? $words['about_subtitle'] : 'Μαζί δημιουργούμε έναν πιο πράσινο και βιώσιμο πλανήτη.'; ?></p>
            </div>

            <div class="about-section-box">
                <h2><?php echo isset($words['about_history_title']) ? $words['about_history_title'] : 'Το Ξεκίνημά μας'; ?></h2>
                <p>
                    <?php 
                    echo isset($words['about_history_text']) 
                        ? $words['about_history_text'] 
                        : 'Η EcoVibe ξεκίνησε ως μια μικρή ιδέα από μια ομάδα ανθρώπων που αγαπούν το περιβάλλον και πίστεψαν ότι η αλλαγή ξεκινά από τις καθημερινές μας επιλογές. Σε έναν κόσμο όπου τα πλαστικά μιας χρήσης και η υπερκατανάλωση κυριαρχούν, αποφασίσαμε να δημιουργήσουμε μια εναλλακτική πρόταση ζωής — πιο συνειδητή, πιο υπεύθυνη και πιο βιώσιμη.

                        Στόχος μας είναι να προσφέρουμε προϊόντα που συνδυάζουν λειτουργικότητα, αισθητική και οικολογική συνείδηση. Κάθε αντικείμενο που επιλέγουμε να διαθέσουμε έχει σχεδιαστεί με σεβασμό προς τη φύση, χρησιμοποιώντας φιλικά προς το περιβάλλον υλικά και υπεύθυνες μεθόδους παραγωγής.

                        Για εμάς, η βιωσιμότητα δεν είναι μόδα — είναι στάση ζωής. Πιστεύουμε ότι μικρές αλλαγές, όταν γίνονται από πολλούς ανθρώπους, μπορούν να φέρουν μεγάλα αποτελέσματα. Η EcoVibe δεν είναι απλώς ένα brand· είναι μια κοινότητα ανθρώπων που θέλουν να ζουν καλύτερα, χωρίς να επιβαρύνουν τον πλανήτη.

                        Μαζί, χτίζουμε ένα μέλλον όπου η ποιότητα ζωής συμβαδίζει με τον σεβασμό προς το περιβάλλον και τις επόμενες γενιές.'; 
                    ?>
                </p>
            </div>
        </div>
    </div>

<footer class="bg-success text-white shadow-lg mt-5">
    <div class="container">
        <div class="row pt-5">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-white border-bottom border-white pb-2 inline-block">ECOVIBE Inc.</h5>
                <p class="small"><?php echo $words['footer_text']; ?></p>
                <div class="mt-3">
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-twitter"></i></a>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <h5 class="fw-bold text-white border-bottom border-white pb-2"><?php echo ($current_lang == 'el') ? 'Πλοήγηση' : 'Navigation'; ?></h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white-50 text-decoration-none footer-link"><?php echo ($current_lang == 'el') ? 'Αρχική' : 'Home'; ?></a></li>
                    <li><a href="checkout.php" class="text-white-50 text-decoration-none footer-link"><?php echo $words['cart']; ?></a></li>
                    <li><a href="admin.php" class="text-white-50 text-decoration-none footer-link">Admin</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-white border-bottom border-white pb-2"><?php echo ($current_lang == 'el') ? 'Επικοινωνία' : 'Contact'; ?></h5>
                <ul class="list-unstyled small">
                    <li>📍 <?php echo ($current_lang == 'el') ? 'Αθήνα, Ελλάδα' : 'Athens, Greece'; ?></li>
                    <li>📧 support@ecovibe.gr</li>
                    <li>📞 +30 210 1234567</li>
                </ul>
            </div>

            <div class="col-md-3 mb-4 text-center">
                <h5 class="fw-bold text-white border-bottom border-white pb-2">Newsletter</h5>
                <p class="small text-white-50"><?php echo ($current_lang == 'el') ? 'Εγγραφείτε για νέα προϊόντα.' : 'Subscribe for new products.'; ?></p>
                <div class="input-group mb-3">
                    <input type="text" class="form-control form-control-sm border-0" placeholder="Email">
                    <button class="btn btn-dark btn-sm fw-bold">OK</button>
                </div>
            </div>
        </div>

        <hr class="bg-white">

        <div class="row pb-4">
            <div class="col-md-6 text-center text-md-start small">
                &copy; 2026 EcoVibe Sustainable Living.
            </div>
            <div class="col-md-6 text-center text-md-end small">
                Built with PHP & Bootstrap 5
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-link {
        transition: 0.3s;
    }
    .footer-link:hover {
        color: #ffffff !important;
        padding-left: 5px;
    }
    footer {
        border-top: 5px solid #146c43;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>