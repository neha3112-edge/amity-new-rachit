<?php

$brochure = $_GET['brochure'] ?? '';
$compare = $_GET['compare'] ?? '';

?>

<!doctype html>
<html>
    <head>
        <?php include "header.php"; ?>
</head>
<body class="font-poppins">

<?php include "navbar.php"; ?>

<div class="flex items-center justify-center min-h-screen bg-gray-50 p-4">
    <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-sm text-center">
        
        <div class="flex justify-center mb-6">
            <div class="flex items-center justify-center">
                <img src="assets/img/submission-confirm.gif">
            </div>
        </div>

        <h1 class="text-4xl font-extrabold text-gray-800 mb-2 tracking-tight uppercase">
            Thank You!
        </h1>
        <p class="text-xl font-semibold text-gray-700 mb-8">
            Your Submission has been received
        </p>

        <a href="http://localhost/amity-new/" class="inline-block bg-[#002d5b] text-white px-8 py-3 rounded-md text-sm font-medium hover:bg-[#001f3f] transition-colors duration-300">
            For More Information kindly Visit Us
        </a>
        
    </div>
</div>

<script>

<?php if($brochure){ ?>

setTimeout(function(){
window.open("assets/brochures/<?php echo $brochure ?>","_blank");
},1000);

<?php } ?>

<?php if($compare){ ?>

window.open(
"https://distanceeducationschool.com/compare-university/",
"_blank"
);

<?php } ?>

</script>

<?php include "footer-content.php"; ?>
<?php include "footer.php"; ?>

</body>
</hmtl>