<?php include 'navbar.php'; ?>

<!-- PRODUCTS HEADER BANNER -->
<section class="relative bg-primary-dark text-white py-16 overflow-hidden bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1920&q=80');">
  <div class="absolute inset-0 bg-gradient-to-r from-primary-dark via-primary-dark/95 to-primary/80"></div>
  <div class="absolute inset-0 mandala-pattern opacity-10"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-20 space-y-3">
    <span class="text-xs font-bold uppercase tracking-widest text-limeFresh">Prithvi Harvest Stock Checklist</span>
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight text-white">
      Bhartiye Organic Subzi Mandi
    </h1>
    <p class="text-stone-300 text-xs sm:text-sm max-w-xl mx-auto">
      Chemical-free fresh Indian vegetables and delicious orchard fruits. Handpicked by farmers at sunrise, ozonated, and packed clean.
    </p>
  </div>
</section>

<!-- CONTROLS: SEARCH & CATEGORIES -->
<section class="py-12 bg-amber-50/50 border-b border-primary/5 sticky top-[72px] sm:top-[85px] z-30 shadow-sm glass-header">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row gap-6 items-center justify-between">
      
      <!-- Category Filter Tabs -->
      <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
        <button data-category="all" class="category-btn text-xs font-bold px-4.5 py-2.5 rounded-full bg-primary text-white shadow-md hover:scale-102 transition-all">
          All Produce
        </button>
        <button data-category="vegetables" class="category-btn text-xs font-semibold px-4.5 py-2.5 rounded-full bg-white text-stone-700 hover:bg-amber-50 transition-all border border-stone-200/40">
          Indian Vegetables
        </button>
        <button data-category="fruits" class="category-btn text-xs font-semibold px-4.5 py-2.5 rounded-full bg-white text-stone-700 hover:bg-amber-50 transition-all border border-stone-200/40">
          Orchard Fruits
        </button>
        <button data-category="herbs" class="category-btn text-xs font-semibold px-4.5 py-2.5 rounded-full bg-white text-stone-700 hover:bg-amber-50 transition-all border border-stone-200/40">
          Spices & Herbs
        </button>
      </div>

      <!-- Live Search Box input -->
      <div class="relative w-full md:w-80">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-stone-400">
          <i data-lucide="search" class="w-4 h-4"></i>
        </span>
        <input type="text" id="product-search" placeholder="Type Tomato, Mango, Apple..." class="w-full text-xs sm:text-sm bg-white border border-stone-200 rounded-2xl pl-10 pr-4 py-3.5 focus:border-primary-light focus:ring-2 focus:ring-primary/10 focus:outline-none transition-all placeholder:text-stone-400 font-medium">
      </div>

    </div>
  </div>
</section>

