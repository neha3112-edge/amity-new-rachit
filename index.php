<?php
session_start();

/* Handle UTM from AJAX (VERY IMPORTANT) */
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $data = json_decode(file_get_contents("php://input"), true);

    if(!empty($data)){
        foreach($data as $key => $value){
            if(strpos($key, 'utm_') === 0){
                $_SESSION[$key] = $value;
            }
        }
    }

    exit; // 🔥 important (HTML render stop)
}


/* Capture UTM from normal URL */

if(isset($_GET['utm_source'])){
$_SESSION['utm_source'] = $_GET['utm_source'];
}

if(isset($_GET['utm_medium'])){
$_SESSION['utm_medium'] = $_GET['utm_medium'];
}

if(isset($_GET['utm_campaign'])){
$_SESSION['utm_campaign'] = $_GET['utm_campaign'];
}

if(isset($_GET['utm_term'])){
$_SESSION['utm_term'] = $_GET['utm_term'];
}

if(isset($_GET['utm_content'])){
$_SESSION['utm_content'] = $_GET['utm_content'];
}

/* Save page url */

$_SESSION['page_url'] =
"http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

?>


<!doctype html>
<html>
    <head>
        <?php include "header.php"; ?>
</head>
<body class="font-poppins">


<style>
  .swiper-pagination-bullet-active {
    background-color: #ffc107 !important;
  }

  /* Swiper ke default bade arrows ko chota karne ke liye */
  .swiper-button-next::after, 
  .swiper-button-prev::after {
    font-size: 12px !important; /* Arrow ka size control karta hai */
    font-weight: bold;
    color: #000;
  }
</style>



<?php include "navbar.php"; ?>

<section class="mt-[75px] bg-[url('assets/img/amity-bg-final.webp')] bg-cover bg-no-repeat py-6">

  <div class="max-w-[1150px] mx-auto px-4 grid md:grid-cols-3 gap-1 items-center">

    <!-- LEFT CONTENT -->
    <div class="md:col-span-1">

      <p class="text-md mb-2">#YourFutureBeginsHere</p>

      <h2 class="text-4xl md:text-4xl text-[#08417b] !font-impact">
        Amity University Online
      </h2>

      <p class="text-lg mt-2">
        Learn from Anywhere, Grow Everywhere
      </p>

      <!-- Label -->
      <span class="inline-block bg-yellow-400 text-[#08417b] font-bold px-3 py-0 rounded-full mt-4 text-sm">
  Online Degree Courses :
</span>

      <!-- Courses -->
      <div class="border-2 border-[#08417b] bg-white rounded-md p-3 mt-0 w-full !-mt-[10px]">
        <h3 class="text-[20px] text-[#08417b] font-bold">
          MBA | MCA | MCOM | MA | MSC | BBA | BCA | BCOM | BA
        </h3>
      </div>

      <!-- Button -->
      <button 
  onclick="openForm('brochure-form.php?pdf=amity_main_brochure.pdf')" 
  class="mt-4 border-2 border-[#08417b] px-5 py-2 rounded-md hover:bg-[#08417b] hover:text-white transition">

  Download Brochure <i class="fas fa-download ml-1"></i>
</button>

    </div>

    <!-- IMAGE (center on mobile) -->
    <div class="flex justify-center align-center">
      <img src="assets/img/university.webp" class="w-full max-w-[100%] py-2 rounded-xl flex md:hidden justify-center align-center !rounded-[20px]">
    </div>

    <button onclick="handleGiftClick()" class="md:hidden flex items-center gap-2 bg-[#25D366] text-white px-4 py-2 mx-auto mb-2 rounded-[10px] shadow-lg group relative overflow-hidden active:scale-95 transition-transform">
    <div class="w-[30px] h-[30px] bg-white rounded-full flex items-center justify-center animate-icon-pulse flex-shrink-0">
        <img src="assets/img/gift.gif" class="w-[30px] h-[30px] rounded-full" alt="Gift Icon">
    </div>
    <span class="text-[14px] md:text-[14px] font-bold tracking-wide transition-all">
        Scholarship Coupon Code
    </span>
    <div class="absolute inset-0 w-full h-full animate-shimmer"></div>
    </button>

    <!-- FORM -->
    <div class="bg-[#08417b] shadow-lg rounded-lg p-4">
      <?php include "main-form.php"; ?>
    </div>

  </div>

