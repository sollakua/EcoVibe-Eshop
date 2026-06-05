<?php
session_start();
// Αφαίρεση όλων των μεταβλητών session
session_unset(); 
// Καταστροφή της συνεδρίας
session_destroy(); 
// Ανακατεύθυνση στην αρχική σελίδα
header("Location: index.php");
exit();
?>