<!-- MAIN PRODUCTS CATALOG GRID -->
<section class="py-16 bg-cream">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
      
      <!-- ================== VEGETABLES ================== -->

      <!-- Tomato Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-rose-600 text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full">Sweet & Juicy</span>
          <img src="https://images.unsplash.com/photo-1595855759920-86582396756a?auto=format&fit=crop&w=300&q=80" alt="Ripe Tomato" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Ripe Native Tomato (Tamatar)', 'https://images.unsplash.com/photo-1595855759920-86582396756a?auto=format&fit=crop&w=300&q=80', 'Bright red, extremely juicy, vine-ripened organic tomatoes. Rich in Lycopene and vitamin C, sourced directly from the alluvial soil fields of West Bengal.', '35', 'KG', 'Nadia District Farm, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Fresh Garden</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Ripe Tomato (Tamatar)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Direct farm vine-ripened, firm and juicy tomato.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹35<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Ripe Native Tomato (Tamatar)', '35', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Potato Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-primary text-[9px] text-limeFresh font-extrabold uppercase px-2 py-0.5 rounded-full">New Crop</span>
          <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=300&q=80" alt="New Potato" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('New Crop Potato (Aloo)', 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=300&q=80', 'Freshly dug new crop brown potatoes. High starch quality, dirt-washed, perfect for standard curries and baking.', '25', 'KG', 'Hooghly Farms, West Bengal', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Earth Roots</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">New Potato (Aloo)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Freshly dug, dirt-washed Hooghly potatoes.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹25<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('New Crop Potato (Aloo)', '25', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Onion Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-purple-600 text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full">Nasik Grade</span>
          <img src="https://images.unsplash.com/photo-1508747705-3df207a8479b?auto=format&fit=crop&w=300&q=80" alt="Nasik Onion" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Pungent Red Onion (Pyaz)', 'https://images.unsplash.com/photo-1508747705-3df207a8479b?auto=format&fit=crop&w=300&q=80', 'Crispy, multi-layered pungent purple Nasik onions. Sourced dry to maximize shelf storage life.', '40', 'KG', 'Nasik Fields, Maharashtra', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Pungent Roots</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Pungent Onion (Pyaz)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Crisp, purple dry onions sourced from premium Nasik crops.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹40<span class="text-[10px] text-stone-500 font-medium"> / ...</span></span>
            <button onclick="window.openOrderModal('Pungent Onion (Pyaz)', '40', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Brinjal Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1528137330911-54bc97ca7b58?auto=format&fit=crop&w=300&q=80" alt="Brinjal purple" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Shiny Glossy Brinjal (Baingan)', 'https://images.unsplash.com/photo-1528137330911-54bc97ca7b58?auto=format&fit=crop&w=300&q=80', 'Beautifully dark purple glossy aubergines. Standard tender flesh and low seeds count, perfect for Beguni fry and Bharta.', '35', 'KG', 'Midnapore Farm Area, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Glossy Yields</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Shiny Brinjal (Baingan)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Glossy deep-purple tender brinjal, seed-free.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹35<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Shiny Brinjal (Baingan)', '35', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Lady Finger Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1425543103986-22abb7d7e8d2?auto=format&fit=crop&w=300&q=80" alt="Lady Finger" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Crispy Lady Finger (Bhindi)', 'https://images.unsplash.com/photo-1425543103986-22abb7d7e8d2?auto=format&fit=crop&w=300&q=80', 'Tender, slim, crisp green Okra. Hand-picked at high-turgidity stage so it is non-fibrous and perfect for dry saute recipes.', '45', 'KG', 'Barasat Farm Deck, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Fresh Pods</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Lady Finger (Bhindi)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Crisp, tender, slime-free premium tender okra.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹45<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Crispy Lady Finger (Bhindi)', '45', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Cauliflower Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1568584711075-3d021a7c3ec3?auto=format&fit=crop&w=300&q=80" alt="White Cauliflower" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Snow White Cauliflower (Gobi)', 'https://images.unsplash.com/photo-1568584711075-3d021a7c3ec3?auto=format&fit=crop&w=300&q=80', 'Firm, snow white cauliflowers nestled in dynamic protective green crop leaves. Zero worms, completely organic-grown.', '40', 'Piece', 'Kalyani Sourced Farms, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Fresh Heads</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Cauliflower (Gobi)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Crisp, snow-white florets with sweet earth aroma.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹40<span class="text-[10px] text-stone-500 font-medium"> / Piece</span></span>
            <button onclick="window.openOrderModal('Cauliflower (Gobi)', '40', 'Piece')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Cabbage Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1550182285-d7fb9dca9bba?auto=format&fit=crop&w=300&q=80" alt="Green Cabbage" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Crispy Green Cabbage (Bandhgobi)', 'https://images.unsplash.com/photo-1550182285-d7fb9dca9bba?auto=format&fit=crop&w=300&q=80', 'Compact, heavy, green leafed cabbage. Loaded with Vitamin K and minerals, handpicked at crunchiest stage.', '30', 'Piece', 'Kalyani Sourced Farms, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Leafy Bulbs</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Green Cabbage (Bandhgobi)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Tightly wrapped crisp green cabbage leaves, premium grade.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹30<span class="text-[10px] text-stone-500 font-medium"> / Piece</span></span>
            <button onclick="window.openOrderModal('Green Cabbage (Bandhgobi)', '30', 'Piece')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Green Chili Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="herbs" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-[#d97706] text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full">Spicy</span>
          <img src="https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?auto=format&fit=crop&w=300&q=80" alt="Green Chili" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full shadow-sm">
          <button onclick="window.openQuickView('Spicy Teja Green Chili', 'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?auto=format&fit=crop&w=300&q=80', 'Bright green, ultra spicy traditional Teja green chillies. Sourced with intact stalks to preserve heat and moisture levels.', '15', '250G', 'Beldanga Farms, WB', 'Spices & Herbs');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Spicy Herbs</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Pungent Chili (Lanka)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Pungent, slender dark-green Teja chillies.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹15<span class="text-[10px] text-stone-500 font-medium"> / 250G</span></span>
            <button onclick="window.openOrderModal('Pungent Chili (Lanka)', '15', '250G')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Spinach Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-gradient-to-r from-green-500 to-emerald-600 text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full">Iron-Rich</span>
          <img src="https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=300&q=80" alt="Fresh Spinach" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Fresh Dewy Spinach (Palak)', 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=300&q=80', 'Broad green nested palak spinach leaves. Heavy water hydration washed, roots trimmed softly, rich in iron and folate.', '30', 'Bunch', 'Sunderban Delta Margin, WB', 'Leafy Greens');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Leafy Greens</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Fresh Spinach (Palak)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Crisp, hydrated broad leafy greens, fully trimmed.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹30<span class="text-[10px] text-stone-500 font-medium"> / Bunch</span></span>
            <button onclick="window.openOrderModal('Fresh Spinach (Palak)', '30', 'Bunch')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Carrot Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="vegetables" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?auto=format&fit=crop&w=300&q=80" alt="Orange Carrot" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Orange Native Carrot (Gajar)', 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?auto=format&fit=crop&w=300&q=80', 'Sweet, crisp orange native carrots. Dirt washed, perfect for salads, Gajar halwa preparations or raw juice extraction.', '55', 'KG', 'Murshidabad Clay Hills, WB', 'Fresh Vegetables');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">CrispHaven Roots</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Sweet Carrot (Gajar)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Sweet, bright-orange slender carrots, dirt-scrubbed clean.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹55<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Sweet Carrot (Gajar)', '55', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- ================== FRUITS ================== -->

      <!-- Mango Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-amber-500 text-stone-900 text-[9px] font-bold uppercase px-2 py-0.5 rounded-full select-none">Himsagar</span>
          <img src="https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=300&q=80" alt="Himsagar Mango" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Himsagar Premium Mango', 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=300&q=80', 'Indulge in sweet golden Himsagar mangoes. Thin peel, absolute fiberless premium flesh pulp ripened naturally.', '140', 'KG', 'Murshidabad Orchards, WB', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Orchard Gold</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Golden Mango (Aam)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Naturally ripened, highly aromatic sweet fiberless pulp.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹140<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Golden Mango (Aam)', '140', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Banana Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=300&q=80" alt="Singapuri Banana" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Singapuri Elite Banana (Kela)', 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=300&q=80', 'Clean yellow skin, thick creamy flesh sweet banana bundles. Highly digestible energy packet, chemical-spray free.', '55', 'Dozen', 'Kalyani Sourced Farms, WB', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Tropical Bundles</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Singapuri Kela (Kela)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Pack of 12 thick yellow sweet premium bananas.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹55<span class="text-[10px] text-stone-500 font-medium"> / Dozen</span></span>
            <button onclick="window.openOrderModal('Singapuri Kela (Kela)', '55', 'Dozen')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Apple Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-rose-600 text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full">Himachal</span>
          <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=300&q=80" alt="Royal apple" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Royal Gala Shimla Apple', 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=300&q=80', 'Beautifully blushing premium Himachal apples. Very crispy bite, moderately sweet-tangy flavor, zero artificial synthetic wax layers.', '120', 'KG', 'Shimla Orchards, Himachal', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Himalaya Sourced</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Royal Apple (Seb)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Crisp, sweet blushing Himachali wax-free apples.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹120<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Royal Apple (Seb)', '120', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Papaya Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1526318896980-cf78c088247c?auto=format&fit=crop&w=300&q=80" alt="Sweet papaya" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Fresh Thai Honey Papaya (Papita)', 'https://images.unsplash.com/photo-1526318896980-cf78c088247c?auto=format&fit=crop&w=300&q=80', 'Yellow-orange, sweet and soft papayas. Sourced at half-ripe state to preserve shelf integrity, rich in digestive enzymes pack.', '50', 'Piece', 'Kolkata outskirts Farm, WB', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Enzymes Sourced</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Sweet Papaya (Papita)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Scented yellow-orange soft flesh, highly digestable.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹50<span class="text-[10px] text-stone-500 font-medium"> / Piece</span></span>
            <button onclick="window.openOrderModal('Sweet Papaya (Papita)', '50', 'Piece')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Watermelon Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-[#d97706] text-[9px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full">Hydration</span>
          <img src="https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=300&q=80" alt="Watermelon red" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Sugar King Watermelon (Tarbooz)', 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=300&q=80', 'Enormous green striped watermelons, loaded with luscious red pulp. Sweet water content to beat Indian summer heat.', '80', 'Piece', 'Purulia Farms, West Bengal', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Summer Hydration</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Striped Tarbooz (Tarbooz)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Massive green striped watermelon, sweet juicy red core.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹80<span class="text-[10px] text-stone-500 font-medium"> / Piece</span></span>
            <button onclick="window.openOrderModal('Striped Tarbooz (Tarbooz)', '80', 'Piece')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Orange Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-amber-500 text-stone-900 text-[9px] font-bold uppercase px-2 py-0.5 rounded-full">Vitamin C</span>
          <img src="https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?auto=format&fit=crop&w=300&q=80" alt="Nagpur Orange" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Nagpur Sweet Orange (Santra)', 'https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?auto=format&fit=crop&w=300&q=80', 'Sweet, juicy and highly hydrated Nagpur oranges. Sourced straight from Nagpur orchards with amazing pulp turgidity.', '80', 'KG', 'Nagpur Orchards, Maharashtra', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Citrus Fields</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Sweet Orange (Santra)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Juicy sweet traditional Nagpur oranges, thin peel.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹80<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Sweet Orange (Santra)', '80', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Guava Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <span class="absolute top-2 left-2 bg-lime-600 text-[10px] text-white font-extrabold uppercase px-2 py-0.5 rounded-full">Baruipur Pink</span>
          <img src="https://images.unsplash.com/photo-1614352744747-ba2fc9fb3f52?auto=format&fit=crop&w=300&q=80" alt="Guava fruit" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Baruipur Blush Guava (Amrood)', 'https://images.unsplash.com/photo-1614352744747-ba2fc9fb3f52?auto=format&fit=crop&w=300&q=80', 'Famous sweet, crisp Baruipur guavas with faint pink blush core. Loaded with Vitamin C and dietary fiber.', '60', 'KG', 'Baruipur Orchards, West Bengal', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Local Delight</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Baruipur Guava (Amrood)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Crisp white guavas, faint sweet musk fragrance.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹60<span class="text-[10px] text-stone-500 font-medium"> / KG</span></span>
            <button onclick="window.openOrderModal('Baruipur Guava (Amrood)', '60', 'KG')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Pineapple Card -->
      <div class="bg-white rounded-3xl p-4 border border-stone-100 hover-zoom-card flex flex-col justify-between group product-card" data-product-category="fruits" data-aos="fade-up">
        <div class="relative rounded-2xl bg-stone-50 p-2 overflow-hidden aspect-square flex items-center justify-center">
          <img src="https://images.unsplash.com/photo-1550258987-190a2d41a8ba?auto=format&fit=crop&w=300&q=80" alt="Pineapple yellow" class="object-contain max-h-32 group-hover:scale-105 transition-transform duration-300 w-full h-full">
          <button onclick="window.openQuickView('Queen Gold Pineapple (Ananas)', 'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?auto=format&fit=crop&w=300&q=80', 'Sweet, aromatic, prickly gold pineapples. Hand-harvested at the optimal peak of internal caramelization.', '70', 'Piece', 'Jalpaiguri Fields, North Bengal', 'Fresh Fruits');" class="absolute bottom-2 right-2 p-1.5 rounded-full bg-white hover:bg-primary-dark hover:text-white text-stone-600 shadow-md transition-colors focus:outline-none">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          </button>
        </div>
        <div class="space-y-1.5 pt-3">
          <span class="text-[9px] font-bold text-clay uppercase tracking-widest">Gold Pineapples</span>
          <h4 class="font-extrabold text-sm sm:text-base text-primary-dark tracking-tight line-clamp-1 product-title">Gold Pineapple (Ananas)</h4>
          <p class="text-[10px] text-stone-500 line-clamp-2 product-desc">Prickly golden sweet pineapple with high vitamin content.</p>
          <div class="flex justify-between items-center pt-2">
            <span class="text-sm font-black text-primary">₹70<span class="text-[10px] text-stone-500 font-medium"> / Piece</span></span>
            <button onclick="window.openOrderModal('Gold Pineapple (Ananas)', '70', 'Piece')" class="bg-primary hover:bg-limeFresh hover:text-primary p-2 rounded-xl text-white transition-all shadow-md shadow-primary/10 hover:scale-105">
              <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            </button>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- OFFLINE ORDER CONTEXT -->
<section class="py-16 bg-primary-dark text-white relative">
  <div class="absolute inset-0 mandala-pattern opacity-15 pointer-events-none"></div>
  <div class="max-w-4xl mx-auto px-4 text-center space-y-6 relative z-20">
    <div class="w-14 h-14 rounded-full bg-limeFresh/20 mx-auto flex items-center justify-center text-limeFresh hover:scale-105 transition-transform">
      <i data-lucide="shield-check" class="w-8 h-8"></i>
    </div>
    <h3 class="text-2xl md:text-3xl font-extrabold">Satyamev Vardhanam Protection</h3>
    <p class="text-stone-300 text-xs sm:text-sm leading-relaxed max-w-xl mx-auto">
      Every product is guaranteed 100% genuine organic. If you find a single item that is stale or bruised on delivery, just WhatsApp us a photo. We will refund the amount instantly with no questions asked!
    </p>
    <div class="pt-2">
      <a href="contact.php" class="bg-white hover:bg-[#f1eeeb] text-primary-dark font-extrabold text-xs px-6 py-3.5 rounded-xl transition-all shadow-md inline-flex items-center gap-2">
        <i data-lucide="help-circle" class="w-4 h-4 text-primary"></i> Read Return Policies
      </a>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
