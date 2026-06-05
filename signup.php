<?php
// Εισαγωγή του αρχείου ρυθμίσεων για την επίτευξη σύνδεσης με τη βάση δεδομένων MySQL
include 'config.php';

// Έναρξη ή επαναφορά της υπάρχουσας συνεδρίας (session) για τη διατήρηση των δεδομένων του χρήστη
session_start();

// 1. ΔΙΑΧΕΙΡΙΣΗ ΓΛΩΣΣΑΣ (ΜΗΧΑΝΙΣΜΟΣ ΔΙΓΛΩΣΣΙΑΣ)
// Έλεγχος αν έχει σταλεί παράμετρος 'lang' μέσω της μεθόδου GET (URL)
if (isset($_GET['lang'])) {
    // Αποθήκευση της επιλεγμένης γλώσσας ('el' ή 'en') στη μεταβλητή συνεδρίας $_SESSION
    $_SESSION['lang'] = $_GET['lang'];
    
    // Ανακατεύθυνση του χρήστη στην ίδια σελίδα για την εφαρμογή των αλλαγών χωρίς διπλή υποβολή
    header("Location: signup.php");
    
    // Τερματισμός της εκτέλεσης του τρέχοντος script
    exit();
}

// Εισαγωγή του αρχείου που περιέχει τους πίνακες μεταφράσεων (Ελληνικά / Αγγλικά)
include 'languages.php';

// Καθορισμός της τρέχουσας γλώσσας: Αν υπάρχει στο session τη χρησιμοποιούμε, αλλιώς προεπιλέγουμε τα Ελληνικά ('el')
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';

// Φόρτωση των αντίστοιχων μεταφρασμένων λέξεων από τον πίνακα $lang_data βάσει της ενεργής γλώσσας
$words = $lang_data[$current_lang];

// Αρχικοποίηση της μεταβλητής σφαλμάτων ως κενό αλφαριθμητικό
$error = ""; 

// 2. ΕΠΕΞΕΡΓΑΣΙΑ ΦΟΡΜΑΣ ΕΓΓΡΑΦΗΣ (POST REQUEST)
// Έλεγχος αν η σελίδα φορτώθηκε μετά από υποβολή φόρμας με τη μέθοδο POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ανάκτηση και αποθήκευση του ονοματεπωνύμου από το αντίστοιχο πεδίο της φόρμας
    $full_name = $_POST['full_name'];
    
    // Ανάκτηση και αποθήκευση της διεύθυνσης email από τη φόρμα
    $email = $_POST['email'];
    
    // Ασφαλής κρυπτογράφηση του κωδικού πρόσβασης με τη χρήση του ισχυρού αλγορίθμου hashing
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Απόδοση ρόλου διαχειριστή (admin) αν το email ανήκει στον συγκεκριμένο λογαριασμό, αλλιώς απόδοση ρόλου απλού χρήστη (user)
    $role = ($email === 'arditsollaku2@gmail.com') ? 'admin' : 'user';

    // 3. ΑΣΦΑΛΗΣ ΕΙΣΑΓΩΓΗ ΣΤΗ ΒΑΣΗ ΔΕΔΟΜΕΝΩΝ (PREPARED STATEMENTS)
    $stmt = $conn->prepare("INSERT INTO customers (full_name, email, password, role) VALUES (?, ?, ?, ?)");
    
    // Σύνδεση των παραμέτρων (bind) με το SQL ερώτημα, ορίζοντας ότι και οι 4 μεταβλητές είναι τύπου string ('ssss')
    $stmt->bind_param("ssss", $full_name, $email, $password, $role);

    // Εκτέλεση του προετοιμασμένου ερωτήματος στη βάση δεδομένων
    if ($stmt->execute()) {
        // Αν η εισαγωγή πετύχει, αποθηκεύουμε το όνομα του νέου χρήστη στο session για προσωποποιημένο καλωσόρισμα
        $_SESSION['user_name'] = $full_name;
        
        // Αποθήκευση του ρόλου του χρήστη στο session για τον έλεγχο δικαιωμάτων πρόσβασης
        $_SESSION['user_role'] = $role;
        
        // Αυτόματη ανακατεύθυνση του χρήστη στην αρχική σελίδα (Home Page) ως συνδεδεμένος πλέον χρήστης
        header("Location: index.php");
        
        // Τερματισμός της εκτέλεσης του script
        exit();
    } else {
        // Αν η εκτέλεση αποτύχει δημιουργείται το κατάλληλο μήνυμα σφάλματος στη γλώσσα του χρήστη
        $error = ($current_lang == 'el') ? "Το email χρησιμοποιείται ήδη." : "This email is already in use.";
    }
    
    // Κλείσιμο του statement)
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>EcoVibe | <?php echo ($current_lang == 'el') ? 'Εγγραφή' : 'Sign Up'; ?></title>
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
            max-width: 550px; 
            padding: 40px; 
        }
        .form-label { font-weight: bold; color: #198754; }
        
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
                    <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'el') ? 'active bg-success' : ''; ?>" href="signup.php?lang=el">
                        <span class="me-2">🇬🇷</span> Ελληνικά (EL)
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center <?php echo ($current_lang == 'en') ? 'active bg-success' : ''; ?>" href="signup.php?lang=en">
                        <span class="me-2">🇬🇧</span> English (EN)
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="card shadow-lg">
        <h2 class="text-success text-center fw-bold mb-4" style="font-size: 2.3rem;">
            <?php echo ($current_lang == 'el') ? 'Γίνε μέλος της EcoVibe' : 'Join EcoVibe'; ?>
        </h2>
        
        <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label"><?php echo ($current_lang == 'el') ? 'Ονοματεπώνυμο' : 'Full Name'; ?></label>
                <input type="text" name="full_name" class="form-control form-control-lg" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control form-control-lg" required>
            </div>
            <div class="mb-3">
                <label class="form-label"><?php echo ($current_lang == 'el') ? 'Κωδικός' : 'Password'; ?></label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-5 mt-3 text-white">
                <?php echo ($current_lang == 'el') ? 'Εγγραφή Τώρα' : 'Register Now'; ?>
            </button>
        </form>
        
        <div class="mt-4 text-center">
            <p class="mb-1">
                <?php echo ($current_lang == 'el') ? 'Έχεις ήδη λογαριασμό;' : 'Already have an account?'; ?> 
                <a href="signin.php" class="text-success fw-bold text-decoration-none">
                    <?php echo ($current_lang == 'el') ? 'Σύνδεση' : 'Login'; ?>
                </a>
            </p>
            <a href="index.php" class="text-muted small text-decoration-none border-top d-block mt-3 pt-2">
                <?php echo ($current_lang == 'el') ? 'Επιστροφή στο κατάστημα' : 'Back to shop'; ?>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>