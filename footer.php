<?php
// Δικλείδα ασφαλείας: Αν το $current_lang δεν έχει οριστεί στην κύρια σελίδα, βάζουμε ελληνικά
if (!isset($current_lang)) {
    $current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'el';
}

// Αντιστοίχιση βασικών μεταφράσεων για το footer
$f_about = ($current_lang == 'el') 
    ? 'Προσφέρουμε βιώσιμες λύσεις για την καθημερινότητά σας. Στόχος μας είναι η μείωση του περιβαλλοντικού αποτυπώματος με στυλ.' 
    : 'We offer sustainable solutions for your daily life. Our goal is to reduce the environmental footprint with style.';

$f_nav = ($current_lang == 'el') ? 'Πλοήγηση' : 'Navigation';
$f_home = ($current_lang == 'el') ? 'Αρχική' : 'Home';
$f_cart = ($current_lang == 'el') ? 'Καλάθι' : 'Cart';
$f_about_link = ($current_lang == 'el') ? 'Σχετικά με Εμάς' : 'About Us';
$f_contact = ($current_lang == 'el') ? 'Επικοινωνία' : 'Contact';
$f_location = ($current_lang == 'el') ? 'Αθήνα, Ελλάδα' : 'Athens, Greece';
$f_sub = ($current_lang == 'el') ? 'Εγγραφείτε για νέα προϊόντα.' : 'Subscribe for new products.';
?>

<footer class="bg-success text-white shadow-lg mt-5">
    <div class="container">
        <div class="row pt-5">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-white border-bottom border-white pb-2 inline-block">ECOVIBE Inc.</h5>
                <p class="small text-white-50"><?php echo $f_about; ?></p>
                <div class="mt-3">
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-twitter"></i></a>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <h5 class="fw-bold text-white border-bottom border-white pb-2"><?php echo $f_nav; ?></h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white text-decoration-none footer-link"><?php echo $f_home; ?></a></li>
                    <li class="mb-2"><a href="checkout.php" class="text-white text-decoration-none footer-link"><?php echo $f_cart; ?></a></li>
                    <li class="mb-2"><a href="about.php" class="text-white text-decoration-none footer-link"><?php echo $f_about_link; ?></a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-white border-bottom border-white pb-2"><?php echo $f_contact; ?></h5>
                <ul class="list-unstyled small text-white">
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-geo-alt-fill me-2 fs-5"></i> 
                        <span><?php echo $f_location; ?></span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-envelope-fill me-2 fs-5"></i> 
                        <span>support@ecovibe.gr</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-telephone-fill me-2 fs-5"></i> 
                        <span>+30 210 1234567</span>
                    </li>
                </ul>
            </div>

            <div class="col-md-3 mb-4 text-center">
                <h5 class="fw-bold text-white border-bottom border-white pb-2">Newsletter</h5>
                <p class="small text-white-50"><?php echo $f_sub; ?></p>
                
                <form id="newsletterForm" class="mb-3">
                    <div class="input-group">
                        <input type="email" id="newsletterEmail" class="form-control form-control-sm border-0" placeholder="Email" required>
                        <button type="submit" class="btn btn-dark btn-sm fw-bold">OK</button>
                    </div>
                </form>
                
                <div id="newsletterStatus" class="alert alert-light py-2 px-3 small d-none text-success fw-semibold shadow-sm" style="border-radius: 10px;"></div>
            </div>
        </div>

        <hr class="bg-white">

        <div class="row pb-4">
            <div class="col-12 text-center small text-white-50">
                &copy; 2026 EcoVibe Sustainable Living.
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-link {
        color: rgba(255, 255, 255, 0.85) !important;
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

<script>
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Σταματάει το refresh της σελίδας
    
    const emailInput = document.getElementById('newsletterEmail');
    const statusDiv = document.getElementById('newsletterStatus');
    const currentLang = '<?php echo $current_lang; ?>';
    
    // Έλεγχος αν έγραψε email
    if(emailInput.value.trim() !== "") {
        // Μηνύματα ανάλογα τη γλώσσα
        let successMessage = "";
        if(currentLang === 'el') {
            successMessage = " Ευχαριστούμε που μας επιλέξατε! Θα μαθαίνετε πρώτοι τα νέα μας για προσφορές και νέα προϊόντα.";
        } else {
            successMessage = "Thank you for choosing us! You will be the first to know about our special offers and new products.";
        }
        
        // Εμφάνιση μηνύματος και απόκρυψη της φόρμας
        statusDiv.innerText = successMessage;
        statusDiv.classList.remove('d-none');
        document.getElementById('newsletterForm').classList.add('d-none');
        
        emailInput.value = ""; // Καθαρισμός
    }
});
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">