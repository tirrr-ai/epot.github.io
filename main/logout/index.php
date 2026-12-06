<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
  $_SESSION = [];
  session_destroy();
  header('Location: ../index.html');
  exit;
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LogOut</title>
  <meta name="description"
    content="LogOut" />
  <meta property="og:title" content="LogOut" />
  <meta property="og:description"
    content="LogOut" />
  <meta property="og:type" content="website" />
  <meta name="twitter:card" content="summary_large_image" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Orbitron:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Share+Tech+Mono&family=Space+Mono:wght@400;700&display=swap"
    rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  
  <style>
    body {
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      background-color: #174D78;
      color: #ffffff;
    }

    .font-mono-voting {
      font-family: 'Share Tech Mono';
    }

    .evoting-bg {
      background:
        radial-gradient(circle at 46% 43%, rgba(92, 178, 232, 0.55) 0%, rgba(57, 136, 197, 0.35) 28%, rgba(40, 124, 181, 0.15) 52%, transparent 72%),
        radial-gradient(circle at 33% 26%, rgba(72, 162, 220, 0.35) 0%, transparent 40%),
        linear-gradient(135deg, #174D78 0%, #246da3 38%, #287CB5 68%, #3988C5 100%);
    }

    .evoting-glass-card {
      background-color: rgba(145, 196, 230, 0.52);
      background-image:
        repeating-linear-gradient(45deg,
          rgba(255, 255, 255, 0.22) 0px,
          rgba(255, 255, 255, 0.22) 1.5px,
          rgba(18, 66, 104, 0.22) 1.5px,
          rgba(18, 66, 104, 0.22) 3px),
        repeating-linear-gradient(-45deg,
          rgba(255, 255, 255, 0.18) 0px,
          rgba(255, 255, 255, 0.18) 1.5px,
          rgba(15, 58, 94, 0.2) 1.5px,
          rgba(15, 58, 94, 0.2) 3px),
        radial-gradient(circle at 38% 48%,
          rgba(232, 246, 255, 0.88) 0%,
          rgba(176, 216, 242, 0.76) 42%,
          rgba(86, 152, 201, 0.72) 78%,
          rgba(44, 108, 158, 0.78) 100%);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow:
        0 20px 50px rgba(8, 34, 58, 0.42),
        inset 0 1px 2px rgba(255, 255, 255, 0.65);
    }

    .btn-evoting-logout {
      background: linear-gradient(90deg, #0b5a91 0%, #1c82c4 28%, #47b0ed 50%, #1b80c2 72%, #0a5285 100%);
      box-shadow:
        0 4px 14px rgba(10, 52, 86, 0.4),
        inset 0 1px 1px rgba(255, 255, 255, 0.45);
    }

    .btn-evoting-logout:hover:not(:disabled) {
      filter: brightness(1.1);
      transform: scale(1.02);
      box-shadow:
        0 6px 20px rgba(14, 82, 134, 0.55),
        inset 0 1px 2px rgba(255, 255, 255, 0.6);
    }

    .btn-evoting-logout:active:not(:disabled) {
      transform: scale(0.99);
    }

    .btn-evoting-cancel {
      background-color: rgba(215, 236, 250, 0.42);
      background-image:
        repeating-linear-gradient(45deg,
          rgba(255, 255, 255, 0.25) 0px,
          rgba(255, 255, 255, 0.25) 1px,
          rgba(23, 77, 120, 0.12) 1px,
          rgba(23, 77, 120, 0.12) 2.5px),
        linear-gradient(90deg, rgba(224, 241, 252, 0.68) 0%, rgba(162, 206, 235, 0.52) 55%, rgba(114, 172, 214, 0.58) 100%);
      backdrop-filter: blur(6px);
      box-shadow: 0 4px 12px rgba(11, 49, 80, 0.2);
    }

    .btn-evoting-cancel:hover:not(:disabled) {
      background-color: rgba(255, 255, 255, 0.62);
      transform: scale(1.02);
      box-shadow: 0 6px 16px rgba(11, 49, 80, 0.28);
    }

    .btn-evoting-cancel:active:not(:disabled) {
      transform: scale(0.99);
    }

    .evoting-caption-shadow {
      text-shadow:
        -1px -1px 0 #103b5c,
        1px -1px 0 #103b5c,
        -1px 1px 0 #103b5c,
        1px 1px 0 #103b5c,
        0px 2px 4px rgba(8, 33, 54, 0.65);
    }

    @keyframes cardEnter {
      0% {
        opacity: 0;
        transform: scale(0.92) translateY(14px);
      }

      100% {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    @keyframes floatSlow {

      0%,
      100% {
        transform: translateY(0px) translateX(0px);
      }

      50% {
        transform: translateY(-8px) translateX(4px);
      }
    }

    @keyframes floatMedium {

      0%,
      100% {
        transform: translateY(0px) translateX(0px);
      }

      50% {
        transform: translateY(7px) translateX(-5px);
      }
    }

    @keyframes floatReverse {

      0%,
      100% {
        transform: translateY(0px) rotate(0deg);
      }

      50% {
        transform: translateY(-10px) rotate(2deg);
      }
    }

    @keyframes pulseGlow {

      0%,
      100% {
        opacity: 0.78;
        transform: translateY(0px) scale(1);
      }

      50% {
        opacity: 0.98;
        transform: translateY(-6px) scale(1.04);
      }
    }

    .animate-card-enter {
      animation: cardEnter 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .animate-float-slow {
      animation: floatSlow 6s ease-in-out infinite;
    }

    .animate-float-medium {
      animation: floatMedium 5s ease-in-out infinite;
    }

    .animate-float-reverse {
      animation: floatReverse 7s ease-in-out infinite;
    }

    .animate-pulse-glow {
      animation: pulseGlow 5.5s ease-in-out infinite;
    }

    @media (max-width: 639px) {
      .logout-title-image {
        position: relative;
        top: -20px;
      }
    }

    @media (prefers-reduced-motion: reduce) {

      .animate-card-enter,
      .animate-float-slow,
      .animate-float-medium,
      .animate-float-reverse,
      .animate-pulse-glow {
        animation: none !important;
      }
    }
  </style>
</head>

<body>
  <div class="min-h-screen w-full evoting-bg relative overflow-x-hidden flex flex-col justify-between select-none">
    <div
      class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[520px] h-[520px] rounded-full bg-[#4EB3EA]/20 blur-[90px]"
      aria-hidden="true"></div>

    <main
      class="flex-1 flex flex-col items-center justify-center px-6 sm:px-20 pt-2 pb-12 relative z-10 -mt-4 sm:-mt-8">
      <div class="relative z-20 flex flex-col items-center justify-center select-none mb-3 sm:mb-4">
        <h1 class="sr-only">Log-out</h1>
        <img src="Salinan dari E-VOTING 2026 (1).png" alt="Log-out"
          class="logout-title-image w-[240px] sm:w-[280px] md:w-[350px] h-auto object-contain select-none translate-y-[10px]"
          draggable="false" />
      </div>

      <div class="-mt-10 sm:-mt-8 w-full flex justify-center">
        <div class="relative w-full max-w-[344px] sm:max-w-[356px] mx-auto animate-card-enter">

          <div class="pointer-events-none select-none" aria-hidden="true">

            <div
              class="absolute -top-[70px] -left-[68px] sm:-left-[96px] w-8 h-8 sm:w-[38px] sm:h-[34px] bg-[#1DA2DF] shadow-[0_0_18px_rgba(29,162,223,0.4)] animate-float-slow z-10">
            </div>

            <div
              class="absolute -top-[22px] -left-[32px] sm:-left-[64px] w-[105px] sm:w-[128px] h-[38px] sm:h-[44px] p-[3px] shadow-[0_8px_20px_rgba(7,28,48,0.45)] animate-float-medium z-30"
              style="background: linear-gradient(135deg, #B8E2F6 0%, #65B8E3 55%, #3793C6 100%);">
              <div class="w-full h-full"
                style="background: linear-gradient(90deg, #174B73 0%, #0F3756 55%, #0A2942 100%);"></div>
            </div>

            <div
              class="absolute -top-[34px] right-[2px] sm:right-[10px] w-[52px] sm:w-[62px] h-[9px] sm:h-[11px] bg-[#F4EE96] shadow-[0_2px_10px_rgba(244,238,150,0.35)] animate-float-slow z-20">
            </div>

            <div
              class="hidden sm:block absolute -top-[120px] -right-[140px] md:-right-[185px] w-[86px] h-[86px] animate-pulse-glow z-10">
              <svg viewBox="0 0 100 100" class="w-full h-full overflow-visible">
                <defs>
                  <filter id="blurTriTopRight" x="-40%" y="-40%" width="180%" height="180%">
                    <feGaussianBlur stdDeviation="5.5" />
                  </filter>
                </defs>
                <polygon points="12,15 84,32 62,92" fill="#E8F7FF" stroke="#79C9F2" stroke-width="5"
                  filter="url(#blurTriTopRight)" opacity="0.88" />
              </svg>
            </div>

            <div
              class="absolute top-[24px] -left-[58px] sm:-left-[102px] w-[74px] sm:w-[88px] h-[74px] sm:h-[88px] animate-pulse-glow z-10">
              <svg viewBox="0 0 100 100" class="w-full h-full overflow-visible">
                <defs>
                  <filter id="blurTriLeft" x="-40%" y="-40%" width="180%" height="180%">
                    <feGaussianBlur stdDeviation="5" />
                  </filter>
                </defs>
                <polygon points="24,18 86,46 16,86" fill="#EAF8FF" stroke="#7ACAF2" stroke-width="5"
                  filter="url(#blurTriLeft)" opacity="0.86" />
              </svg>
            </div>

            <div
              class="absolute top-[42px] -right-[24px] sm:-right-[62px] w-[104px] sm:w-[128px] h-[38px] sm:h-[44px] p-[3px] shadow-[0_8px_20px_rgba(7,28,48,0.4)] animate-float-reverse z-30"
              style="background: linear-gradient(135deg, #F5EE98 0%, #A9E0BA 48%, #4FB6E6 100%);">
              <div class="w-full h-full"
                style="background: linear-gradient(90deg, #5AC0EE 0%, #277FB4 48%, #0E3554 100%);"></div>
            </div>

            <div
              class="hidden sm:block absolute top-[26px] -right-[112px] md:-right-[136px] w-[36px] h-[34px] bg-[#1DA2DF] shadow-[0_0_16px_rgba(29,162,223,0.4)] animate-float-medium z-10">
            </div>

            <div
              class="absolute top-[168px] -left-[44px] sm:-left-[118px] w-[38px] sm:w-[48px] h-[28px] sm:h-[34px] bg-[#1DA2DF] shadow-[0_0_16px_rgba(29,162,223,0.35)] animate-float-slow z-10">
            </div>

            <div
              class="absolute top-[228px] -left-[28px] sm:-left-[56px] w-[84px] sm:w-[102px] h-[16px] sm:h-[18px] p-[2.5px] shadow-[0_4px_12px_rgba(7,28,48,0.38)] animate-float-medium z-30"
              style="background: linear-gradient(90deg, #F4ED99 0%, #98DBE8 55%, #379FD6 100%);">
              <div class="w-full h-full"
                style="background: linear-gradient(90deg, #72C1E7 0%, #2D7FB3 52%, #0E3757 100%);"></div>
            </div>

            <div
              class="absolute bottom-[74px] -left-[52px] sm:-left-[168px] w-[46px] sm:w-[62px] h-[38px] sm:h-[48px] bg-[#F3EC9A] shadow-[0_4px_16px_rgba(243,236,154,0.3)] animate-float-slow z-10">
            </div>

            <div
              class="absolute bottom-[38px] -left-[34px] sm:-left-[140px] w-[125px] sm:w-[164px] h-[42px] sm:h-[50px] p-[3px] shadow-[0_10px_24px_rgba(7,28,48,0.45)] animate-float-reverse z-20"
              style="background: linear-gradient(135deg, #4AB4E4 0%, #A6DFC5 52%, #F4EE99 100%);">
              <div class="w-full h-full"
                style="background: linear-gradient(90deg, #0C3250 0%, #277CAE 48%, #6CC6EF 100%);"></div>
            </div>

            <div
              class="absolute -bottom-[42px] right-[-18px] sm:-right-[84px] w-[72px] sm:w-[86px] h-[72px] sm:h-[86px] animate-pulse-glow z-10">
              <svg viewBox="0 0 100 100" class="w-full h-full overflow-visible">
                <defs>
                  <filter id="blurTriBottom" x="-40%" y="-40%" width="180%" height="180%">
                    <feGaussianBlur stdDeviation="5" />
                  </filter>
                </defs>
                <polygon points="44,14 78,68 18,88" fill="#EAF8FF" stroke="#7ACAF2" stroke-width="5"
                  filter="url(#blurTriBottom)" opacity="0.88" />
              </svg>
            </div>
          </div>

          <div
            class="relative z-20 rounded-[22px] border-[1.5px] border-white/95 p-[7px] shadow-[0_22px_55px_rgba(6,28,48,0.45)]">
            <div
              class="evoting-glass-card rounded-[15px] border border-white/55 px-6 pt-16 pb-6 flex flex-col items-center text-center relative">
              <div
                class="absolute -top-[24px] left-1/2 -translate-x-1/2 w-[98px] h-[98px] sm:w-[104px] sm:h-[104px] rounded-full bg-white border-[1.5px] border-[#1E435E] shadow-[0_7px_16px_rgba(9,32,54,0.38)] flex items-center justify-center transition-transform duration-300 hover:scale-105 group z-30">
                <svg id="logoutDoorIcon" viewBox="0 0 64 64"
                  class="w-[58px] h-[58px] text-[#23495D] transition-transform duration-300 group-hover:translate-x-0.5"
                  fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M16 11H42C43.6569 11 45 12.3431 45 14V23" stroke="currentColor" stroke-width="4.8"
                    stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M45 40V48C45 49.6569 43.6569 51 42 51H34" stroke="currentColor" stroke-width="4.8"
                    stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M15 11.5L32.5 18.5V56.5L15 49.5V11.5Z" stroke="currentColor" stroke-width="4.6"
                    stroke-linejoin="round" fill="rgba(35, 73, 93, 0.04)" />
                  <path d="M39 31.5H54" stroke="currentColor" stroke-width="4.8" stroke-linecap="round" />
                  <path d="M48.5 25L55 31.5L48.5 38" stroke="currentColor" stroke-width="4.8" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>

                <svg id="logoutSpinnerIcon" class="hidden w-12 h-12 text-[#214B61] animate-spin"
                  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                  <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
              </div>


              <h6 id="logoutQuestionText"
                class="mt-6 mb-9 font-mono-voting font-bold text-[17.5px] sm:text-[19px] tracking-[0.05em] text-white drop-shadow-[0_2px_3px_rgba(14,54,88,0.45)]">
                Pilihan Anda Telah Terakumulasi. Terima Kasih Sudah Memilih!
              </h6>

              <div class="w-full max-w-[236px] flex flex-col gap-3 mb-7">
                <form method="post" class="w-full" onsubmit="handleLogout()">
                  <input type="hidden" name="action" value="logout" />
                  <button id="btnLogout" type="submit"
                    class="btn-evoting-logout w-full h-[48px] rounded-[9px] border-[2px] border-white font-mono-voting font-bold uppercase text-[17px] sm:text-[18px] tracking-[0.14em] text-white flex items-center justify-center gap-2.5 transition-all duration-200 cursor-pointer disabled:opacity-80 disabled:cursor-wait focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <span id="btnLogoutText">LOGOUT</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    function handleLogout() {
      var btnLogout = document.getElementById('btnLogout');
      var btnLogoutText = document.getElementById('btnLogoutText');
      var doorIcon = document.getElementById('logoutDoorIcon');
      var spinnerIcon = document.getElementById('logoutSpinnerIcon');

      btnLogout.disabled = true;
      doorIcon.classList.add('hidden');
      spinnerIcon.classList.remove('hidden');
      btnLogoutText.textContent = 'KELUAR...';
      btnLogoutText.className = 'text-[14px] tracking-[0.08em]';

    }

    function handleCancel() {
      if (window.history.length > 1) {
        window.history.back();
      }
    }
  </script>
</body>

</html>
