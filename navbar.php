<!-- Header -->
<header class="fixed top-0 w-full bg-white shadow-md z-50">
  <div class="max-w-[1150px] mx-auto flex items-center justify-between px-4 py-3">

    <!-- Left: Logos -->
    <div class="flex items-center justify-between w-full md:w-auto">

      <!-- SODE Logo -->
      <a href="#" class="w-[50px] order-3 md:order-1">
        <img src="assets/img/sode-icon.png" class="w-full">
      </a>

      <!-- Divider -->
      <div class="hidden md:block w-[1px] h-[45px] bg-gray-300 order-2 mx-3"></div>

      <!-- Amity Logo -->
      <a href="#" class="w-[140px] order-1 md:order-3">
        <img src="assets/img/Amity-online-logo.png" class="w-full">
      </a>

    </div>

    <!-- Right: Text -->
    <!-- <h2 class="hidden md:block text-lg md:text-xl font-semibold text-gray-800">
      Admission Open 2026
    </h2> -->

    <button onclick="handleGiftClick()" class="hidden md:block md:flex items-center gap-2 bg-[#25D366] text-white px-4 py-2 rounded-[10px] shadow-lg group relative overflow-hidden active:scale-95 transition-transform">
    <div class="w-[30px] h-[30px] bg-white rounded-full flex items-center justify-center animate-icon-pulse flex-shrink-0">
        <img src="assets/img/gift.gif" class="w-[30px] h-[30px] rounded-full" alt="Gift Icon">
    </div>
    <span class="text-[20px] md:text-[14px] font-bold tracking-wide transition-all">
        Scholarship Coupon Code
    </span>
    <div class="absolute inset-0 w-full h-full animate-shimmer"></div>
    </button>

  </div>
</header>


<style>
  /* 1. Gift Icon Pulse Animation */
  @keyframes iconPulse {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
    70% { transform: scale(1.05); box-shadow: 0 0 0 8px rgba(255, 255, 255, 0); }
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
  }

  /* 2. Shimmer Line Animation */
  @keyframes shimmer {
    from { transform: translateX(-150%) skewX(-15deg); }
    to { transform: translateX(150%) skewX(-15deg); }
  }

  /* Assign Animations to Classes */
  .animate-icon-pulse {
    animation: iconPulse 2s infinite ease-in-out;
  }

  .animate-shimmer {
    background: linear-gradient(
      to right,
      transparent 0%,
      rgba(255, 255, 255, 0.2) 30%, /* Shiny White Line Color */
      rgba(255, 255, 255, 0.6) 50%,
      rgba(255, 255, 255, 0.2) 70%,
      transparent 100%
    );
    animation: shimmer 1.8s infinite linear; /* Fast shimmer every 1.8s */
  }

  /* Smooth Shimmer on Hover - Fast effect */
  .group:hover .animate-shimmer {
    animation-duration: 1.2s; /* Hover pe tezi se gujregi line */
  }
</style>