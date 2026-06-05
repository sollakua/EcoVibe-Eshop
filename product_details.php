<?php
include 'config.php';
session_start();

// 1. ΔΙΑΧΕΙΡΙΣΗ ΓΛΩΣΣΑΣ
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    
    // Κρατάμε το ID του προϊόντος στο URL κατά την αλλαγή γλώσσας
    $params = $_GET;
    $params['id'] = isset($_GET['id']) ? (int)$_GET['id'] : 0; // Σιγουρεύουμε ότι κρατάει το σωστό ID
    unset($params['lang']);
    $queryString = http_build_query($params);
    
    header("Location: product_details.php" . ($queryString ? '?' . $queryString : ''));
    exit();
}

include 'languages.php';

// Προεπιλογή τα Ελληνικά αν δεν έχει οριστεί γλώσσα
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';
$words = $lang_data[$current_lang];

// Παίρνουμε το ID από το URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Τραβάμε το συγκεκριμένο προϊόν από τη βάση
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    $error_msg = ($current_lang == 'el') ? "Το προϊόν δεν βρέθηκε!" : "Product not found!";
    die("<div class='container mt-5 alert alert-danger text-center'>$error_msg <br><br><a href='index.php' class='btn btn-danger btn-sm'>Go Back</a></div>");
}

// Δυναμική επιλογή κειμένων βάσει γλώσσας
$display_name = ($current_lang == 'en' && !empty($product['name_en'])) ? $product['name_en'] : $product['name'];
$display_category = ($current_lang == 'en' && !empty($product['category_en'])) ? $product['category_en'] : $product['category'];
$display_description = ($current_lang == 'en' && !empty($product['description_en'])) ? $product['description_en'] : $product['description'];
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($display_name); ?> | EcoVibe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .product-img {
            max-height: 500px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .price-tag {
            font-size: 2rem;
            color: #198754;
            font-weight: bold;
        }
        .category-badge {
            background-color: #e9ecef;
            color: #495057;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
        }
        
        /* Στυλ για το custom dropdown της γλώσσας */
        .lang-dropdown .dropdown-toggle::after { display: none; }
        .lang-dropdown .btn-lang { color: white; padding: 6px 12px; border-radius: 20px; transition: 0.2s; }
        .lang-dropdown .btn-lang:hover { background: rgba(255,255,255,0.15); }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success py-3 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold fs-3" href="index.php"><i class="bi bi-leaf-fill"></i> ECOVIBE</a>
        
        <div class="d-flex align-items-center">
            <div class="dropdown lang-dropdown me-3">
                <button class="btn btn-link btn-lang text-decoration-none dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-globe fs-5 me-1"></i>
                    <span class="text-uppercase small fw-bold"><?php echo $current_lang; ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li>
                        <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="product_details.php?id=<?php echo $product_id; ?>&lang=el">
                            <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="product_details.php?id=<?php echo $product_id; ?>&lang=en">
                            <span class="me-2">🇬🇧</span> English (EN)
                        </a>
                    </li>
                </ul>
            </div>
            
            <a href="index.php" class="btn btn-outline-light btn-sm fw-semibold">
                <?php echo ($current_lang == 'el') ? 'Πίσω στο Κατάστημα' : 'Back to Shop'; ?>
            </a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row g-5 align-items-center">
        <div class="col-md-6">
            <img src="<?php echo $product['image_url']; ?>" class="img-fluid product-img w-100" alt="<?php echo htmlspecialchars($display_name); ?>">
        </div>
        
        <div class="col-md-6">
            <span class="category-badge mb-3 d-inline-block">
                <i class="bi bi-tag-fill me-1"></i><?php echo htmlspecialchars($display_category); ?>
            </span>
            <h1 class="display-4 fw-bold mb-3"><?php echo htmlspecialchars($display_name); ?></h1>
            <p class="price-tag mb-4"><?php echo number_format($product['price'], 2); ?> €</p>
            
            <hr>
            
            <h5 class="fw-bold mt-4"><?php echo ($current_lang == 'el') ? 'Περιγραφή Προϊόντος' : 'Product Description'; ?></h5>
            <p class="text-muted lh-lg" style="font-size: 1.1rem;">
                <?php echo nl2br(htmlspecialchars($display_description)); ?>
            </p>
            
            <div class="d-grid gap-2 d-md-flex mt-5">
                <a href="index.php?buy=<?php echo $product['id']; ?>" class="btn btn-success btn-lg px-5 py-3 fw-bold shadow text-decoration-none text-center">
                    <i class="bi bi-cart-plus me-2"></i><?php echo ($current_lang == 'el') ? 'Προσθήκη στο Καλάθι' : 'Add to Cart'; ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>