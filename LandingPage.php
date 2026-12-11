<?php 
session_start(); 
date_default_timezone_set('Asia/Manila');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EyeSync Optical Clinic</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <style>
    [x-cloak] { display: none !important; }
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
    html {
      scroll-behavior: smooth;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: #e3f0e9;
    }
    .nav-link {
      position: relative;
    }
    .nav-link:after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -2px;
      left: 0;
      background-color: #aabf8b;
      transition: width 0.3s ease;
    }
    .nav-link:hover:after {
      width: 100%;
    }
    .product-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px -5px rgba(42, 100, 74, 0.2);
    }

    /* login */
    .login-card {
      border: 1px solid #aabf8b;
      box-shadow: 0 10px 25px -5px rgba(42, 100, 74, 0.1);
    }
    .login-card:hover {
      box-shadow: 0 10px 25px -5px rgba(42, 100, 74, 0.2);
    }
    
  </style>
</head>
<body class="text-[#2f4f4f]">

  <!-- Header -->
  <header class="bg-[#2f4f4f] shadow-lg fixed top-0 left-0 right-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
      <div class="flex items-center space-x-2">
        <img id="openLoginModal" src="assets/img/logo.png" alt="Eye Icon" class="h-10 w-auto align-middle">
        <h1 class="text-xl font-bold text-white align-middle">EyeSync</h1>
      </div>
      <nav class="space-x-8 hidden md:block">
        <a href="#hero" class="nav-link text-white hover:text-[#aabf8b] transition">Home</a>
        <a href="#about" class="nav-link text-white hover:text-[#aabf8b] transition">About</a>
        <a href="#services" class="nav-link text-white hover:text-[#aabf8b] transition">Services</a>
        <a href="#gallery" class="nav-link text-white hover:text-[#aabf8b] transition">Products</a>
        <a href="#book" class="nav-link text-white hover:text-[#aabf8b] transition">Book</a>
        <a href="#location" class="nav-link text-white hover:text-[#aabf8b] transition">Location</a>
      </nav>
      <button id="menuBtn" class="text-white text-2xl md:hidden">
        <i class="fas fa-bars"></i>
      </button>
    </div>
    <div id="mobileMenu" class="md:hidden hidden px-4 pb-4 space-y-3 bg-[#2f4f4f]">
      <a href="#hero" class="block text-white hover:text-[#aabf8b] transition"><i class="fas fa-home mr-2"></i>Home</a>
      <a href="#about" class="block text-white hover:text-[#aabf8b] transition"><i class="fas fa-info-circle mr-2"></i>About</a>
      <a href="#services" class="block text-white hover:text-[#aabf8b] transition"><i class="fas fa-concierge-bell mr-2"></i>Services</a>
      <a href="#gallery" class="block text-white hover:text-[#aabf8b] transition"><i class="fas fa-glasses mr-2"></i>Products</a>
      <a href="#book" class="block text-white hover:text-[#aabf8b] transition"><i class="fas fa-calendar-alt mr-2"></i>Book</a>
      <a href="#location" class="block text-white hover:text-[#aabf8b] transition"><i class="fas fa-map-marker-alt mr-2"></i>Location</a>
    </div>
  </header>

  <!-- main -->
  <section id="hero" class="relative pt-32 min-h-screen flex items-center justify-center px-4 overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="assets/img/main.jpg" alt="Green Blur Background" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-br from-[#d2f0d2]/60 to-[#aabf8b]/60 backdrop-blur-sm"></div>
    </div>
    <div class="relative z-10 text-center max-w-3xl space-y-6">
      <div class="flex justify-center">
        <img src="assets/img/logo1.png" alt="Eye Icon" class="h-20 w-auto mb-4">
      </div>
      <h1 class="text-5xl font-bold text-[#2f4f4f]">EyeSync Optical Clinic</h1>
      <p class="text-xl text-[#214436]">
        Your vision, our priority. Trusted eye care with modern technology and personalized service.
      </p>
      <a href="#book" class="inline-block bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-8 py-3 rounded-lg font-medium transition-all">
        <i class="fas fa-calendar-check mr-2"></i>Book an Appointment
      </a>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="py-20 px-6 bg-white">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-[#2f4f4f] mb-4">Why Choose EyeSync?</h2>
        <div class="w-20 h-1 bg-[#4a7c59] mx-auto"></div>
        <p class="text-[#214436] max-w-2xl mx-auto mt-4">
          We combine expert eye care with cutting-edge diagnostic tools to help you see clearly and live fully.
        </p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-[#f8faf7] p-8 rounded-xl shadow-md border border-[#aabf8b] transition-all hover:shadow-lg">
          <div class="text-[#4a7c59] text-4xl mb-4">
            <i class="fas fa-eye"></i>
          </div>
          <h3 class="text-xl font-bold text-[#2f4f4f]">Comprehensive Exams</h3>
          <p class="text-[#214436] mt-3">Accurate vision assessments from certified optometrists using state-of-the-art equipment.</p>
        </div>
        
        <div class="bg-[#f8faf7] p-8 rounded-xl shadow-md border border-[#aabf8b] transition-all hover:shadow-lg">
          <div class="text-[#4a7c59] text-4xl mb-4">
            <i class="fas fa-glasses"></i>
          </div>
          <h3 class="text-xl font-bold text-[#2f4f4f]">Premium Eyewear</h3>
          <p class="text-[#214436] mt-3">Stylish frames and top-tier lenses from leading brands to match your lifestyle.</p>
        </div>
        <div class="bg-[#f8faf7] p-8 rounded-xl shadow-md border border-[#aabf8b] transition-all hover:shadow-lg">
          <div class="text-[#4a7c59] text-4xl mb-4">
            <i class="fas fa-microscope"></i>
          </div>
          <h3 class="text-xl font-bold text-[#2f4f4f]">Modern Technology</h3>
          <p class="text-[#214436] mt-3">Digital eye tests, retinal imaging, and precision lens fitting for optimal results.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Modern Services Section -->
  <section id="services" class="py-20 px-6 bg-[#f0f7f3]">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
        <div class="inline-block px-4 py-1 bg-[#e3f0e9] rounded-full text-[#4a7c59] font-medium mb-4">
          Our Services
        </div>
        <h2 class="text-4xl font-bold text-[#2f4f4f] mb-4">Comprehensive <span class="text-[#4a7c59]">Eye Care</span></h2>
        <p class="text-[#214436] max-w-2xl mx-auto">
          From routine exams to specialized treatments, we provide complete vision solutions
        </p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Service 1 -->
        <div class="group relative overflow-hidden rounded-2xl shadow-lg h-96">
          <img src="assets/img/service1.jpg" alt="Eye Exam" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-[#2f4f4f]/90 via-[#2f4f4f]/30 to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <div class="text-[#aabf8b] text-sm mb-2">VISION ASSESSMENT</div>
            <h3 class="text-2xl font-bold mb-2">Precision Eye Examination</h3>
            <p class="mb-4 opacity-90">Utilizing modern equipment for accurate diagnosis and personalized vision solutions.</p>
          </div>
        </div>
        
        <!-- Service 2 -->
        <div class="group relative overflow-hidden rounded-2xl shadow-lg h-96">
          <img src="assets/img/service2.jpg" alt="Glasses" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-[#2f4f4f]/90 via-[#2f4f4f]/30 to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <div class="text-[#aabf8b] text-sm mb-2">VISION CARE</div>
            <h3 class="text-2xl font-bold mb-2">Pediatric Vision Testing</h3>
            <p class="mb-4 opacity-90">Gentle and thorough eye examinations for all ages.</p>
          </div>
        </div>
        
        <!-- Service 3 -->
        <div class="group relative overflow-hidden rounded-2xl shadow-lg h-96">
          <img src="assets/img/service3.jpg" alt="Contacts" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
          <div class="absolute inset-0 bg-gradient-to-t from-[#2f4f4f]/90 via-[#2f4f4f]/30 to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <div class="text-[#aabf8b] text-sm mb-2">DIAGNOSTICS</div>
            <h3 class="text-2xl font-bold mb-2">Comprehensive Eye Examination</h3>
            <p class="mb-4 opacity-90">Accurate assessments for personalized vision care.y</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery Products Section -->
  <section id="gallery" class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
        <div class="inline-block px-4 py-1 bg-[#e3f0e9] rounded-full text-[#4a7c59] font-medium mb-4 shadow-sm">
          Our Collections
        </div>
        <h2 class="text-4xl font-bold text-[#2f4f4f] mb-4">Premium <span class="text-[#4a7c59]">Eyewear</span></h2>
        <p class="text-[#214436] max-w-2xl mx-auto text-lg">
          Discover frames that combine cutting-edge technology with exceptional style
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Product Card 1 -->
        <div class="product-card group relative overflow-hidden bg-white rounded-xl shadow-lg border border-[#aabf8b]/30 transition-all duration-300 hover:shadow-xl" data-category="classic">
          <div class="relative h-64 overflow-hidden">
            <img src="assets/img/frame1.jpg" alt="Classic Frames" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-[#2f4f4f]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          </div>
          <div class="p-5">
            <div class="flex justify-between items-start">
              <div>
                <h3 class="text-lg font-semibold text-[#2f4f4f] mb-1">Classic Frames</h3>
                <p class="text-sm text-[#214436] mb-2">Timeless designs for every occasion</p>
              </div>
              <div class="flex items-center space-x-1 text-yellow-400 text-sm">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-[#4a7c59] font-bold">₱2,499</span>
            </div>
          </div>
        </div>

        <!-- Product Card 2 -->
        <div class="product-card group relative overflow-hidden bg-white rounded-xl shadow-lg border border-[#aabf8b]/30 transition-all duration-300 hover:shadow-xl" data-category="classic">
          <div class="relative h-64 overflow-hidden">
            <img src="assets/img/frame1.jpg" alt="Classic Frames" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-[#2f4f4f]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          </div>
          <div class="p-5">
            <div class="flex justify-between items-start">
              <div>
                <h3 class="text-lg font-semibold text-[#2f4f4f] mb-1">Classic Frames</h3>
                <p class="text-sm text-[#214436] mb-2">Timeless designs for every occasion</p>
              </div>
              <div class="flex items-center space-x-1 text-yellow-400 text-sm">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-[#4a7c59] font-bold">₱2,499</span>
            </div>
          </div>
        </div>

        <!-- Product Card 3 -->
        <div class="product-card group relative overflow-hidden bg-white rounded-xl shadow-lg border border-[#aabf8b]/30 transition-all duration-300 hover:shadow-xl" data-category="classic">
          <div class="relative h-64 overflow-hidden">
            <img src="assets/img/frame1.jpg" alt="Classic Frames" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-[#2f4f4f]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          </div>
          <div class="p-5">
            <div class="flex justify-between items-start">
              <div>
                <h3 class="text-lg font-semibold text-[#2f4f4f] mb-1">Classic Frames</h3>
                <p class="text-sm text-[#214436] mb-2">Timeless designs for every occasion</p>
              </div>
              <div class="flex items-center space-x-1 text-yellow-400 text-sm">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-[#4a7c59] font-bold">₱2,499</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- book appointment -->
  <section id="book" class="relative pt-32 min-h-screen flex items-center px-4 overflow-hidden">
    <div class="absolute inset-0 z-0 overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-[#4a7c59]/30 via-[#aabf8b]/40 to-[#d2f0d2]/50 animate-gradient-shift"></div>
      <div class="absolute inset-0 bg-[url('assets/img/eye-pattern.svg')] opacity-10"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div class="space-y-6">
        <h1 class="text-5xl md:text-6xl font-bold text-[#2f4f4f] leading-tight">
          Vision Care <br>
          <span class="text-[#4a7c59]">Reimagined</span>
        </h1>
        <p class="text-xl text-[#214436] max-w-lg">
          Expertly guiding your path to perfect sight with personalized care and advanced diagnostics, redefining optical excellence in Lapu Lapu City
        </p>
        <div class="flex flex-wrap gap-4">
          <a href="appointment.php" class="bg-[#4a7c59] hover:bg-[#3a6a49] text-white px-8 py-3 rounded-lg font-medium transition-all flex items-center group">
            <span>Book an Appointment</span>
            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
          </a>
          <a href="#services" class="border-2 border-[#4a7c59] text-[#2f4f4f] hover:bg-[#4a7c59]/10 px-8 py-3 rounded-lg font-medium transition-all">
            Our Services
          </a>
        </div>
      </div>
      
      <div class="relative hidden lg:block">
        <div class="relative aspect-square w-full max-w-xl ml-auto">
          <div class="absolute inset-0 bg-[#4a7c59] rounded-full blur-3xl opacity-20 animate-pulse"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Optometrist Section -->
  <section id="optometrist" class="py-20 px-6 bg-[#e3f0e9]">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
        <div class="inline-block px-4 py-1 bg-white rounded-full text-[#4a7c59] font-medium mb-4 shadow-sm">
          Our Leadership
        </div>
        <h2 class="text-4xl font-bold text-[#2f4f4f] mb-4">Meet Our <span class="text-[#4a7c59]">Founder & Lead Optometrist</span></h2>
        <p class="text-[#214436] max-w-2xl mx-auto">
          Driven by a passion for eye health, our founder brings years of expertise and a commitment to exceptional care.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="relative">
          <div class="relative aspect-square max-w-md mx-auto">
            <div class="absolute -inset-4 bg-[#aabf8b] rounded-2xl rotate-6 opacity-20"></div>
            <div class="absolute -inset-2 bg-[#4a7c59] rounded-xl rotate-3 opacity-10"></div>
            <img src="assets/img/p2.png" alt="Dr. Maria Santos, Optometrist"
                class="relative z-10 w-full h-full object-cover rounded-xl shadow-2xl border-4 border-white">
          </div>
          
          <div x-data="{ openCert: false, certSrc: '' }">
            <div class="flex justify-center mt-8 space-x-4">
              <div @click="certSrc = 'assets/img/cert.jpg'; openCert = true"
                  class="bg-white p-3 rounded-full shadow-md border border-[#aabf8b] cursor-pointer hover:scale-105 transition-transform">
                <img src="assets/img/cert.jpg" alt="Certification" class="w-10 h-10">
              </div>
              <div @click="certSrc = 'assets/img/cert.jpg'; openCert = true"
                  class="bg-white p-3 rounded-full shadow-md border border-[#aabf8b] cursor-pointer hover:scale-105 transition-transform">
                <img src="assets/img/cert.jpg" alt="Certification" class="w-10 h-10">
              </div>
              <div @click="certSrc = 'assets/img/cert.jpg'; openCert = true"
                  class="bg-white p-3 rounded-full shadow-md border border-[#aabf8b] cursor-pointer hover:scale-105 transition-transform">
                <img src="assets/img/cert.jpg" alt="Certification" class="w-10 h-10">
              </div>
            </div>

            <div x-show="openCert" x-cloak x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"@click.away="openCert = false">
              <div class="bg-white p-4 rounded-lg shadow-lg max-w-md w-full">
                <button class="float-right text-3xl text-gray-600 hover:text-red-500" @click="openCert = false">&times;</button>
                <img :src="certSrc" alt="Certificate" class="w-full mt-4 rounded">
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-6">
          <h3 class="text-2xl font-bold text-[#2f4f4f]">Dr. Rachel Joy V. Mabanag, <span class="text-[#4a7c59]">OD</span></h3>
          <div class="flex items-center space-x-2 text-[#4a7c59]">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <span class="text-[#214436] ml-2">5.0 (240+ reviews)</span>
          </div>
          
          <p class="text-[#214436]">
            As the proud owner and lead optometrist, Dr. Rachel brings over 15 years of experience in optometry.
            She completed her Doctor of Optometry degree at the University of the Philippines and regularly attends international
            conferences to stay updated with the latest advancements in eye care, ensuring our clinic remains at the forefront of vision health in Lapu Lapu City.
          </p>
          
          <div class="space-y-4">
            <div class="flex items-start">
              <div class="text-[#4a7c59] mt-1 mr-3">
                <i class="fas fa-check-circle"></i>
              </div>
              <div>
                <h4 class="font-semibold text-[#2f4f4f]">Specializations</h4>
                <p class="text-[#214436] text-sm">Optometry</p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="text-[#4a7c59] mt-1 mr-3">
                <i class="fas fa-graduation-cap"></i>
              </div>
              <div>
                <h4 class="font-semibold text-[#2f4f4f]">Education</h4>
                <p class="text-[#214436] text-sm">Doctor of Optometry, University of the Philippines</p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="text-[#4a7c59] mt-1 mr-3">
                <i class="fas fa-language"></i>
              </div>
              <div>
                <h4 class="font-semibold text-[#2f4f4f]">Languages</h4>
                <p class="text-[#214436] text-sm">English, Tagalog, Cebuano</p>
              </div>
            </div>
          </div>
          
          <div class="pt-4">
            <a href="#book" class="inline-flex items-center px-6 py-3 bg-[#4a7c59] hover:bg-[#3a6a49] text-white rounded-lg transition-all group">
              <span>Book with Dr. Santos</span>
              <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Location / Map -->
  <section id="location" class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-[#2f4f4f] mb-4">Visit Our Clinic</h2>
        <div class="w-20 h-1 bg-[#4a7c59] mx-auto"></div>
        <p class="text-[#214436] max-w-2xl mx-auto mt-4">
          We're conveniently located with alot of parking and easy access to public transportation
        </p>
      </div>
      
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div class="rounded-xl overflow-hidden shadow-lg border border-[#aabf8b] h-96">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3925.3252923684254!2d123.99418667451198!3d10.31583066752163!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a9976efde01e1f%3A0x65341c376c0f160a!2sMabanag%20Optical%20Clinic!5e0!3m2!1sen!2sph!4v1744477215522!5m2!1sen!2sph" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
        
        <div class="flex flex-col justify-center">
          <div class="space-y-6">
            <div class="flex items-start">
              <div class="text-[#4a7c59] text-xl mr-4 mt-1">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div>
                <h3 class="text-xl font-bold text-[#2f4f4f] mb-1">Our Location</h3>
                <p class="text-[#214436]">All A's Arcade, Saac II, New Road<br>Lapu-lapu City, Cebu 6015</p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="text-[#4a7c59] text-xl mr-4 mt-1">
                <i class="fas fa-clock"></i>
              </div>
              <div>
                <h3 class="text-xl font-bold text-[#2f4f4f] mb-1">Operating Hours</h3>
                <p class="text-[#214436]">
                  Monday-Saturday: 10:00 AM - 6:00 PM<br>
                  Wednesday: 10:00 AM - 5:30 PM<br>
                </p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="text-[#4a7c59] text-xl mr-4 mt-1">
                <i class="fas fa-phone-alt"></i>
              </div>
              <div>
                <h3 class="text-xl font-bold text-[#2f4f4f] mb-1">Contact Us</h3>
                <p class="text-[#214436]">
                  Phone: 0932-101-3854<br>
                  Phone: 0991-206-7165<br>
                  Email: mabanag.optical@gmail.com
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Login Modal -->
  <div id="loginModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black bg-opacity-50"></div>
    <div class="flex items-center justify-center min-h-screen">
      <div class="relative w-full max-w-md bg-white p-8 rounded-xl login-card transition-all mx-4">
        <button id="closeLoginModal" class="absolute top-4 right-4 text-gray-500 hover:text-[#FF6B6B]">
          <i class="fas fa-times text-xl"></i>
        </button>
        
        <div class="text-center mb-8">
          <div class="flex justify-center mb-4">
            <i class="fas fa-user-lock text-4xl text-[#4a7c59]"></i>
          </div>
          <h2 class="text-2xl font-bold text-[#2f4f4f]">EyeSync Login</h2>
          <p class="text-[#214436] mt-2">Please enter your credentials</p>
        </div>
        
        <form method="POST" action="processor/login.php" class="space-y-6" id="loginForm">
          <div>
            <label class="block text-sm font-medium text-[#2f4f4f] mb-1">
              <i class="fas fa-user text-xs text-[#4a7c59] mr-1"></i> Username or Email
            </label>
            <input type="text" name="username" 
              class="mt-1 block w-full px-4 py-3 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] transition-all" 
              placeholder="Enter your username or email"
              required>
          </div>

          <div>
            <label class="block text-sm font-medium text-[#2f4f4f] mb-1">
              <i class="fas fa-lock text-xs text-[#4a7c59] mr-1"></i> Password
            </label>
            <input type="password" name="password" 
              class="mt-1 block w-full px-4 py-3 border border-[#aabf8b] rounded-lg focus:ring-2 focus:ring-[#4a7c59] focus:border-[#4a7c59] transition-all" 
              placeholder="Enter your password"
              required>
          </div>

          <button type="submit" 
            class="w-full py-3 bg-[#4a7c59] hover:bg-[#3a6a49] text-white font-semibold rounded-lg transition-all flex items-center justify-center">
            <i class="fas fa-sign-in-alt mr-2"></i> Log In
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-[#2f4f4f] text-white py-12 px-6">
    <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center mb-4">
            <i class="fas fa-eye text-2xl text-[#aabf8b] mr-2"></i>
            <h3 class="text-xl font-bold">EyeSync</h3>
          </div>
          <p class="text-[#aabf8b] text-sm">
            Your trusted partner for comprehensive eye care and premium eyewear solutions.
          </p>
        </div>
        
        <div>
          <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
          <ul class="space-y-2">
            <li><a href="#hero" class="text-[#aabf8b] hover:text-white transition">Home</a></li>
            <li><a href="#services" class="text-[#aabf8b] hover:text-white transition">Services</a></li>
            <li><a href="#gallery" class="text-[#aabf8b] hover:text-white transition">Products</a></li>
            <li><a href="#book" class="text-[#aabf8b] hover:text-white transition">Book Appointment</a></li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-lg font-semibold mb-4">Contact</h4>
          <ul class="space-y-2 text-[#aabf8b]">
            <li class="flex items-center">
              <i class="fas fa-map-marker-alt mr-2"></i> All A's Arcade, Saac II, New Road, Lapu-lapu City, Cebu 6015
            </li>
            <li class="flex items-center">
              <i class="fas fa-phone-alt mr-2"></i> 0932-101-3854 or 0991-206-7165
            </li>
            <li class="flex items-center">
              <i class="fas fa-envelope mr-2"></i> mabanag.optical@gmail.com
            </li>
          </ul>
        </div>
        
        <div>
          <h4 class="text-lg font-semibold mb-4">Follow Us</h4>
          <div class="flex space-x-4">
            <a href="https://www.facebook.com/share/16cVcjjcLo/" class="text-[#aabf8b] hover:text-white text-xl transition">
              <i class="fab fa-facebook-f"></i>
            </a>
          </div>
        </div>
      </div>
      
      <div class="border-t border-[#4a7c59] mt-8 pt-8 text-center text-sm text-[#aabf8b]">
        © 2025 EyeSync Optical Clinic. All rights reserved.
      </div>
    </div>
  </footer>

  <script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    
    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
    
    // mobile view
    document.querySelectorAll('#mobileMenu a').forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
      });
    });
    
    // Smooth scrolling for all links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
          window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: 'smooth'
          });
        }
      });
    });

    // Login Modal functionality
    const loginModal = document.getElementById('loginModal');
    const openLoginModal = document.getElementById('openLoginModal');
    const closeLoginModal = document.getElementById('closeLoginModal');

    openLoginModal.addEventListener('click', () => {
      loginModal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    });

    closeLoginModal.addEventListener('click', () => {
      loginModal.classList.add('hidden');
      document.body.style.overflow = 'auto';
    });

    // ubmission handling
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const username = document.querySelector('input[name="username"]').value;
        
        // Show loading state
        Swal.fire({
            title: 'Logging in as ' + username,
            text: "Please wait while we authenticate your credentials...",
            icon: 'info',
            showConfirmButton: false,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Submit via AJAX
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Error',
                    text: data.error,
                    confirmButtonColor: '#4a7c59',
                    customClass: {
                        popup: 'border border-[#aabf8b]'
                    }
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred during login. Please try again.',
                confirmButtonColor: '#4a7c59'
            });
        });
    });

    // Check for error in URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');

    if (error) {
      loginModal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
      
      Swal.fire({
        icon: 'error',
        title: 'Login Error',
        text: error,
        confirmButtonColor: '#4a7c59',
        customClass: {
          popup: 'border border-[#aabf8b]'
        }
      });
      
      const cleanUrl = window.location.href.split('?')[0];
      window.history.replaceState({}, document.title, cleanUrl);
    }
  </script>
</body>
</html>