<?php include 'navbar.php'; ?>

<!-- MAIN HERO SECTION -->
<section class="relative bg-primary-dark overflow-hidden min-h-[85vh] flex items-center bg-blend-multiply bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1920&q=80');">
  
  <!-- Warm Organic Terracotta Shadow Filters -->
  <div class="absolute inset-0 bg-gradient-to-tr from-primary-dark via-primary-dark/90 to-primary/45"></div>
  
  <!-- Rangoli Border Subtle Line Patterns -->
  <div class="absolute inset-0 mandala-pattern opacity-10"></div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32 relative z-30">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      
      <!-- Copywrite and Titles -->
      <div class="lg:col-span-7 space-y-6 md:space-y-8 text-center lg:text-left">
        
        <!-- Animated Badge -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-limeFresh/15 border border-limeFresh/20 text-limeFresh text-xs font-bold tracking-widest uppercase" data-aos="fade-down">
          <span class="flex h-2 w-2 rounded-full bg-limeFresh animate-pulse"></span>
          <span>Sourced Directly From Indian Farmers</span>
        </div>
        
        <!-- Big Display Header -->
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight tracking-tight" data-aos="fade-up" data-aos-delay="100">
          Pure Organic <br class="hidden sm:inline">
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-limeFresh to-green-400 font-extrabold">Subzi & Fruits</span> <br>
          Delivered at Sunrise.
        </h1>
        
        <p class="text-stone-300 text-sm sm:text-base leading-relaxed max-w-xl mx-auto lg:mx-0" data-aos="fade-up" data-aos-delay="200">
          Experience the authentic taste of the Indian organic market. Chemical-free, handpicked at dawn, and delivered straight to your kitchen in Kolkata within 3 hours. Taste nature's pristine purity!
        </p>
        
        <!-- Big CTA Controls -->
        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4" data-aos="fade-up" data-aos-delay="300">
          <!-- Main Button Explorer -->
          <a href="products.php" class="w-full sm:w-auto text-center inline-flex justify-center items-center gap-2 bg-gradient-to-r from-limeFresh to-green-500 hover:from-green-500 hover:to-limeFresh text-primary-dark font-extrabold text-sm py-4 px-8 rounded-2xl transition-all shadow-xl shadow-limeFresh/10 hover:shadow-limeFresh/20 hover:scale-102">
            <i data-lucide="shopping-basket" class="w-4.5 h-4.5"></i> Order Fresh Subzi
          </a>
          <!-- Call Farmer -->
          <a href="about.php" class="w-full sm:w-auto text-center inline-flex justify-center items-center gap-2 bg-transparent hover:bg-white/5 text-white font-bold text-sm py-4 px-8 rounded-2xl border border-white/20 transition-colors">
            Our Farming Process <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>

        <!-- Trust Mini-grid -->
        <div class="grid grid-cols-3 gap-4 pt-4 sm:pt-8 border-t border-white/10 text-white/80" data-aos="fade-up" data-aos-delay="400">
          <div>
            <p class="text-2xl sm:text-3xl font-black text-limeFresh">100%</p>
            <p class="text-[10px] sm:text-xs text-stone-400 font-medium">Naturally Organic</p>
          </div>
          <div>
            <p class="text-2xl sm:text-3xl font-black text-limeFresh">3 Hrs</p>
            <p class="text-[10px] sm:text-xs text-stone-400 font-medium">Sunrise Dispatch</p>
          </div>
          <div>
            <p class="text-2xl sm:text-3xl font-black text-limeFresh">450+</p>
            <p class="text-[10px] sm:text-xs text-stone-400 font-medium">Happy Indian Families</p>
          </div>
        </div>

      </div>

      <!-- Hero Visual Showcase -->
      <div class="lg:col-span-5 relative mt-8 lg:mt-0" data-aos="zoom-in" data-aos-delay="300">
        <!-- Circular Glow Background -->
        <div class="absolute inset-0 bg-primary-light/10 rounded-full blur-3xl animate-pulse-slow"></div>
        
        <!-- Primary floating basket mockup container -->
        <div class="relative bg-white/10 backdrop-blur-md border border-white/10 p-6 rounded-[34px] shadow-2xl">
          <img src="https://images.unsplash.com/photo-1610348725531-843dff563e2c?auto=format&fit=crop&w=600&q=80" alt="Fresh Crop Basket" class="rounded-2xl select-none object-cover transform rotate-2 shadow-lg animate-float-1 w-full max-h-[300px] lg:max-h-none">
          
          <!-- Absolute badge indicators -->
          <div class="absolute -top-5 -left-5 bg-terracotta text-white py-2 px-4 rounded-2xl shadow-xl font-bold text-xs flex items-center gap-1.5 animate-float-2">
            <i data-lucide="award" class="w-4 h-4 text-amber-300"></i> No Pesticides
          </div>

          <div class="absolute -bottom-5 -right-5 bg-cream text-primary-dark p-4 rounded-3xl shadow-2xl border border-primary/5 max-w-xs flex gap-3 items-center">
            <div class="w-9 h-9 rounded-full bg-limeFresh/25 flex items-center justify-center shrink-0">
              <i data-lucide="leaf" class="w-5 h-5 text-primary"></i>
            </div>
            <div>
              <p class="text-[10px] text-stone-400 font-bold uppercase tracking-wider">Harvested Today</p>
              <p class="text-xs font-extrabold text-primary-dark">Guaranteed Crisp & Fresh</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Bottom organic wave divider -->
  <div class="absolute bottom-0 left-0 right-0 h-10 bg-cream" style="clip-path: ellipse(60% 100% at 50% 100%);"></div>
