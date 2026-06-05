<?php
include 'config.php';
session_start();

// 1. ΕΛΕΓΧΟΣ ΠΡΟΣΒΑΣΗΣ
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php"); 
    exit();
}

// 2. ΔΙΑΧΕΙΡΙΣΗ ΓΛΩΣΣΑΣ
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    
    // Κρατάμε τυχόν άλλες παραμέτρους URL (π.χ. μηνύματα) αν υπάρχουν
    $params = $_GET;
    unset($params['lang']);
    $queryString = http_build_query($params);
    
    header("Location: admin.php" . ($queryString ? '?' . $queryString : ''));
    exit();
}

include 'languages.php';

// Προεπιλογή τα Ελληνικά αν δεν έχει οριστεί γλώσσα
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';
$words = $lang_data[$current_lang];

$msg = "";

// 3. ΛΟΓΙΚΗ ΔΙΑΓΡΑΦΗΣ
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $id");
    $msg = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>Το προϊόν διαγράφηκε επιτυχώς!</div>";
}

// 4. ΛΟΓΙΚΗ ΠΡΟΣΘΗΚΗΣ
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09';

    $stmt = $conn->prepare("INSERT INTO products (name, price, category, description, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $name, $price, $category, $description, $image_url);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Το προϊόν προστέθηκε με επιτυχία!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Σφάλμα κατά την προσθήκη: " . $conn->error . "</div>";
    }
    $stmt->close();
}

// 5. ΛΟΓΙΚΗ ΕΠΕΞΕΡΓΑΣΙΑΣ (UPDATE)
if (isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09';

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, category=?, description=?, image_url=? WHERE id=?");
    $stmt->bind_param("sdsssi", $name, $price, $category, $description, $image_url, $id);
    
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-info alert-dismissible fade show' role='alert'>Το προϊόν ενημερώθηκε επιτυχώς!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Σφάλμα κατά την ενημέρωση: " . $conn->error . "</div>";
    }
    $stmt->close();
}