</section>



<section class="bg-[#f3d12c] py-0">

  <!-- Heading -->
  <div class="text-center mb-3">
    <h2 class="text-2xl md:text-3xl font-bold text-[#000] pt-5">
      Amity University Online <br class="hidden md:block">
      Recognition and Approvals
    </h2>
  </div>

  <!-- Content Box -->
  <div class="bg-[#e8dbb5] py-8 px-4">

    <div class="max-w-[1200px] mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/ugc.png">
        </div>
        <p class="text-sm text-[#000]">
          Approved by the University Grants Commission of India
        </p>
      </div>

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/naac.png">
        </div>
        <p class="text-sm text-[#000]">
          NAAC Accredited with A+ Grade
        </p>
      </div>

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/nirf.png">
        </div>
        <p class="text-sm text-[#000]">
          Ranked 32nd in NIRF (National Institutional Ranking Framework)
        </p>
      </div>

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/aicte.png">
        </div>
        <p class="text-sm text-[#000]">
          Approved by All India Council for Technical Education
        </p>
      </div>

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/the.png">
        </div>
        <p class="text-sm text-[#000]">
          Recognised by The World University Rankings (THE)
        </p>
      </div>

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/qs.png">
        </div>
        <p class="text-sm text-[#000]">
          Ranked by QS (Quacquarelli Symonds)
        </p>
      </div>

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/wes.png">
        </div>
        <p class="text-sm text-[#000]">
          Recognised by World Education Services (WES)
        </p>
      </div>

      <!-- ITEM -->
      <div class="flex items-center gap-4">
        <div class="flex items-center justify-center rounded-full bg-white">
          <img class="min-w-[90px] h-[90px] rounded-full" src="assets/img/wasc.png">
        </div>
        <p class="text-sm text-[#000]">
          Accredited by Western Association of Schools and Colleges (WASC)
        </p>
      </div>

    </div>

  </div>

</section>