</section>

<!-- REALTIME DELIVERY COUNTDOWN BANNER -->
<section class="bg-amber-50/70 border-y border-amber-200/40 py-5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-600">
        <i data-lucide="truck" class="w-5.5 h-5.5"></i>
      </div>
      <div>
        <p class="font-bold text-stone-800 text-sm">Sunrise Batch Order Closing Soon!</p>
        <p class="text-xs text-stone-500">Order inside this window to receive delivery before lunch.</p>
      </div>
    </div>
    
    <div class="flex items-center gap-4">
      <div class="flex gap-2">
        <div class="bg-primary text-white font-mono font-bold text-lg px-3 py-1.5 rounded-lg shadow-inner">
          <span id="countdown-timer">03:54:12</span>
        </div>
      </div>
      <a href="products.php" class="bg-primary hover:bg-primary-dark text-white font-bold text-xs py-2 px-4 rounded-xl transition-colors shadow-sm">
        Lock Stock
      </a>
    </div>
  </div>
</section>

<!-- CORE FEATURES (WHY WE ARE SUPERIOR) -->
<section class="py-24 bg-organic-glow">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Headline Section -->
    <div class="text-center max-w-2xl mx-auto mb-16 space-y-2">
      <span class="text-xs uppercase tracking-widest font-extrabold text-clay">Indian Vedic Agriculture Inspiration</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-dark tracking-tight">
        Pure Farm Integrity, Sourced For Health
      </h2>
      <p class="text-stone-500 text-xs sm:text-sm">
        We bridge the gap between hard-working rural farmers and health-conscious city homes. Our produce contains zero heavy chemical sprays.
      </p>
    </div>

    <!-- Features Bento Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      
      <!-- Feature item 1 -->
      <div class="glass-card rounded-[28px] p-8 hover-zoom-card space-y-4" data-aos="fade-up" data-aos-delay="100">
        <div class="w-12 h-12 rounded-2xl bg-limeFresh/15 flex items-center justify-center text-primary border border-limeFresh/10">
          <i data-lucide="sprout" class="w-6 h-6"></i>
        </div>
        <h3 class="text-lg font-bold text-primary-dark">Chemical-Free Soil</h3>
        <p class="text-stone-500 text-xs leading-relaxed">
          Our network farms use certified cow dung compost and neem-oil sprays instead of hazardous chemical synthetic fertilizers. Better flavor, maximum safety!
        </p>
        <ul class="text-xs text-stone-600 space-y-1.5 pt-2">
          <li class="flex items-center gap-1.5">
            <i data-lucide="check" class="w-3.5 h-3.5 text-limeFresh"></i> Soil health tested monthly
          </li>
          <li class="flex items-center gap-1.5">
            <i data-lucide="check" class="w-3.5 h-3.5 text-limeFresh"></i> 100% Non-GMO Seeds
          </li>
        </ul>
      </div>

      <!-- Feature item 2 -->
      <div class="glass-card rounded-[28px] p-8 hover-zoom-card space-y-4 border-limeFresh/20" data-aos="fade-up" data-aos-delay="200">
        <div class="w-12 h-12 rounded-2xl bg-[#d97706]/15 flex items-center justify-center text-[#d97706] border border-[#d97706]/10">
          <i data-lucide="users" class="w-6 h-6"></i>
        </div>
        <h3 class="text-lg font-bold text-primary-dark">Fair Trade Farmers</h3>
        <p class="text-stone-500 text-xs leading-relaxed">
          We pay rural farmers 25% above standard wholesale APMC market rates. When you buy from Fresh Veg, you directly empower a rural Indian household.
        </p>
        <ul class="text-xs text-stone-600 space-y-1.5 pt-2">
          <li class="flex items-center gap-1.5">
            <i data-lucide="check" class="w-3.5 h-3.5 text-[#d97706]"></i> Direct cash payouts
          </li>
          <li class="flex items-center gap-1.5">
            <i data-lucide="check" class="w-3.5 h-3.5 text-[#d97706]"></i> Supporting 150+ families
          </li>
        </ul>
      </div>

      <!-- Feature item 3 -->
      <div class="glass-card rounded-[28px] p-8 hover-zoom-card space-y-4" data-aos="fade-up" data-aos-delay="300">
        <div class="w-12 h-12 rounded-2xl bg-amber-500/15 flex items-center justify-center text-amber-700 border border-amber-500/10">
          <i data-lucide="wind" class="w-6 h-6"></i>
        </div>
        <h3 class="text-lg font-bold text-primary-dark">Ozonated Safe Washing</h3>
        <p class="text-stone-500 text-xs leading-relaxed">
          Veggies pick up dust and spores during transport. We wash all leafy greens, roots and barks with highly micro-purifying ozone grids before packing.
        </p>
        <ul class="text-xs text-stone-600 space-y-1.5 pt-2">
          <li class="flex items-center gap-1.5">
            <i data-lucide="check" class="w-3.5 h-3.5 text-amber-500"></i> Removes 99.9% bacteria
          </li>
          <li class="flex items-center gap-1.5">
            <i data-lucide="check" class="w-3.5 h-3.5 text-amber-500"></i> Zero chemical chlorine
          </li>
        </ul>
      </div>

    </div>

  </div>
