<?php
// Εισαγωγή του αρχείου ρυθμίσεων για τη δημιουργία σύνδεσης με τη βάση δεδομένων MySQL
include 'config.php';

// Έναρξη νέας ή επανάκτηση της υπάρχουσας συνεδρίας (session) για τη διατήρηση των δεδομένων του χρήστη και του καλαθιού
session_start();

// 1. ΜΗΧΑΝΙΣΜΟΣ ΔΙΓΛΩΣΣΙΑΣ ΚΑΙ ΔΙΑΤΗΡΗΣΗ ΠΑΡΑΜΕΤΡΩΝ URL
// Έλεγχος αν ο χρήστης αλληλεπίδρασε με την αλλαγή γλώσσας μέσω της μεθόδου GET
if (isset($_GET['lang'])) {
    // Αποθήκευση της νέας επιλογής γλώσσας στη μεταβλητή συνεδρίας $_SESSION
    $_SESSION['lang'] = $_GET['lang'];
    
    // Ανάκτηση όλων των τρεχουσών παραμέτρων του URL
    $params = $_GET;
    
    // Αφαίρεση της παραμέτρου 'lang' από τον πίνακα για την αποφυγή διπλασιασμού της στο URL
    unset($params['lang']); 
    
    // Ανακατασκευή του query string με τις εναπομένουσες παραμέτρους
    $queryString = http_build_query($params);
    
    // Ανακατεύθυνση στην ίδια σελίδα, εφαρμόζοντας τη νέα γλώσσα και διατηρώντας τα φίλτρα του χρήστη
    header("Location: index.php" . ($queryString ? '?' . $queryString : ''));
    
    // Τερματισμός της εκτέλεσης του script
    exit();
}

// 2. ΜΗΧΑΝΙΣΜΟΣ ΚΑΛΑΘΙΟΥ 
// Έλεγχος αν ο χρήστης πάτησε το κουμπί "Αγορά" για κάποιο προϊόν
if (isset($_GET['buy'])) {
    // Αν δεν υφίσταται ήδη πίνακας καλαθιού στη συνεδρία, τον αρχικοποιούμε ως κενό array
    if (!isset($_SESSION['cart'])) { 
        $_SESSION['cart'] = []; 
    }
    
    // Μετατροπή του ID του προϊόντος σε ασφαλή ακέραιο (integer) και εισαγωγή του στο array του καλαθιού
    $_SESSION['cart'][] = intval($_GET['buy']);
    
    // Ανακατεύθυνση στην αρχική σελίδα για την εκκαθάριση της παραμέτρου GET από το URL και αποφυγή διπλοεγγραφής με F5
    header("Location: index.php");
    
    exit();
}

// Εισαγωγή του αρχείου τοπικοποίησης που περιέχει τους πίνακες μεταφράσεων (Ελληνικά / Αγγλικά)
include 'languages.php';

// Καθορισμός της τρέχουσας ενεργής γλώσσας με προεπιλογή τα Ελληνικά ('el')
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';

// Φόρτωση των αντίστοιχων λεκτικών από τον πίνακα $lang_data βάσει της επιλεγμένης γλώσσας
$words = $lang_data[$current_lang];

// 3. ΔΥΝΑΜΙΚΗ ΚΑΙ ΔΙΓΛΩΣΣΗ ΛΟΓΙΚΗ ΑΝΑΖΗΤΗΣΗΣ ΠΡΟΪΟΝΤΩΝ
// Έλεγχος αν υπάρχει όρος αναζήτησης και εξυγίανσή του (sanitization) για την αποφυγή κακόβουλης εισαγωγής
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Αρχικό ερώτημα SQL για την επιλογή όλων των προϊόντων από τη βάση δεδομένων
$query = "SELECT * FROM products";

// Εάν ο χρήστης έχει πληκτρολογήσει κάποιον όρο αναζήτησης, επεκτείνουμε δυναμικά το ερώτημα SQL με την εντολή WHERE
if (!empty($search)) {
    // Χρήση της εντολής LIKE προκειμένου η αναζήτηση να πραγματοποιείται ταυτόχρονα στα Ελληνικά και στα Αγγλικά πεδία (Όνομα & Κατηγορία)
    $query .= " WHERE name LIKE '%$search%' 
               OR category LIKE '%$search%' 
               OR name_en LIKE '%$search%' 
               OR category_en LIKE '%$search%'";
}
$res = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EcoVibe | Sustainable Living</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .card { border-radius: 15px; overflow: hidden; transition: 0.3s; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .navbar-brand { font-weight: bold; color: #fff !important; }
        .card-img-top { height: 250px; object-fit: cover; cursor: pointer; }
        .product-link { text-decoration: none; color: inherit; }
        .product-link:hover { color: #198754; }
        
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
                            <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="index.php?lang=el<?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>">
                                <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="index.php?lang=en<?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>">
                                <span class="me-2">🇬🇧</span> English (EN)
                            </a>
                        </li>
                    </ul>
                </div>

                <?php if(isset($_SESSION['user_name'])): ?>
                    <span class="me-3 small d-none d-md-inline"><?php echo $words['welcome']; ?>, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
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

    <header class="bg-light py-5 text-center border-bottom mb-4 shadow-sm">
        <h1 class="display-3 fw-bold text-success">EcoVibe Inc.</h1>
        <p class="lead text-secondary"><?php echo $words['footer_text']; ?></p>
        <div class="container mt-4">
            <form action="index.php" method="GET" class="d-flex justify-content-center">
                <div class="input-group w-50">
                    <input type="text" name="search" class="form-control form-control-lg border-success" placeholder="<?php echo $words['search_placeholder']; ?>" value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-success px-4"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row">
            <?php while($p = $res->fetch_assoc()): ?>
                <?php 
                    // Δυναμικός έλεγχος γλώσσας για κάθε προϊόν ξεχωριστά
                    $p_name = ($current_lang == 'en' && !empty($p['name_en'])) ? $p['name_en'] : $p['name'];
                    $p_category = ($current_lang == 'en' && !empty($p['category_en'])) ? $p['category_en'] : $p['category'];
                    $p_description = ($current_lang == 'en' && !empty($p['description_en'])) ? $p['description_en'] : $p['description'];
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <a href="product_details.php?id=<?php echo $p['id']; ?>">
                            <img src="<?php echo $p['image_url']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p_name); ?>">
                        </a>
                        
                        <div class="card-body text-center">
                            <span class="badge bg-light text-success border border-success mb-2"><?php echo htmlspecialchars($p_category); ?></span>
                            
                            <h5>
                                <a href="product_details.php?id=<?php echo $p['id']; ?>" class="product-link fw-bold">
                                    <?php echo htmlspecialchars($p_name); ?>
                                </a>
                            </h5>
                            
                            <p class="small text-muted text-truncate"><?php echo htmlspecialchars($p_description); ?></p>
                            <h4 class="fw-bold text-success mt-3"><?php echo number_format($p['price'], 2); ?>€</h4>
                            
                            <div class="d-grid gap-2 mt-3">
                                <a href="index.php?buy=<?php echo $p['id']; ?>" class="btn btn-success">
                                    <i class="bi bi-cart-plus"></i> <?php echo $words['buy_btn']; ?>
                                </a>
                                <a href="product_details.php?id=<?php echo $p['id']; ?>" class="btn btn-link btn-sm text-decoration-none text-muted"><?php echo $words['details_btn']; ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>