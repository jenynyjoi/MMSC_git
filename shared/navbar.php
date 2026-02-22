<!-- ===================== NAVBAR ===================== -->
<header>
  <nav class="fixed top-0 left-0 w-full z-50 shadow-sm transition-colors duration-300">
    <div class="flex items-center px-6 py-3 w-full max-w-screen-xl mx-auto">

      <!-- LOGO (left) -->
      <a href="./index.php" class="navbar-brand-text flex items-center gap-2 no-underline font-semibold shrink-0">
        <img src="./images/messiah logo.png" alt="logo" class="w-10 h-10 object-contain"/>
        <span class="hidden sm:inline text-sm tracking-wide uppercase">MY MESSIAH SCHOOL OF CAVITE</span>
      </a>

      <!-- NAV LINKS (center, desktop) -->
      <ul class="hidden lg:flex items-center gap-8 list-none m-0 p-0 mx-auto">

        <li><a href="#" class="nav-link-custom text-sm font-medium">Home</a></li>

        <!-- Programs Dropdown -->
        <li class="relative group">
          <button class="nav-link-custom flex items-center gap-1 text-sm font-medium bg-transparent border-none cursor-pointer p-0">
            Programs <i class="fa-solid fa-chevron-down text-xs mt-0.5"></i>
          </button>
          <ul class="dropdown-panel absolute top-full left-0 mt-2 shadow-md rounded-lg py-1 w-48 list-none p-0 z-50
                     invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150">
            <li><a href="#" class="dropdown-item-custom block px-4 py-2 text-sm">Senior High School</a></li>
            <li><a href="#" class="dropdown-item-custom block px-4 py-2 text-sm">Junior High School</a></li>
            <li><a href="#" class="dropdown-item-custom block px-4 py-2 text-sm">Elementary</a></li>
            <li><a href="#" class="dropdown-item-custom block px-4 py-2 text-sm">Pre-School</a></li>
          </ul>
        </li>

        <!-- Admission Dropdown -->
        <li class="relative group">
          <button class="nav-link-custom flex items-center gap-1 text-sm font-medium bg-transparent border-none cursor-pointer p-0">
            Admission <i class="fa-solid fa-chevron-down text-xs mt-0.5"></i>
          </button>
          <ul class="dropdown-panel absolute top-full left-0 mt-2 shadow-md rounded-lg py-1 w-52 list-none p-0 z-50
                     invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150">
            <li><a href="#" class="dropdown-item-custom block px-4 py-2 text-sm">Requirements</a></li>
            <li><a href="#" class="dropdown-item-custom block px-4 py-2 text-sm">Enrollment Process</a></li>
            <li><a href="#" class="dropdown-item-custom block px-4 py-2 text-sm">Online Application</a></li>
          </ul>
        </li>

        <li><a href="#" class="nav-link-custom text-sm font-medium">About</a></li>
      </ul>

      <!-- RIGHT: Theme Switch + Login + Hamburger -->
      <div class="flex items-center gap-3 ml-auto lg:ml-0 shrink-0">

        <!-- Theme Switch -->
        <button id="theme-btn" class="theme-switch w-9 h-9 rounded-full flex items-center justify-center transition-colors" aria-label="Toggle theme">
          <i id="moon-icon" class="fa-regular fa-moon text-sm"></i>
          <i id="sun-icon" class="fa-regular fa-sun text-sm hidden"></i>
        </button>

        <!-- Login -->
        <a href="login.php" class="login-btn hidden sm:inline-flex">Login</a>

        <!-- Hamburger (Mobile only) -->
        <button id="nav-toggle" class="lg:hidden w-9 h-9 flex items-center justify-center" aria-label="Toggle menu">
          <i id="menu-icon" class="nav__burger ri-menu-line"></i>
          <i id="close-icon" class="nav__burger ri-close-line hidden"></i>
        </button>

      </div>
    </div>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="hidden lg:hidden border-t px-4 pb-4 transition-all duration-200" style="background-color: var(--backgroundColor); border-color: var(--darkTwo);">
      <ul class="flex flex-col gap-1 mt-3 list-none p-0">
        <li><a href="#" class="nav-link-custom block py-2 text-sm">Home</a></li>

        <!-- Mobile Programs -->
        <li>
          <button onclick="toggleMobile('programs-mobile')"
            class="nav-link-custom w-full flex justify-between items-center py-2 text-sm bg-transparent border-none cursor-pointer">
            Programs <i class="fa-solid fa-chevron-down text-xs"></i>
          </button>
          <ul id="programs-mobile" class="hidden pl-4 list-none p-0">
            <li><a href="#" class="dropdown-item-custom block py-1.5 text-sm">Senior High School</a></li>
            <li><a href="#" class="dropdown-item-custom block py-1.5 text-sm">Junior High School</a></li>
            <li><a href="#" class="dropdown-item-custom block py-1.5 text-sm">Elementary</a></li>
            <li><a href="#" class="dropdown-item-custom block py-1.5 text-sm">Pre-School</a></li>
          </ul>
        </li>

        <!-- Mobile Admission -->
        <li>
          <button onclick="toggleMobile('admission-mobile')"
            class="nav-link-custom w-full flex justify-between items-center py-2 text-sm bg-transparent border-none cursor-pointer">
            Admission <i class="fa-solid fa-chevron-down text-xs"></i>
          </button>
          <ul id="admission-mobile" class="hidden pl-4 list-none p-0">
            <li><a href="#" class="dropdown-item-custom block py-1.5 text-sm">Requirements</a></li>
            <li><a href="#" class="dropdown-item-custom block py-1.5 text-sm">Enrollment Process</a></li>
            <li><a href="#" class="dropdown-item-custom block py-1.5 text-sm">Online Application</a></li>
          </ul>
        </li>

        <li><a href="#" class="nav-link-custom block py-2 text-sm">About</a></li>
        <li class="mt-2"><a href="login.php" class="login-btn">Login</a></li>
      </ul>
    </div>

  </nav>
</header>