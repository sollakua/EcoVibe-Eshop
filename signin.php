<?php
include 'config.php';
session_start();

// 1. ΔΙΑΧΕΙΡΙΣΗ ΓΛΩΣΣΑΣ
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: signin.php");
    exit();
}

include 'languages.php';

// Προεπιλογή τα Ελληνικά αν δεν έχει οριστεί γλώσσα
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';
$words = $lang_data[$current_lang];

// 2. ΕΠΕΞΕΡΓΑΣΙΑ ΦΟΡΜΑΣ ΣΥΝΔΕΣΗΣ
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Αναζήτηση του χρήστη στη βάση με βάση το email (Χρήση Prepared Statement για ασφάλεια)
    $stmt = $conn->prepare("SELECT full_name, password, role FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Έλεγχος αν βρέθηκε εγγραφή με το συγκεκριμένο email
    if ($user = $result->fetch_assoc()) {
        
        // Επαλήθευση κωδικού: Σύγκριση του password της φόρμας με το κρυπτογραφημένο hash της βάσης
        if (password_verify($password, $user['password'])) {
            
            // Επιτυχής σύνδεση: Αποθήκευση στοιχείων στο Session για προσωποποιημένο καλωσόρισμα
            $_SESSION['user_name'] = $user['full_name'];
            
            // Απόδοση ρόλου admin αν είναι το συγκεκριμένο email, αλλιώς ο ρόλος από τη βάση
            $_SESSION['user_role'] = ($email === 'arditsollaku2@gmail.com') ? 'admin' : $user['role'];
            
            header("Location: index.php");
            exit();
        } else { 
            // Μήνυμα σφάλματος σε περίπτωση λανθασμένου κωδικού πρόσβασης
            $error = ($current_lang == 'el') ? "Λάθος κωδικός." : "Incorrect password."; 
        }
    } else { 
        // Μήνυμα σφάλματος σε περίπτωση που το email δεν υπάρχει στη βάση δεδομένων
        $error = ($current_lang == 'el') ? "Ο χρήστης δεν βρέθηκε." : "User not found."; 
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EcoVibe | <?php echo ($current_lang == 'el') ? 'Σύνδεση' : 'Login'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { 
            background: #198754; 
            height: 100vh; 
            margin: 0;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            position: relative;
        }
        .card { 
            border-radius: 25px; 
            border: none; 
            width: 100%; 
            max-width: 500px; 
            padding: 40px;    
        }
        .btn-success { background-color: #198754; border: none; }
        .btn-success:hover { background-color: #146c43; }
        
        /* Απόλυτη θέση για την υδρόγειο πάνω δεξιά στη σελίδα */
        .lang-container {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .lang-dropdown .dropdown-toggle::after { display: none; }
        .lang-dropdown .btn-lang { color: white; padding: 8px 16px; border-radius: 20px; transition: 0.2s; border: 1px solid rgba(255,255,255,0.4); }
        .lang-dropdown .btn-lang:hover { background: rgba(255,255,255,0.15); }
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
                    <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="signin.php?lang=el">
                        <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="signin.php?lang=en">
                        <span class="me-2">🇬🇧</span> English (EN)
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="card shadow-lg text-center">
        <h2 class="text-success fw-bold mb-4" style="font-size: 2.5rem;">
            <?php echo ($current_lang == 'el') ? 'Είσοδος' : 'Sign In'; ?>
        </h2>
        
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        
        <form method="POST">
            <div class="mb-4">
                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" required>
            </div>
            <div class="mb-4">
                <input type="password" name="password" class="form-control form-control-lg" placeholder="<?php echo ($current_lang == 'el') ? 'Κωδικός' : 'Password'; ?>" required>
            </div>
            <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-5">
                <?php echo ($current_lang == 'el') ? 'Σύνδεση' : 'Login'; ?>
            </button>
        </form>
        
        <div class="mt-4">
            <p class="mb-1">
                <?php echo ($current_lang == 'el') ? 'Νέος εδώ;' : 'New here?'; ?> 
                <a href="signup.php" class="text-success fw-bold text-decoration-none">
                    <?php echo ($current_lang == 'el') ? 'Δημιούργησε λογαριασμό' : 'Create an account'; ?>
                </a>
            </p>
            <a href="index.php" class="text-muted small text-decoration-none border-top d-block mt-3 pt-2">
                <?php echo ($current_lang == 'el') ? 'Πίσω στην αρχική' : 'Back to home'; ?>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>