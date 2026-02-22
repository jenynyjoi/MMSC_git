<?php include('shared/header.php'); ?>

<body class="light">

  <?php include('shared/navbar.php'); ?>

  <main>

    <!-- HERO / LANDING -->
    <section id="landingPage">
      <h2>Empowering Students for a <span>Brighter Tomorrow</span></h2>
      <p>Quality education. Innovative learning. Endless possibilities.</p>
      <div class="landing-btn">
        <a href="" class="btn primary">Apply Now</a>
        <a href="" class="btn outline">Explore Programs</a>
      </div>
      <div class="carousel-dots">
        <span class="dot active" data-index="0"></span>
        <span class="dot" data-index="1"></span>
        <span class="dot" data-index="2"></span>
      </div>
    </section>

    <!-- FULL PHOTO STRIP -->
    <section class="full-photo">
      <img src="./images/bg messiah.jpg" alt="My Messiah School of Cavite">
    </section>

    <!-- Cards -->
    <section id="cards" class="py-12 bg-[var(--backgroundColor)]">
      <div class="container mx-auto px-4">
        <h3 class="mb-8 text-2xl font-bold text-[var(--empText)]">Programs</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

          <!-- Pre School -->
          <div class="flex flex-col bg-[var(--cardBg)] rounded-xl shadow-md h-full overflow-hidden">
            <div class="h-2 bg-[#0d4c8f]"></div>
            <div class="p-6 text-left flex-1">
              <h5 class="text-lg font-bold mb-1 text-[var(--darkText)]">Pre School</h5>
              <small class="text-[var(--darkOne)] text-sm font-medium">Early childhood education</small>
              <p class="mt-3 text-sm text-[var(--darkText)]">A fun and nurturing environment that sparks curiosity and builds foundational skills for lifelong learning.</p>
            </div>
            <div class="px-6 py-5 border-t border-black/[0.08] text-center">
              <a href="#" class="inline-block rounded-full px-5 py-1.5 text-sm border border-[var(--darkText)] text-[var(--darkText)] bg-transparent transition-all duration-300 hover:bg-black/[0.05]">Read More</a>
            </div>
          </div>

          <!-- Elementary -->
          <div class="flex flex-col bg-[var(--cardBg)] rounded-xl shadow-md h-full overflow-hidden">
            <div class="h-2 bg-[#0d4c8f]"></div>
            <div class="p-6 text-left flex-1">
              <h5 class="text-lg font-bold mb-1 text-[var(--darkText)]">Elementary</h5>
              <small class="text-[var(--darkOne)] text-sm font-medium">Primary Education (Grades 1–6)</small>
              <p class="mt-3 text-sm text-[var(--darkText)]">Comprehensive academic program that strengthens literacy, numeracy, and creativity in young learners.</p>
            </div>
            <div class="px-6 py-5 border-t border-black/[0.08] text-center">
              <a href="#" class="inline-block rounded-full px-5 py-1.5 text-sm border border-[var(--darkText)] text-[var(--darkText)] bg-transparent transition-all duration-300 hover:bg-black/[0.05]">Read More</a>
            </div>
          </div>

          <!-- Junior High -->
          <div class="flex flex-col bg-[var(--cardBg)] rounded-xl shadow-md h-full overflow-hidden">
            <div class="h-2 bg-[#0d4c8f]"></div>
            <div class="p-6 text-left flex-1">
              <h5 class="text-lg font-bold mb-1 text-[var(--darkText)]">Junior High School</h5>
              <small class="text-[var(--darkOne)] text-sm font-medium">Lower Secondary (Grades 7–10)</small>
              <p class="mt-3 text-sm text-[var(--darkText)]">Academic program that strengthens literacy, numeracy, and creativity in learners.</p>
            </div>
            <div class="px-6 py-5 border-t border-black/[0.08] text-center">
              <a href="#" class="inline-block rounded-full px-5 py-1.5 text-sm border border-[var(--darkText)] text-[var(--darkText)] bg-transparent transition-all duration-300 hover:bg-black/[0.05]">Read More</a>
            </div>
          </div>

          <!-- Senior High -->
          <div class="flex flex-col bg-[var(--cardBg)] rounded-xl shadow-md h-full overflow-hidden">
            <div class="h-2 bg-[#0d4c8f]"></div>
            <div class="p-6 text-left flex-1">
              <h5 class="text-lg font-bold mb-1 text-[var(--darkText)]">Senior High School</h5>
              <small class="text-[var(--darkOne)] text-sm font-medium">Upper Secondary (Grades 11–12)</small>
              <p class="mt-3 text-sm text-[var(--darkText)]">Focused academic and technical programs to prepare students for college.</p>
              <p class="text-sm text-[var(--darkText)]">
                <strong>Academic:</strong> STEM, ABM, HUMSS <br>
                <strong>TVL:</strong> Tourism, Cookery, ICT, IA, BPP
              </p>
            </div>
            <div class="px-6 py-5 border-t border-black/[0.08] text-center">
              <a href="#" class="inline-block rounded-full px-5 py-1.5 text-sm border border-[var(--darkText)] text-[var(--darkText)] bg-transparent transition-all duration-300 hover:bg-black/[0.05]">Read More</a>
            </div>
          </div>

        </div>
      </div>
    </section>

  </main>

  <?php include('shared/footer.php'); ?>

</body>