</section>

<!-- POPULAR ORGANIC CROPS DECK (FEATURED VEGETABLES) -->
<section class="py-24 bg-[#fdfbf7] relative">
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Header banner -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-16">
      <div>
        <span class="text-xs uppercase tracking-widest font-extrabold text-clay">Picked Fresh Today</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-dark tracking-tight mt-1.5">
          Featured Indian Vegetables
        </h2>
        <p class="text-stone-500 text-xs sm:text-sm mt-1">
          Sunrise stock selections. Extremely crispy, hydrated, and ready for your traditional curries.
        </p>
      </div>
      <div>
        <a href="products.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary border-b-2 border-primary hover:text-limeFresh hover:border-limeFresh pb-1 transition-all">
          View All Vegetables <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
      </div>
    </div>

    <!-- Product container grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
      
      <!-- Vegetable Card 1 (Tomato) -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="100">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-gradient-to-r from-red-500 to-rose-600 text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full select-none">Popular</span>
          <img src="https://images.unsplash.com/photo-1595855759920-86582396756a?auto=format&fit=crop&w=300&q=80" alt="Ripe Tomato" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <!-- Quick view action circle -->
          <button onclick="window.openQuickView('Ripe Native Tomato (Tamatar)', 'https://images.unsplash.com/photo-1595855759920-86582396756a?auto=format&fit=crop&w=300&q=80', 'Bright red, extremely juicy, vine-ripened organic tomatoes. Rich in Lycopene and vitamin C, sourced directly from the alluvial soil fields of West Bengal.', '35', 'KG', 'Nadia District Farm, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none" title="Quick View">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Fresh Garden</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Ripe Tomato (Tamatar)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Direct farm vine-ripened, firm and juicy tomato.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹35<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Ripe Native Tomato (Tamatar)', '35', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Vegetable Card 2 (Potato) -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="200">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-primary text-[9px] text-limeFresh font-extrabold uppercase px-2 py-0.5 rounded-full select-none">Organic</span>
          <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=300&q=80" alt="New Potato" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('New Crop Potato (Aloo)', 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=300&q=80', 'Freshly dug new crop brown potatoes. High starch quality, dirt-washed, perfect for standard curries and baking.', '25', 'KG', 'Hooghly Farms, West Bengal', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Earth Roots</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">New Potato (Aloo)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Freshly dug, dirt-washed Hooghly potatoes.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹25<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('New Crop Potato (Aloo)', '25', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Vegetable Card 3 (Lady Finger) -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="300">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1425543103986-22abb7d7e8d2?auto=format&fit=crop&w=300&q=80" alt="Lady Finger" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Crispy Lady Finger (Bhindi)', 'https://images.unsplash.com/photo-1425543103986-22abb7d7e8d2?auto=format&fit=crop&w=300&q=80', 'Tender, slim, crisp green Okra. Hand-picked at high-turgidity stage so it is non-fibrous and perfect for dry saute recipes.', '45', 'KG', 'Barasat Farm Deck, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Fresh Pods</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Lady Finger (Bhindi)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Crisp, tender, slime-free premium tender okra.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹45<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Crispy Lady Finger (Bhindi)', '45', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Vegetable Card 4 (Spinach) -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="400">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-gradient-to-r from-green-500 to-emerald-600 text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full select-none">Iron-Rich</span>
          <img src="https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=300&q=80" alt="Fresh Spinach" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Fresh Dewy Spinach (Palak)', 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=300&q=80', 'Broad green nested palak spinach leaves. Heavy water hydration washed, roots trimmed softly, rich in iron and folate.', '30', 'Bunch', 'Sunderban Delta Margin, WB', 'Leafy Greens');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Leafy Greens</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Fresh Spinach (Palak)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Crisp, hydrated broad leafy greens, fully trimmed.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹30<span class="text-[10px] text-stone-500 font-medium"> / Bunch</span></span>
            <button onclick="window.openOrderModal('Fresh Dewy Spinach (Palak)', '30', 'Bunch')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Vegetable Card 5 (Cauliflower) -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group cursor-pointer" data-aos="fade-up" data-aos-delay="500">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1568584711075-3d021a7c3ec3?auto=format&fit=crop&w=300&q=80" alt="White Cauliflower" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Snow White Cauliflower (Gobi)', 'https://images.unsplash.com/photo-1568584711075-3d021a7c3ec3?auto=format&fit=crop&w=300&q=80', 'Firm, snow white cauliflowers nestled in dynamic protective green crop leaves. Zero worms, completely organic-grown.', '40', 'Piece', 'Kalyani Sourced Farms, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Fresh Heads</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Cauliflower (Gobi)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Crisp, snow-white florets with sweet earth aroma.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹40<span class="text-[10px] text-stone-500 font-medium"> / Piece</span></span>
            <button onclick="window.openOrderModal('Cauliflower (Gobi)', '40', 'Piece')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- POPULAR ORGANIC FRUITS DECK -->
