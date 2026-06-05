<?php
// Εισαγωγή του αρχείου ρυθμίσεων για τη δημιουργία σύνδεσης με τη βάση δεδομένων MySQL
include 'config.php';

// Έναρξη νέας ή επανάκτηση της υπάρχουσας συνεδρίας (session) για τη διαχείριση και ανάκτηση του καλάθιου αγορών
session_start();

// 1. ΜΗΧΑΝΙΣΜΟΣ ΔΙΓΛΩΣΣΙΑΣ ΚΑΙ ΔΙΑΤΗΡΗΣΗ ΠΑΡΑΜΕΤΡΩΝ URL
// Έλεγχος αν ο χρήστης ζήτησε αλλαγή γλώσσας μέσω της παραμέτρου 'lang' στο URL (μέθοδος GET)
if (isset($_GET['lang'])) {
    // Αποθήκευση της νέας επιλογής γλώσσας στη μεταβλητή συνεδρίας $_SESSION
    $_SESSION['lang'] = $_GET['lang'];
    
    // Ανάκτηση όλων των τρεχουσών παραμέτρων του URL για να μη χαθούν κατά την ανακατεύθυνση
    $params = $_GET;
    
    // Αφαίρεση της παραμέτρου 'lang' από τον πίνακα για την αποφυγή διπλασιασμού της στο URL
    unset($params['lang']);
    
    // Ανακατασκευή του query string με τις εναπομένουσες παραμέτρους 
    $queryString = http_build_query($params);
    
    // Ανακατεύθυνση στη σελίδα checkout, εφαρμόζοντας τη νέα γλώσσα και διατηρώντας τα υπόλοιπα δεδομένα στο URL
    header("Location: checkout.php" . ($queryString ? '?' . $queryString : ''));
    exit();
}

// Συμπερίληψη του αρχείου τοπικοποίησης που περιέχει τους πίνακες μεταφράσεων (Ελληνικά / Αγγλικά)
include 'languages.php';

// Καθορισμός της τρέχουσας ενεργής γλώσσας με προεπιλογή τα Ελληνικά ('el') αν δεν έχει οριστεί session
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';

// Φόρτωση των αντίστοιχων λεκτικών από τον πίνακα $lang_data βάσει της ενεργής γλώσσας
$words = $lang_data[$current_lang];

// 2. ΜΗΧΑΝΙΣΜΟΣ ΑΦΑΙΡΕΣΗΣ ΠΡΟΪΟΝΤΟΣ ΑΠΟ ΤΟ ΚΑΛΑΘΙ
// Έλεγχος αν έχει σταλεί αίτημα διαγραφής κάποιου προϊόντος μέσω της παραμέτρου 'remove' στο URL
if (isset($_GET['remove'])) {
    // Αναζήτηση του ID του προϊόντος μέσα στον πίνακα του καλαθιού στη συνεδρία
    $key = array_search(intval($_GET['remove']), $_SESSION['cart']);
    
    // Εάν το προϊόν εντοπιστεί επιτυχώς
    if ($key !== false) { 
        // Αφαίρεση του συγκεκριμένου στοιχείου από τον πίνακα συνεδρίας
        unset($_SESSION['cart'][$key]); 
        
        // Αναδιοργάνωση των δεικτών (re-indexing) του πίνακα για να μην υπάρχουν κενά (gaps) στα keys μετά το unset
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }
    // Ανακατεύθυνση στη σελίδα checkout για την ανανέωση της οπτικής κατάστασης του καλαθιού
    header("Location: checkout.php"); 
    exit();
}

// 3. ΑΝΑΚΤΗΣΗ ΠΡΟΪΟΝΤΩΝ ΚΑΛΑΘΙΟΥ ΚΑΙ ΥΠΟΛΟΓΙΣΜΟΣ ΣΥΝΟΛΙΚΟΥ ΚΟΣΤΟΥΣ
// Αρχικοποίηση πίνακα για τα αντικείμενα του καλαθιού και της μεταβλητής για το τελικό χρηματικό σύνολο
$cart_items = []; $total = 0;

