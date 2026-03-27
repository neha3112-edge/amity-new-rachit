<?php include "header.php"; ?>

<h1 class="text-[#facc15] text-center text-2xl md:text-2xl font-bold mb-2">Download Brochure</h1>

<?php

$brochure = $_GET['pdf'] ?? '';

$form_name = "Brochure Form";
?>

<?php include __DIR__ . "/assets/includes/form-template.php"; ?>

<?php include "footer.php"; ?>