<section class="py-24 bg-[#f1eeeb] relative">
  <!-- Mandala Background accents -->
  <div class="absolute inset-0 mandala-pattern opacity-5"></div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
    
    <!-- Headline Section -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-16">
      <div>
        <span class="text-xs uppercase tracking-widest font-extrabold text-clay">Sweet Honey Natural Yields</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-dark tracking-tight mt-1.5">
          Juicy & Delicious Fruits
        </h2>
        <p class="text-stone-500 text-xs sm:text-sm mt-1">
          Sweetness built by natural sunlight, free from hazardous quick-ripening carbide chemicals.
        </p>
      </div>
      <div>
        <a href="products.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary border-b-2 border-primary hover:text-limeFresh hover:border-limeFresh pb-1 transition-all">
          View All Fruits <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
      </div>
    </div>

    <!-- Product Grid Deck -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
      
      <!-- Apple Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="100">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-rose-600 text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full select-none">Crisp</span>
          <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=300&q=80" alt="Shimla Apple" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Royal Gala Shimla Apple', 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=300&q=80', 'Beautifully blushing premium Himachal apples. Very crispy bite, moderately sweet-tangy flavor, zero artificial synthetic wax layers.', '120', 'KG', 'Shimla Orchards, Himachal', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Himalaya Sourced</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Royal Apple (Seb)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Crisp, sweet blushing Himachali wax-free apples.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹120<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Royal Apple (Seb)', '120', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Mango Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="200">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-amber-500 text-[9px] text-primary-dark font-extrabold uppercase px-2 py-0.5 rounded-full select-none">King Fruit</span>
          <img src="https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=300&q=80" alt="Alphonso Mango" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Himsagar Premium Mango', 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=300&q=80', 'Indulge in sweet golden Himsagar mangoes. Thin peel, absolute fiberless premium flesh pulp ripened naturally.', '140', 'KG', 'Murshidabad Orchards, WB', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Traditional Sweet</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Golden Mango (Aam)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Scented Murshidabad fiberless gold Himsagar pulp.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹140<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Golden Mango (Aam)', '140', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Papaya Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="300">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1526318896980-cf78c088247c?auto=format&fit=crop&w=300&q=80" alt="Sweet papaya" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Fresh Thai Honey Papaya (Papita)', 'https://images.unsplash.com/photo-1526318896980-cf78c088247c?auto=format&fit=crop&w=300&q=80', 'Yellow-orange, sweet and soft papayas. Sourced at half-ripe state to preserve shelf integrity, rich in digestive enzymes pack.', '50', 'Piece', 'Kolkata outskirts Farm, WB', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Enzymes Sourced</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Sweet Papaya (Papita)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Scented yellow-orange soft flesh, highly digestable.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹50<span class="text-[10px] text-stone-500 font-medium"> / Piece</span></span>
            <button onclick="window.openOrderModal('Sweet Papaya (Papita)', '50', 'Piece')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Orange Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group" data-aos="fade-up" data-aos-delay="400">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-amber-500 text-stone-900 text-[9px] font-bold uppercase px-2 py-0.5 rounded-full select-none">Vitamin C</span>
          <img src="https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?auto=format&fit=crop&w=300&q=80" alt="Nagpur Orange" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Nagpur Sweet Orange (Santra)', 'https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?auto=format&fit=crop&w=300&q=80', 'Sweet, juicy and highly hydrated Nagpur oranges. Sourced straight from Nagpur orchards with amazing pulp turgidity.', '80', 'KG', 'Nagpur Orchards, Maharashtra', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Citrus Sourced</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1">Sweet Orange (Santra)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2">Juicy sweet traditional Nagpur oranges, thin peel.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹80<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Sweet Orange (Santra)', '80', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- BANNER: INDIAN RURAL FARMER DIRECT FAIR TRADE POLICY -->