// Παίρνουμε όλα τα προϊόντα για τη λίστα
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EcoVibe | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .navbar { background-color: #198754 !important; }
        .section-card { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 30px; }
        .form-control-sm, .form-select-sm { font-size: 0.85rem; }
        
        /* Στυλ για το custom dropdown της γλώσσας */
        .lang-dropdown .dropdown-toggle::after { display: none; }
        .lang-dropdown .btn-lang { color: white; padding: 6px 12px; border-radius: 20px; transition: 0.2s; }
        .lang-dropdown .btn-lang:hover { background: rgba(255,255,255,0.15); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-leaf"></i> ECOVIBE ADMIN</a>
        
        <div class="d-flex align-items-center">
            <div class="dropdown lang-dropdown me-3">
                <button class="btn btn-link btn-lang text-decoration-none dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-globe fs-5 me-1"></i>
                    <span class="text-uppercase small fw-bold"><?php echo $current_lang; ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li>
                        <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="admin.php?lang=el">
                            <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="admin.php?lang=en">
                            <span class="me-2">🇬🇧</span> English (EN)
                        </a>
                    </li>
                </ul>
            </div>
            
            <a href="index.php" class="btn btn-outline-light btn-sm">
                <?php echo ($current_lang == 'el') ? 'Επιστροφή στο Site' : 'Back to Site'; ?>
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <?php echo $msg; ?>

    <div class="section-card border-start border-success border-5">
        <h3 class="mb-4 text-success"><i class="bi bi-plus-circle"></i> <?php echo ($current_lang == 'el') ? 'Προσθήκη Νέου Προϊόντος' : 'Add New Product'; ?></h3>
        <form method="POST" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold"><?php echo ($current_lang == 'el') ? 'Όνομα' : 'Name'; ?></label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Bamboo Toothbrush">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold"><?php echo ($current_lang == 'el') ? 'Τιμή (€)' : 'Price (€)'; ?></label>
                <input type="number" step="0.01" name="price" class="form-control" required placeholder="0.00">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold"><?php echo ($current_lang == 'el') ? 'Κατηγορία' : 'Category'; ?></label>
                <select name="category" class="form-select">
                    <option value="Gadgets">Gadgets</option>
                    <option value="Home">Home</option>
                    <option value="Lifestyle">Lifestyle</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold"><?php echo ($current_lang == 'el') ? 'URL Εικόνας' : 'Image URL'; ?></label>
                <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg">
            </div>
            <div class="col-12">
                <label class="form-label fw-bold"><?php echo ($current_lang == 'el') ? 'Περιγραφή' : 'Description'; ?></label>
                <textarea name="description" class="form-control" rows="2" placeholder="Product description..."></textarea>
            </div>
            <div class="col-12 text-end">
                <button type="submit" name="add_product" class="btn btn-success px-5"><?php echo ($current_lang == 'el') ? 'Αποθήκευση Προϊόντος' : 'Save Product'; ?></button>
            </div>
        </form>
    </div>

    <div class="section-card">
        <h3 class="mb-4 text-dark"><i class="bi bi-list-stars"></i> <?php echo ($current_lang == 'el') ? 'Διαχείριση & Άμεση Επεξεργασία Προϊόντων' : 'Manage & Direct Edit Products'; ?></h3>
        <div class="table-responsive">
            <table class="table table-hover align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%;">ID</th>
                        <th style="width: 8%;"><?php echo ($current_lang == 'el') ? 'Εικόνα' : 'Image'; ?></th>
                        <th style="width: 20%;"><?php echo ($current_lang == 'el') ? 'Όνομα' : 'Name'; ?></th>
                        <th style="width: 10%;"><?php echo ($current_lang == 'el') ? 'Τιμή (€)' : 'Price (€)'; ?></th>
                        <th style="width: 12%;"><?php echo ($current_lang == 'el') ? 'Κατηγορία' : 'Category'; ?></th>
                        <th style="width: 25%;"><?php echo ($current_lang == 'el') ? 'Περιγραφή' : 'Description'; ?></th>
                        <th style="width: 12%;"><?php echo ($current_lang == 'el') ? 'URL Φωτογραφίας' : 'Image URL'; ?></th>
                        <th style="width: 8%;" class="text-center"><?php echo ($current_lang == 'el') ? 'Ενέργειες' : 'Actions'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td class="text-center">
                            <img src="<?php echo $row['image_url']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" alt="product">
                        </td>
                        
                        <form method="POST">
                            <td>
                                <input type="text" name="name" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="price" class="form-control form-control-sm" value="<?php echo $row['price']; ?>" required>
                            </td>
                            <td>
                                <select name="category" class="form-select form-select-sm">
                                    <option value="Gadgets" <?php if($row['category'] == 'Gadgets') echo 'selected'; ?>>Gadgets</option>
                                    <option value="Home" <?php if($row['category'] == 'Home') echo 'selected'; ?>>Home</option>
                                    <option value="Lifestyle" <?php if($row['category'] == 'Lifestyle') echo 'selected'; ?>>Lifestyle</option>
                                </select>
                            </td>
                            <td>
                                <textarea name="description" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($row['description']); ?></textarea>
                            </td>
                            <td>
                                <input type="url" name="image_url" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row['image_url']); ?>">
                            </td>
                            <td class="text-center">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <div class="btn-group" role="group">
                                    <button type="submit" name="update_product" class="btn btn-sm btn-success" title="<?php echo ($current_lang == 'el') ? 'Αποθήκευση Αλλαγών' : 'Save Changes'; ?>"><i class="bi bi-check-lg"></i></button>
                                    <a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('<?php echo ($current_lang == 'el') ? 'Είστε σίγουροι;' : 'Are you sure?'; ?>')" title="<?php echo ($current_lang == 'el') ? 'Διαγραφή' : 'Delete'; ?>"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </form>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>