// Έλεγχος αν υφίσταται ο πίνακας καλαθιού στη συνεδρία και αν αυτός περιέχει προϊόντα
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    
    // Μετατροπή των ID του καλαθιού σε ασφαλείς ακέραιους και συνένωσή τους σε string χωρισμένο με κόμματα
    $ids = implode(',', array_map('intval', $_SESSION['cart']));
    
    // Εκτέλεση ερωτήματος SQL για την άντληση των στοιχείων μόνο των προϊόντων που βρίσκονται στο καλάθι (χρήση της εντολής IN)
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    
    // Δομή επανάληψης (while loop) για την επεξεργασία κάθε προϊόντος που επέστρεψε η βάση δεδομένων
    while ($row = $result->fetch_assoc()) {
        
        // Υπολογισμός του πόσες φορές εμφανίζεται το ID του τρέχοντος προϊόντος μέσα στο καλάθι (εύρεση ποσότητας)
        $count = count(array_keys($_SESSION['cart'], $row['id']));
        
        // Επανάληψη (for loop) βάσει της ποσότητας του προϊόντος, προκειμένου να καταχωρηθεί σωστά στο καλάθι
        for ($i=0; $i<$count; $i++) { 
            // Εισαγωγή των στοιχείων του προϊόντος στον τελικό πίνακα cart_items που θα διαβάσει η HTML
            $cart_items[] = $row; 
            
            // Προσταυξητική προσθήκη της τιμής του προϊόντος στο γενικό σύνολο της παραγγελίας
            $total += $row['price']; 
        }
    }
}
?>
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EcoVibe | Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* Στυλ για το custom dropdown της γλώσσας */
        .lang-dropdown .dropdown-toggle::after { display: none; }
        .lang-dropdown .btn-lang { color: #198754; padding: 6px 12px; border-radius: 20px; transition: 0.2s; border: 1px solid #198754; }
        .lang-dropdown .btn-lang:hover { background: rgba(25, 135, 84, 0.1); }
    </style>
</head>
<body class="bg-light p-5">
    <div class="container card shadow p-4 mb-5" style="max-width: 800px;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-success m-0 fw-bold">
                <i class="bi bi-cart3"></i> <?php echo ($current_lang == 'el') ? 'Το Καλάθι σας' : 'Your Cart'; ?>
            </h2>
            
            <div class="dropdown lang-dropdown">
                <button class="btn btn-link btn-lang text-decoration-none dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-globe fs-5 me-1"></i>
                    <span class="text-uppercase small fw-bold"><?php echo $current_lang; ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li>
                        <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="checkout.php?lang=el">
                            <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="checkout.php?lang=en">
                            <span class="me-2">🇬🇧</span> English (EN)
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <?php if(empty($cart_items)): ?>
            <p class="text-muted fs-5">
                <?php echo ($current_lang == 'el') ? 'Το καλάθι σας είναι άδειο.' : 'Your cart is empty.'; ?> 
                <a href="index.php" class="text-success fw-bold text-decoration-none ms-1">
                    <?php echo ($current_lang == 'el') ? 'Πίσω στις αγορές' : 'Back to shopping'; ?> →
                </a>
            </p>
        <?php else: ?>
            <table class="table align-middle">
                <thead>
                    <tr class="table-light">
                        <th><?php echo ($current_lang == 'el') ? 'Προϊόν' : 'Product'; ?></th>
                        <th><?php echo ($current_lang == 'el') ? 'Τιμή' : 'Price'; ?></th>
                        <th class="text-center" style="width: 10%;"><?php echo ($current_lang == 'el') ? 'Αφαίρεση' : 'Remove'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo $item['name']; ?></td>
                            <td><?php echo number_format($item['price'], 2); ?>€</td>
                            <td class="text-center">
                                <a href="checkout.php?remove=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger border-0" title="Remove">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-light fw-bold fs-5">
                        <td><?php echo ($current_lang == 'el') ? 'Σύνολο:' : 'Total:'; ?></td>
                        <td Skinner colspan="2"><?php echo number_format($total, 2); ?>€</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="d-flex gap-3 mt-4">
                <a href="index.php" class="btn btn-outline-secondary px-4 py-2 fw-semibold">
                    ← <?php echo ($current_lang == 'el') ? 'Συνέχεια Αγορών' : 'Continue Shopping'; ?>
                </a>
                <a href="success.php" class="btn btn-success flex-grow-1 py-2 fw-bold fs-5 shadow-sm">
                    <?php echo ($current_lang == 'el') ? 'Ολοκλήρωση Παραγγελίας' : 'Checkout Order'; ?>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>