<section class="relative bg-earth-gold py-24 text-white overflow-hidden bg-blend-soft-light" style="background-image: url('https://images.unsplash.com/photo-1592417817098-8f3d6eb19675?auto=format&fit=crop&w=1920&q=80'); bg-position: 50% 30%;">
  
  <div class="absolute inset-0 bg-gradient-to-r from-primary-dark via-primary/95 to-transparent"></div>
  <div class="absolute inset-0 mandala-pattern opacity-10"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      
      <div class="lg:col-span-7 space-y-6 md:space-y-8 text-center lg:text-left">
        <span class="text-xs font-bold uppercase tracking-widest text-limeFresh px-3 py-1.5 rounded-full bg-limeFresh/10 border border-limeFresh/20 inline-block">Bharat Fairtrade Campaign</span>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
          How Sunder Sourcing <br>
          Saves Indian Village Livelihoods.
        </h2>
        <p class="text-stone-300 text-sm sm:text-base leading-relaxed">
          For generations, middle agents in Indian subzi mandis extracted high margins, leaving local organic farmers with pennies. Fresh Veg uses a direct model. We bypass cold warehouses and supply directly at fair rates, channeling profits back to the soils.
        </p>
        
        <div class="grid grid-cols-2 gap-6 text-left max-w-md mx-auto lg:mx-0">
          <div class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-limeFresh text-primary-dark flex items-center justify-center shrink-0 mt-0.5">
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
            </span>
            <div>
              <h4 class="font-bold text-sm text-limeFresh">25% Higher Income</h4>
              <p class="text-[11px] text-stone-400">Guaranteed to farmer accounts</p>
            </div>
          </div>
          <div class="flex items-start gap-2.5">
            <span class="w-5 h-5 rounded-full bg-limeFresh text-primary-dark flex items-center justify-center shrink-0 mt-0.5">
              <i data-lucide="check" class="w-3.5 h-3.5"></i>
            </span>
            <div>
              <h4 class="font-bold text-sm text-limeFresh">Organic Training</h4>
              <p class="text-[11px] text-stone-400">Zero budget natural farming</p>
            </div>
          </div>
        </div>

        <div class="pt-2">
          <a href="about.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-limeFresh to-green-500 text-primary-dark font-extrabold text-xs px-6 py-3.5 rounded-xl transition-all shadow-lg hover:scale-102">
            Read Sunder's Farm Journey <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- TESTIMONIALS SLIDER SECTION -->