<section class="bg-[#08417b] py-10 px-[40px]">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-2xl md:text-3xl font-bold text-white text-center mb-6">
            Amity University <br> <span class="font-normal">Online Degree Courses</span>
        </h2>

        <div class="swiper mySwiper pb-12">
            <div class="swiper-wrapper">

                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/bba.png" class="w-full h-full object-cover" alt="BBA">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">BBA</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Bachelor of Business Administration</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                In Amity University online BBA program, students learn topics like managerial economics and many more in-depth. The Amity online BBA Program provides an in-depth study of theoretical and functional areas of BBA.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=amity_bba.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>


                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/bca.png" class="w-full h-full object-cover" alt="BCA">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">BCA</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Bachelor of Computer Application</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                Amity University Online BCA is a 3-year program that provides knowledge of computer skills in programming, software development, and managing digital data through its online BCA program with top in-demand market areas.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=amity_bca.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>


                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/bcom.png" class="w-full h-full object-cover" alt="BCOM">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">BCOM</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Bachelor of Commerce</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                Amity University Online offers a 3-year B.COM program providing a solid base in accounting, taxation, business operations, marketing, fund management, and advertising. Amity online B.COM builds students' overall financial knowledge.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=amity_bcom.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>


                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/ba.png" class="w-full h-full object-cover" alt="BA">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">BA</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Bachelor of Arts</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                Amity University Online BA is a 3-year program that offers the necessary skills required in different work cultures-critical and innovative thinking, communication, humanities, and understanding of different languages.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=amity_ba.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/mba.png" class="w-full h-full object-cover" alt="MBA">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Post Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">MBA</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Master of Business Administration</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                Amiy University Online provides an online 2-year MBA program. Amity University MBA online program is crafted to help learners develop leadership, and business skills for successful careers or entrepreneurship.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=amity_mba.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/mca.png" class="w-full h-full object-cover" alt="MCA">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Post Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">MCA</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Master of Computer Application</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                The Amity University online MCA program provides learning in advanced technologies and tools. The MCA Online Course Amity provides specializations in Blockchain and many other in collaboration with eCornell and TCS iON.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=amity_mca.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/mcom.png" class="w-full h-full object-cover" alt="MCOM">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Post Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">MCOM</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Master of Commerce</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                Amity University Online M.com offers a rock foundation in 3 aspects - Commerce, Finance, and Technology. Amity University Online M.com offers a specialization in Financial Management, with many more providing strong career opportunities.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=final_mcom.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/ma.png" class="w-full h-full object-cover" alt="MA">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Post Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">MA</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Master of Arts</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                Amity University Online MA program offers learning on solving real-world issues. The Online MA program provides specializations in two fields: Public Policy & Governance and Journalism & Mass Communication (JMC).
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=final_ma.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                        <div class="relative h-40">
                            <img src="assets/img/msc.webp" class="w-full h-full object-cover" alt="MSC">
                            <span class="absolute top-4 left-0 bg-[#008000] text-white px-4 py-1 text-sm font-semibold rounded-r-md">Post Graduation</span>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-2xl font-bold text-[#003366]">MSC</h3>
                            <p class="text-[#0056b3] !text-[12px] font-semibold mb-2">Master of Science</p>
                            <p class="text-gray-600 text-[12px] leading-relaxed">
                                Amity University's online MSC program offers learning on big data technologies. The Online MSC program focuses on Data Science, Data Visualization, AI, ML, and many more fields to open doors to a wide range of opportunities for students.
                            </p>
                        </div>
                        <div class="p-4 pt-0 flex items-center border-t border-gray-100 gap-[10px]">
                            <button class="bg-[#ffc107] hover:bg-[#e0a800] text-[#1a2b4b] font-bold py-2 px-4 rounded text-sm flex items-center" onclick="openForm('brochure-form.php?pdf=amity_msc.pdf')">
                                Get Brochure <i class="ml-1 fas fa-download"></i>
                            </button>
                            <span class="text-gray-500 text-xs flex items-center">
                                <i class="mr-1 far fa-clock"></i> 36 Months
                            </span>
                        </div>
                    </div>
                </div>

    

            </div>
            <!-- <div class="swiper-button-prev !w-8 !h-8 !bg-white hover:!bg-[#ffc107] !rounded-full !shadow-lg !text-[#003366] transition-all duration-300"></div>
            <div class="swiper-button-next !w-8 !h-8 !bg-white hover:!bg-[#ffc107] !rounded-full !shadow-lg !text-[#003366] transition-all duration-300"></div> -->

            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>




<section class="bg-[#f5f5f5] py-12">

  <div class="max-w-[1200px] mx-auto px-4 grid md:grid-cols-2 gap-8 items-center">

    <!-- LEFT IMAGE -->
    <div>
      <img src="assets/img/amity-campus.png" 
           alt="Amity University"
           class="w-full h-full object-cover rounded-md shadow-md">
    </div>

    <!-- RIGHT CONTENT -->
    <div>

      <h2 class="text-2xl md:text-3xl font-semibold text-[#000] mb-4">
        About Amity University Online
      </h2>

      <p class="text-gray-700 !text-[14px] md:text-base leading-relaxed mb-4">
        Amity University Online is India’s first UGC-approved online university. 
        This university offers a total of 24 bachelor’s and master’s degree programs 
        with a wide range of specializations. Amity University Uttar Pradesh, 'A+' NAAC grade, 
        and is recognized by WES, AIU, making it eligible to conduct online courses in different fields.
      </p>

      <p class="text-gray-700 !text-[14px] md:text-base leading-relaxed mb-4">
        Amity University Online Degree Programs offers an in-demand, up-to-date curriculum. 
        It follows the anytime, anywhere mantra for course content, providing all content, 
        live & recorded lectures. The university also gives career support, expert mentorship, 
        and placement assistance.
      </p>

      <!-- BUTTON -->
      <button onclick="openForm('default-form.php')" 
        class="border-2 border-[#0b2c4d] text-[#0b2c4d] px-6 py-1 rounded-lg flex items-center gap-2 hover:bg-[#0b2c4d] hover:text-white transition">

        Apply Now
        <span class="text-lg">→</span>
      </button>

    </div>

  </div>

</section>




<section class="bg-[#003366] py-10 px-4 md:px-20">
  <div class="max-w-7xl mx-auto grid grid-cols-2 lg:grid-cols-4 gap-y-10 gap-x-4">
    
    <div class="flex items-center space-x-2 md:space-x-4">
      <div class="flex items-center justify-center flex-shrink-0">
        <img src="assets/img/Number-1-amity.png" alt="Excellence" class="w-12 h-12 md:w-20 md:h-20 object-contain rounded-full">
      </div>
      <div class="text-white">
        <p class="text-xl md:text-4xl font-bold leading-none">30+</p>
        <p class="text-[10px] md:text-sm font-medium">Year Excellence</p>
      </div>
    </div>

    <div class="flex items-center space-x-2 md:space-x-4">
      <div class="flex items-center justify-center flex-shrink-0">
        <img src="assets/img/Number-2-amity.png" alt="Partners" class="w-12 h-12 md:w-20 md:h-20 object-contain rounded-full">
      </div>
      <div class="text-white">
        <p class="text-xl md:text-4xl font-bold leading-none">500+</p>
        <p class="text-[10px] md:text-sm font-medium">Hiring Partners</p>
      </div>
    </div>

    <div class="flex items-center space-x-2 md:space-x-4">
      <div class="flex items-center justify-center flex-shrink-0">
        <img src="assets/img/Number-3-amity.png" alt="Learners" class="w-12 h-12 md:w-20 md:h-20 object-contain rounded-full">
      </div>
      <div class="text-white">
        <p class="text-xl md:text-4xl font-bold leading-none">82K+</p>
        <p class="text-[10px] md:text-sm font-medium">Online Learners</p>
      </div>
    </div>

    <div class="flex items-center space-x-2 md:space-x-4">
      <div class="flex items-center justify-center flex-shrink-0">
        <img src="assets/img/Number-4-amity.png" alt="Specialization" class="w-12 h-12 md:w-20 md:h-20 object-contain rounded-full">
      </div>
      <div class="text-white">
        <p class="text-xl md:text-4xl font-bold leading-none">60+</p>
        <p class="text-[10px] md:text-sm font-medium leading-tight">In-Demand Specialization</p>
      </div>
    </div>

  </div>
</section>




<section class="py-12 px-6 md:px-20 bg-white">
  <div class="max-w-7xl mx-auto">
    <h2 class="text-2xl md:text-3xl font-bold text-[#000] mb-5 md:mb-0">
      Why Choose Amity University Online for Degree Courses
    </h2>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      
      <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-5">
        
        <div>
          <h3 class="text-l font-bold text-[#0056b3] mb-1">International Recognition</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Amity Online is India's only university accredited by WASC (USA). Its degrees are WES-recognized in the USA and Canada, enabling global education.
          </p>
        </div>

        <div>
          <h3 class="text-l font-bold text-[#0056b3] mb-1">QS Ranked Online MBA</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Amity offers India's only Online MBA ranked in the Asia Pacific Top 10 by QS, ensuring strong global recognition.
          </p>
        </div>

        <div>
          <h3 class="text-l font-bold text-[#0056b3] mb-1">Industry-Ready Certifications</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Amity University Online includes top in-demand industry certificates and programs. Amity online programs enhance students' skills and knowledge.
          </p>
        </div>

        <div>
          <h3 class="text-l font-bold text-[#0056b3] mb-1">AI-Powered Career Discovery Platform</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Amity University online curriculum helps in building a strong resume with AI-Powered Career Discovery Platform access to mock interviews and jobs.
          </p>
        </div>

        <div class="md:col-span-2">
          <button onclick="openForm('default-form.php')" class="bg-[#ffc107] text-[#1a2b4b] font-bold py-3 px-8 rounded-md flex items-center transition duration-300">
            Apply Now 
            <span class="ml-2">→</span>
          </button>
        </div>
      </div>

      <div class="lg:col-span-4 flex justify-center">
        <img src="assets/img/human.png" alt="Student on laptop" class="max-w-full h-auto object-contain">
      </div>

    </div>
  </div>
</section>





<section class="py-16 px-4 pt-0 md:px-10 bg-white">
  <div class="max-w-7xl mx-auto text-center">
    <h2 class="text-2xl md:text-3xl font-bold text-[#000] mb-4">
      How to Apply for Amity University Online Courses
    </h2>
    <p class="text-gray-600 max-w-3xl mx-auto mb-6 text-sm md:text-base leading-relaxed">
      The admission process for Amity University course admissions is very simple and user-friendly. Here's a step-by-step guide to enrolling in a degree course at the university:
    </p>

    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4 md:gap-6">
      
      <div class="bg-orange-50 rounded-xl p-4 flex flex-col items-center border-b-4 border-orange-500 shadow-sm">
        <div class="w-10 h-10 rounded-full border-2 border-orange-500 flex items-center justify-center text-orange-600 font-bold mb-4 bg-white">1</div>
        <h3 class="font-bold text-[#1a2b4b] mb-2 text-sm md:text-base">Submit Form</h3>
        <p class="text-xs text-gray-500 leading-tight">Fill in and submit your application form online</p>
      </div>

      <div class="bg-blue-50 rounded-xl p-4 flex flex-col items-center border-b-4 border-blue-600 shadow-sm">
        <div class="w-10 h-10 rounded-full border-2 border-blue-600 flex items-center justify-center text-blue-600 font-bold mb-4 bg-white">2</div>
        <h3 class="font-bold text-[#1a2b4b] mb-2 text-sm md:text-base">Expert's Counseling</h3>
        <p class="text-xs text-gray-500 leading-tight">You will receive a call from our expert counselor</p>
      </div>

      <div class="bg-pink-50 rounded-xl p-4 flex flex-col items-center border-b-4 border-pink-500 shadow-sm">
        <div class="w-10 h-10 rounded-full border-2 border-pink-500 flex items-center justify-center text-pink-600 font-bold mb-4 bg-white">3</div>
        <h3 class="font-bold text-[#1a2b4b] mb-2 text-sm md:text-base">Choose University</h3>
        <p class="text-xs text-gray-500 leading-tight">Select the course & university according to your interest</p>
      </div>

      <div class="bg-green-50 rounded-xl p-4 flex flex-col items-center border-b-4 border-green-500 shadow-sm">
        <div class="w-10 h-10 rounded-full border-2 border-green-500 flex items-center justify-center text-green-600 font-bold mb-4 bg-white">4</div>
        <h3 class="font-bold text-[#1a2b4b] mb-2 text-sm md:text-base">Online Payment</h3>
        <p class="text-xs text-gray-500 leading-tight">You need to make a smooth online fee submission</p>
      </div>

      <div class="bg-purple-50 rounded-xl p-4 flex flex-col items-center border-b-4 border-purple-500 shadow-sm">
        <div class="w-10 h-10 rounded-full border-2 border-purple-500 flex items-center justify-center text-purple-600 font-bold mb-4 bg-white">5</div>
        <h3 class="font-bold text-[#1a2b4b] mb-2 text-sm md:text-base">Document Submit</h3>
        <p class="text-xs text-gray-500 leading-tight">You need to upload all the required verified documents.</p>
      </div>

      <div class="bg-orange-50 rounded-xl p-4 flex flex-col items-center border-b-4 border-orange-400 shadow-sm">
        <div class="w-10 h-10 rounded-full border-2 border-orange-400 flex items-center justify-center text-orange-500 font-bold mb-4 bg-white">6</div>
        <h3 class="font-bold text-[#1a2b4b] mb-2 text-sm md:text-base">Admission Confirm</h3>
        <p class="text-xs text-gray-500 leading-tight">Get Confirmation on your Email & Whatsapp</p>
      </div>

    </div>
  </div>
</section>





<section class="py-16 px-4 md:px-20 bg-white">
  <div class="max-w-7xl mx-auto">
    <h2 class="text-2xl md:text-3xl font-bold text-[#003366] mb-4">
      Frequently Asked Questions
    </h2>

    <div class="divide-y divide-gray-200">
      
      <div class="faq-item py-6">
        <button class="faq-button flex justify-between items-center w-full text-left outline-none group">
          <span class="faq-question text-base md:text-md font-semibold text-gray-700 transition-all duration-300">
            Q1. Are the Amity University online programs recognized by UGC? 
          </span>
          <div class="relative w-5 h-5 flex items-center justify-center flex-shrink-0">
             <div class="absolute w-3 h-[2px] bg-[#003366] rounded-full"></div>
             <div class="faq-icon-v absolute w-[2px] h-3 bg-[#003366] rounded-full transition-transform duration-300"></div>
          </div>
        </button>
        
        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <p class="pt-4 text-gray-600 text-sm md:text-base leading-relaxed">
            Yes, Amity Online degrees are recognized by UGC and approved by AICTE (for applicable courses). They are fully recognized and have the same value as traditional degrees. 
          </p>
        </div>
      </div>

      <div class="faq-item py-6">
        <button class="faq-button flex justify-between items-center w-full text-left outline-none group">
          <span class="faq-question text-base md:text-md font-semibold text-gray-700 transition-all duration-300">
           Q2. What kind of online courses does Amity University online offer?
          </span>
          <div class="relative w-5 h-5 flex items-center justify-center flex-shrink-0">
             <div class="absolute w-3 h-[2px] bg-[#003366] rounded-full"></div>
             <div class="faq-icon-v absolute w-[2px] h-3 bg-[#003366] rounded-full transition-transform duration-300"></div>
          </div>
        </button>
        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <p class="pt-4 text-gray-600 text-sm md:text-base leading-relaxed">
            Amity University Online offers various degrees and certifications. The main programs are the UG, PG in a wide range of fields, including MBA, MCA, M.COM, MA, BA, BBA, and many more, and certificates/diplomas under Amity online programs. 
          </p>
        </div>
      </div>

      <div class="faq-item py-6">
        <button class="faq-button flex justify-between items-center w-full text-left outline-none group">
          <span class="faq-question text-base md:text-md font-semibold text-gray-700 transition-all duration-300">
            Q3. Is the entrance exam required to take admission in Amity University online?
          </span>
          <div class="relative w-5 h-5 flex items-center justify-center flex-shrink-0">
             <div class="absolute w-3 h-[2px] bg-[#003366] rounded-full"></div>
             <div class="faq-icon-v absolute w-[2px] h-3 bg-[#003366] rounded-full transition-transform duration-300"></div>
          </div>
        </button>
        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <p class="pt-4 text-gray-600 text-sm md:text-base leading-relaxed">
            No, any student doesn’t need to give any entrance exam. Admission is based on eligibility criteria. 
          </p>
        </div>
      </div>


      <div class="faq-item py-6">
        <button class="faq-button flex justify-between items-center w-full text-left outline-none group">
          <span class="faq-question text-base md:text-md font-semibold text-gray-700 transition-all duration-300">
            Q4. What is the approximate duration of Amity University's online degree programs?
          </span>
          <div class="relative w-5 h-5 flex items-center justify-center flex-shrink-0">
             <div class="absolute w-3 h-[2px] bg-[#003366] rounded-full"></div>
             <div class="faq-icon-v absolute w-[2px] h-3 bg-[#003366] rounded-full transition-transform duration-300"></div>
          </div>
        </button>
        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <p class="pt-4 text-gray-600 text-sm md:text-base leading-relaxed">
           Amity University online UG programs offer several types of online courses. 3-year UG course, 2-year PG courses, and 24-month duration certification under Amity Online programs. 
          </p>
        </div>
      </div>


      <div class="faq-item py-6">
        <button class="faq-button flex justify-between items-center w-full text-left outline-none group">
          <span class="faq-question text-base md:text-md font-semibold text-gray-700 transition-all duration-300">
            Q5. What placement support do students receive after completing an online degree at Amity University online? 
          </span>
          <div class="relative w-5 h-5 flex items-center justify-center flex-shrink-0">
             <div class="absolute w-3 h-[2px] bg-[#003366] rounded-full"></div>
             <div class="faq-icon-v absolute w-[2px] h-3 bg-[#003366] rounded-full transition-transform duration-300"></div>
          </div>
        </button>
        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
          <p class="pt-4 text-gray-600 text-sm md:text-base leading-relaxed">
            The university hosts virtual job fairs and also provides placement assistance through its 500+ hiring partners and career support services.  
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<?php include "footer-content.php"; ?>
<?php include "footer.php"; ?>


<script>
(function() {

    let urlParams = new URLSearchParams(window.location.search);
    let hash = window.location.hash;

    let utms = {};

    // normal URL se
    urlParams.forEach((value, key) => {
        if(key.startsWith('utm_')){
            utms[key] = value;
        }
    });

    // hash se
    if(hash.includes('utm_')){
        let hashQuery = hash.split('?')[1];
        if(hashQuery){
            let hashParams = new URLSearchParams(hashQuery);
            hashParams.forEach((value, key) => {
                utms[key] = value;
            });
        }
    }

    // send to same page via fetch (session set karne ke liye)
    if(Object.keys(utms).length > 0){
        fetch(window.location.pathname, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(utms)
        });
    }

})();
</script>

</body>
</html>