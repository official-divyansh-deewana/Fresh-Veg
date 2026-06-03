<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fresh Veg - Premium Organic Indian Market</title>
  
  <!-- SEO Meta Tags -->
  <meta name="description" content="Fresh Veg - Order premium quality fresh organic vegetables and fruits online. Sourced locally, delivered instantly to your doorstep. Indian organic market style.">
  <meta name="keywords" content="organic vegetables, fresh fruits, order vegetables online, Indian vegetable market, fresh local grocery, subzi delivery">
  <meta name="author" content="Fresh Veg">
  
  <!-- Tailwind CSS Play CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Tailwind CSS Configuration Custom Settings -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {
              DEFAULT: '#2D5A27', // Forest Green
              dark: '#1B3A17',    // Deep Pine Forest
              light: '#4F8A3A',   // Leaf Green
            },
            accent: {
              DEFAULT: '#D4A373', // Clay Gold
              light: '#F9FAF7',   // Frosted White Cream
              dark: '#B88B58',    // Deep Ochre Clay
            },
            freshGreen: '#4F8A3A', // Leaf Green
            limeFresh: '#8CC152',  // Soft Leaf Green
            terracotta: '#D4A373',  // Clay Gold
            cream: '#F9FAF7',      // Frosted White Cream
            clay: '#B88B58',       // Soil Clay Brown
          },
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Outfit', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <!-- AOS Animation CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  
  <!-- Custom Style Sheet -->
  <link href="style.css" rel="stylesheet">
  
  <!-- GSAP Core Library for micro-interactions -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  
  <!-- Lucide Script Pack -->
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#F9FAF7] organic-pattern text-stone-800 antialiased font-sans flex flex-col min-h-screen selection:bg-primary/20 selection:text-primary">

  <!-- TOP INFO ALERTER & BANNER -->
  <div class="bg-primary-dark text-accent-light text-[11px] sm:text-xs py-2 px-4 shadow-sm z-50 relative border-b border-primary-light/20 font-medium tracking-wide">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-1">
      <div class="flex items-center gap-2">
        <span class="flex h-2 w-2 rounded-full bg-limeFresh animate-ping"></span>
        <span>🇮🇳 Farm-To-Table Organic Produce • Subzi Direct from Indian Farmers</span>
      </div>
      <div class="flex items-center gap-4 text-[11px] sm:text-xs">
        <a href="tel:+918882829982" class="hover:text-amber-300 transition-colors flex items-center gap-1">
          <i data-lucide="phone-call" class="w-3.5 h-3.5"></i> +91 88828 29982
        </a>
        <span class="hidden md:inline">|</span>
        <span class="hidden md:flex items-center gap-1">
          <i data-lucide="clock" class="w-3.5 h-3.5"></i> Daily Fresh Dispatch: 6:00 AM - 11:30 AM
        </span>
      </div>
    </div>
  </div>

  <!-- STICKY GLASSMORPHIC HEADER -->
  <header id="navbar-header" class="glass-header w-full sticky top-0 z-40 transition-all duration-300 py-4 sm:py-5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between">
        
        <!-- Premium Brand Logo -->
        <a href="/" class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-primary/20 rounded-lg">
          <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gradient-to-tr from-primary via-primary-light to-limeFresh flex items-center justify-center text-white shadow-lg shadow-primary/20 transition-transform duration-300 group-hover:scale-105">
            <!-- Custom Styled SVG Vegan Salad Logo -->
            <svg class="w-6 h-6 sm:w-7 sm:h-7 fill-white animate-pulse" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12C20,13.78 19.42,15.42 18.45,16.74C18,15.65 17.06,14.71 15.96,14.24C16.61,13.6 17,12.72 17,11.75C17,10 15.6,8.59 13.88,8.59C13,8.59 12.21,8.96 11.64,9.54C11.3,9.2 11.12,8.73 11.12,8.24A2.37,2.37 0 0,1 13.5,5.88A2.37,2.37 0 0,1 15.88,8.25H17.88A4.37,4.37 0 0,0 13.5,3.88A4.37,4.37 0 0,0 9.12,8.25C9.12,9.32 9.5,10.3 10.12,11.06C9.12,11.53 8.35,12.38 8.08,13.43C7.43,12.92 7,12.11 7,11.19A3.81,3.81 0 0,1 10.81,7.38H11.81V5.38H10.81A5.81,5.81 0 0,0 5,11.19C5,13.25 6.06,15.07 7.68,16.14C6.63,17.43 6,19.06 6,20.84C6,21.05 6,21.27 6.04,21.47C6.04,21.47 12,18.5 12,14C12,18.5 17.96,21.47 17.96,21.47C18,21.27 18,21.05 18,20.84C18,19.06 17.37,17.43 16.32,16.14C17.94,15.07 19,13.25 19,11.19V11.19C19,11.19 12,7.5 12,4M12,12A1,1 0 0,1 13,13A1,1 0 0,1 12,14A1,1 0 0,1 11,13A1,1 0 0,1 12,12Z"/>
            </svg>
          </div>
          <div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-primary flex items-center">
              <span>Fresh</span>
              <span class="text-limeFresh ml-0.5 font-extrabold">Veg</span>
            </h1>
            <p class="text-[9px] -mt-1 uppercase tracking-widest text-clay font-bold font-serif-elegant">Indian Organic Market</p>
          </div>
        </a>

        <!-- Desktop Navigation Actions -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-700">
          <a href="/" class="hover:text-primary transition-colors py-2 relative group">
            Home
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
          </a>
          <a href="products.php" class="hover:text-primary transition-colors py-2 relative group">
            Products Catalog
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
          </a>
          <a href="about.php" class="hover:text-primary transition-colors py-2 relative group">
            About Story
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
          </a>
          <a href="contact.php" class="hover:text-primary transition-colors py-2 relative group">
            Contact
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
          </a>
        </nav>

        <!-- Dynamic Header CTA buttons -->
        <div class="flex items-center gap-3">
          <a href="products.php" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-white bg-primary-light hover:bg-primary px-4 py-2.5 rounded-full transition-all shadow-md shadow-primary/10 hover:shadow-lg hover:shadow-primary/20 hover:scale-102">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i> Browse Market
          </a>
          
          <a href="https://wa.me/918882829982" target="_blank" class="inline-flex items-center justify-center p-2.5 text-white bg-emerald-500 hover:bg-emerald-600 rounded-full transition-colors md:px-4 md:py-2.5 md:rounded-full md:gap-1.5 text-xs font-bold shadow-md shadow-emerald-200">
            <i data-lucide="message-square" class="w-4 h-4"></i>
            <span class="hidden md:inline">WhatsApp Order</span>
          </a>

          <!-- Mobile Hamburger Toggle Menu -->
          <button id="btn-mobile-menu" class="md:hidden p-2.5 rounded-xl border border-primary-light/10 text-primary-dark hover:bg-primary-light/5 transition-colors focus:outline-none" aria-label="Toggle Menu">
            <i data-lucide="menu" class="w-6 h-6"></i>
          </button>
        </div>

      </div>
    </div>

    <!-- MOBILE NAVIGATION MENU DRAWER -->
    <div id="mobile-menu" class="hidden md:hidden absolute top-full left-0 w-full bg-cream border-b border-primary/10 shadow-xl px-4 py-6 z-50">
      <div class="flex flex-col gap-4 font-semibold text-lg text-primary">
        <a href="/" class="px-3 py-2.5 rounded-xl hover:bg-primary-light/5 flex items-center gap-3">
          <i data-lucide="home" class="w-5 h-5 text-limeFresh"></i> Home
        </a>
        <a href="products.php" class="px-3 py-2.5 rounded-xl hover:bg-primary-light/5 flex items-center gap-3">
          <i data-lucide="layout-grid" class="w-5 h-5 text-limeFresh"></i> Products Catalog
        </a>
        <a href="about.php" class="px-3 py-2.5 rounded-xl hover:bg-primary-light/5 flex items-center gap-3">
          <i data-lucide="wheat" class="w-5 h-5 text-limeFresh"></i> Our About Story
        </a>
        <a href="contact.php" class="px-3 py-2.5 rounded-xl hover:bg-primary-light/5 flex items-center gap-3">
          <i data-lucide="help-circle" class="w-5 h-5 text-limeFresh"></i> FAQs & Contact
        </a>
        <hr class="border-stone-200 my-2">
        <div class="flex flex-col gap-2 pt-2">
          <a href="products.php" class="w-full justify-center inline-flex items-center gap-2 bg-primary text-white py-3.5 rounded-xl font-bold shadow-lg text-center text-sm">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i> Explore Farm Store
          </a>
          <a href="tel:+918882829982" class="w-full justify-center inline-flex items-center gap-2 bg-accent text-primary-dark py-3.5 rounded-xl font-bold text-center text-sm">
            <i data-lucide="phone-call" class="w-4 h-4"></i> Call Farmer Support
          </a>
        </div>
      </div>
    </div>
  </header>