<section class="py-24 bg-cream relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Header banner -->
    <div class="text-center max-w-2xl mx-auto mb-16 space-y-2">
      <span class="text-xs uppercase tracking-widest font-extrabold text-clay">Approved by Families</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-primary-dark tracking-tight">
        Trusted In Over 450+ Kolkata Homes
      </h2>
      <p class="text-stone-500 text-xs sm:text-sm">
        Read honest experiences from sweet homemakers, chefs, and health-conscious food lovers.
      </p>
    </div>

    <!-- Cards container row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      
      <!-- Testimonial card 1 -->
      <div class="bg-white p-6 rounded-3xl shadow-sm border border-stone-100 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
        <div>
          <!-- Stars review row -->
          <div class="flex items-center gap-0.5 text-amber-500 mb-4">
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
          </div>
          <p class="text-stone-600 text-xs leading-relaxed italic mb-6">
            "The leafy greens (Palak and Lal Saag) are incredibly fresh and dirt-free. Earlier, online apps sent yellow, stale leaves. Fresh Veg's quality reminds me of the fresh village markets of my childhood."
          </p>
        </div>
        
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-slate-100 overflow-hidden shrink-0">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80" alt="Reviewer" class="object-cover w-full h-full">
          </div>
          <div>
            <h4 class="font-bold text-xs text-stone-800">Anindita Banerjee</h4>
            <p class="text-[10px] text-stone-400">Homemaker, Salt Lake Sector 3</p>
          </div>
        </div>
      </div>

      <!-- Testimonial card 2 -->
      <div class="bg-white p-6 rounded-3xl shadow-sm border border-stone-100 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
        <div>
          <div class="flex items-center gap-0.5 text-amber-500 mb-4">
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
          </div>
          <p class="text-stone-600 text-xs leading-relaxed italic mb-6">
            "In organic cooking, taste is raw. Tomatoes from other portals are completely tasteless, whereas Fresh Veg tomatoes are juicy, vine-ripened, and release standard aroma inside curries. Highly recommended!"
          </p>
        </div>
        
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-slate-100 overflow-hidden shrink-0">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80" alt="Reviewer" class="object-cover w-full h-full">
          </div>
          <div>
            <h4 class="font-bold text-xs text-stone-800">Swarup Mukherjee</h4>
            <p class="text-[10px] text-stone-400">Head Chef, Bengali Cuisine Lounge</p>
          </div>
        </div>
      </div>

      <!-- Testimonial card 3 -->
      <div class="bg-white p-6 rounded-3xl shadow-sm border border-stone-100 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
        <div>
          <div class="flex items-center gap-0.5 text-amber-500 mb-4">
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-500 text-amber-500"></i>
          </div>
          <p class="text-stone-600 text-xs leading-relaxed italic mb-6">
            "The checkout on WhatsApp is seamless. The form is straightforward, automatically formats items, and lands in WhatsApp where the support team answers promptly with actual weight photos. Transparent pricing."
          </p>
        </div>
        
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-slate-100 overflow-hidden shrink-0">
            <img src="https://images.unsplash.com/photo-1541823709867-1b206113eaea?auto=format&fit=crop&w=150&q=80" alt="Reviewer" class="object-cover w-full h-full">
          </div>
          <div>
            <h4 class="font-bold text-xs text-stone-800">Megha Sharma</h4>
            <p class="text-[10px] text-stone-400">Fitness Blogger, New Town Kolkata</p>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- EXPRESS ORDER DIRECT WHATSAPP ACTION HERO GRID -->
<section class="py-12 bg-limeFresh/10 border-t border-primary/5">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-primary rounded-[36px] overflow-hidden p-8 sm:p-12 relative flex flex-col md:flex-row items-center justify-between gap-8 shadow-xl">
      <!-- Background rangoli -->
      <div class="absolute inset-0 mandala-pattern opacity-10 pointer-events-none"></div>
      
      <div class="space-y-4 text-center md:text-left relative z-20">
        <span class="text-xs font-bold uppercase tracking-widest text-limeFresh">Have a special list?</span>
        <h3 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">
          Don't waste time typing individual items! <br class="hidden sm:inline">
          Just send your list straight on WhatsApp.
        </h3>
        <p class="text-stone-300 text-xs sm:text-sm max-w-xl">
          Write down your vegetable list in your own words, click the link, and send it to our helper. We will price it fairly, pick them clean, and ship immediately.
        </p>
      </div>

      <div class="relative z-20 w-full md:w-auto text-center shrink-0">
        <a href="https://wa.me/918882829982?text=Hello%20Fresh%20Veg%2C%20I%20want%20to%20send%20my%20own%20custom%20vegetable%20order%20list.%20Please%20guide%20me%20for%20delivery%20pricing." target="_blank" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 bg-gradient-to-r from-emerald-400 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-stone-900 font-extrabold text-xs sm:text-sm py-4.5 px-8 rounded-2xl transition-all shadow-lg active:scale-98">
          <!-- WhatsApp Icon -->
          <svg class="w-5 h-5 fill-stone-900" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.004 2c-5.51 0-9.99 4.48-9.99 9.99 0 2.09.64 4.04 1.73 5.66l-1.13 4.14 4.25-1.11c1.55.95 3.37 1.5 5.14 1.5 5.51 0 9.99-4.48 9.99-9.99S17.514 2 12.004 2zm5.82 14.12c-.25.71-1.22 1.29-1.95 1.37-.49.05-1.13.08-3.23-.79-2.69-1.11-4.42-3.84-4.56-4.02-.13-.18-1.11-1.47-1.11-2.81 0-1.34.7-1.99.95-2.25.25-.26.54-.32.72-.32s.36.01.52.02c.17.01.4.01.62.53.23.55.77 1.88.84 2.02.07.14.12.31.02.5-.1.19-.15.31-.3.48-.15.17-.32.39-.46.52-.16.15-.33.31-.14.63.19.31.85 1.4 1.81 2.25.78.69 1.44.91 1.76 1.07.31.16.5-.14.69-.34.19-.21.78-.91.99-1.22.21-.31.42-.26.71-.16s1.84.87 2.16 1.02c.31.16.53.23.6.36.08.12.08.73-.17 1.44z"/>
          </svg>
          Direct Message My List
        </a>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
