<!-- ORDER MODAL: Premium Dynamic WhatsApp Ordering Popup -->
<div id="order-modal" class="fixed inset-0 z-55 hidden items-center justify-center p-4 bg-stone-900/65 backdrop-blur-md transition-all duration-300">
  <div class="modal-box bg-cream w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl border border-primary-light/10 transform transition-all duration-300 scale-95 opacity-0 flex flex-col">
    
    <!-- Top Terracotta Rangoli Banner Accent -->
    <div class="h-2.5 bg-gradient-to-r from-primary via-limeFresh to-terracotta"></div>
    
    <!-- Modal Header -->
    <div class="p-6 pb-4 border-b border-primary-light/5 flex items-center justify-between bg-primary-dark text-white">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-limeFresh/20 flex items-center justify-center text-limeFresh">
          <svg class="w-5 h-5 fill-limeFresh" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12C20,13.78 19.42,15.42 18.45,16.74C18,15.65 17.06,14.71 15.96,14.24C16.61,13.6 17,12.72 17,11.75C17,10 15.6,8.59 13.88,8.59C13,8.59 12.21,8.96 11.64,9.54C11.3,9.2 11.12,8.73 11.12,8.24A2.37,2.37 0 0,1 13.5,5.88A2.37,2.37 0 0,1 15.88,8.25H17.88A4.37,4.37 0 0,0 13.5,3.88A4.37,4.37 0 0,0 9.12,8.25C9.12,9.32 9.5,10.3 10.12,11.06C9.12,11.53 8.35,12.38 8.08,13.43C7.43,12.92 7,12.11 7,11.19A3.81,3.81 0 0,1 10.81,7.38H11.81V5.38H10.81A5.81,5.81 0 0,0 5,11.19C5,13.25 6.06,15.07 7.68,16.14C6.63,17.43 6,19.06 6,20.84C6,21.05 6,21.27 6.04,21.47C6.04,21.47 12,18.5 12,14C12,18.5 17.96,21.47 17.96,21.47C18,21.27 18,21.05 18,20.84C18,19.06 17.37,17.43 16.32,16.14C17.94,15.07 19,13.25 19,11.19V11.19C19,11.19 12,7.5 12,4M12,12A1,1 0 0,1 13,13A1,1 0 0,1 12,14A1,1 0 0,1 11,13A1,1 0 0,1 12,12Z"/>
          </svg>
        </div>
        <div>
          <h3 class="font-bold text-lg tracking-tight">Express WhatsApp Checkout</h3>
          <p class="text-xs text-accent-light/75">Instantly dispatches order to our farm admin</p>
        </div>
      </div>
      <button id="close-modal-btn" class="p-1 rounded-full hover:bg-white/10 text-stone-300 hover:text-white transition-colors focus:outline-none">
        <i data-lucide="x" class="w-6 h-6"></i>
      </button>
    </div>

    <!-- Modal Form Content Body -->
    <form id="whatsapp-order-form" class="p-6 overflow-y-auto space-y-4 max-h-[80vh]">
      
      <!-- Auto-Filled Selected Product Details -->
      <div class="p-3.5 rounded-2xl bg-amber-50/50 border border-amber-200/40 flex items-center justify-between">
        <div>
          <label class="block text-[10px] uppercase tracking-wider font-extrabold text-clay mb-0.5">Selected Item</label>
          <input type="text" id="order-product-name" readonly class="bg-transparent border-none p-0 text-primary font-bold text-base focus:ring-0 focus:outline-none w-full" value="">
        </div>
        
        <div class="text-right">
          <label class="block text-[10px] uppercase tracking-wider font-extrabold text-clay mb-0.5">Quantity</label>
          <div class="flex items-center gap-1.5 justify-end">
            <input type="number" id="order-quantity" min="1" step="0.5" required class="w-16 text-center text-sm font-bold bg-white text-stone-800 border border-primary-light/20 rounded-lg p-1 focus:ring-1 focus:ring-primary focus:outline-none" value="1">
            <span id="order-unit-label" class="text-xs font-semibold text-stone-600">KG</span>
          </div>
        </div>
      </div>

      <!-- Real-time Est Cost Banner (Will animate with JS) -->
      <div id="calculated-price-block" class="bg-primary/5 py-2.5 px-4 rounded-xl flex justify-between items-center text-xs font-semibold text-primary">
        <span class="flex items-center gap-1">
          <i data-lucide="calculator" class="w-4 h-4 text-primary-light"></i> Estimated Fresh Produce Value:
        </span>
        <span id="order-price-val" class="text-sm font-extrabold text-primary-dark">₹0</span>
      </div>

      <!-- Customer Detail Inputs -->
      <div class="space-y-3.5">
        <div>
          <label for="order-customer-name" class="block text-xs font-semibold text-stone-700 mb-1 flex items-center gap-1.5">
            <i data-lucide="user" class="w-3.5 h-3.5 text-primary-light"></i> Full Name <span class="text-rose-500">*</span>
          </label>
          <input type="text" id="order-customer-name" required placeholder="Enter Rahul Sharma or your name" class="w-full text-sm bg-white border border-stone-200 rounded-xl p-3 focus:border-primary-light focus:ring-2 focus:ring-primary/10 focus:outline-none transition-all">
        </div>

        <div>
          <label for="order-customer-phone" class="block text-xs font-semibold text-stone-700 mb-1 flex items-center gap-1.5">
            <i data-lucide="smartphone" class="w-3.5 h-3.5 text-primary-light"></i> WhatsApp Phone Number <span class="text-rose-500">*</span>
          </label>
          <input type="tel" id="order-customer-phone" required placeholder="Enter your 10-digit mobile number" class="w-full text-sm bg-white border border-stone-200 rounded-xl p-3 focus:border-primary-light focus:ring-2 focus:ring-primary/10 focus:outline-none transition-all">
          <p class="text-[10px] text-stone-400 mt-1">Saves tracking info for shipping dispatch notifications</p>
        </div>

        <div>
          <label for="order-customer-address" class="block text-xs font-semibold text-stone-700 mb-1 flex items-center gap-1.5">
            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-primary-light"></i> Complete Delivery Address <span class="text-rose-500">*</span>
          </label>
          <textarea id="order-customer-address" required rows="2" placeholder="House/Flat No, Apartment, Street Name, Landmark, City (e.g. Kolkata)" class="w-full text-sm bg-white border border-stone-200 rounded-xl p-3 focus:border-primary-light focus:ring-2 focus:ring-primary/10 focus:outline-none transition-all resize-none"></textarea>
        </div>

        <div>
          <label for="order-delivery-note" class="block text-xs font-semibold text-stone-700 mb-1 flex items-center gap-1.5">
            <i data-lucide="file-text" class="w-3.5 h-3.5 text-primary-light"></i> Special Instruction/Delivery Note
          </label>
          <input type="text" id="order-delivery-note" placeholder="E.g., Call before delivery, deliver fresh leafy greens" class="w-full text-sm bg-white border border-stone-200 rounded-xl p-3 focus:border-primary-light focus:ring-2 focus:ring-primary/10 focus:outline-none transition-all">
        </div>
      </div>

      <!-- Footer Action Triggers -->
      <div class="flex items-center gap-3 pt-3 border-t border-primary-light/5">
        <button type="button" id="cancel-modal-btn" class="flex-1 py-3 text-sm font-semibold rounded-xl text-stone-500 hover:text-stone-800 hover:bg-stone-100 transition-colors">
          Cancel
        </button>
        <button type="submit" class="flex-2 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-emerald-500/20 hover:scale-102 flex items-center justify-center gap-2">
          <!-- Custom WhatsApp Icon SVG -->
          <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.004 2c-5.51 0-9.99 4.48-9.99 9.99 0 2.09.64 4.04 1.73 5.66l-1.13 4.14 4.25-1.11c1.55.95 3.37 1.5 5.14 1.5 5.51 0 9.99-4.48 9.99-9.99S17.514 2 12.004 2zm5.82 14.12c-.25.71-1.22 1.29-1.95 1.37-.49.05-1.13.08-3.23-.79-2.69-1.11-4.42-3.84-4.56-4.02-.13-.18-1.11-1.47-1.11-2.81 0-1.34.7-1.99.95-2.25.25-.26.54-.32.72-.32s.36.01.52.02c.17.01.4.01.62.53.23.55.77 1.88.84 2.02.07.14.12.31.02.5-.1.19-.15.31-.3.48-.15.17-.32.39-.46.52-.16.15-.33.31-.14.63.19.31.85 1.4 1.81 2.25.78.69 1.44.91 1.76 1.07.31.16.5-.14.69-.34.19-.21.78-.91.99-1.22.21-.31.42-.26.71-.16s1.84.87 2.16 1.02c.31.16.53.23.6.36.08.12.08.73-.17 1.44z"/>
          </svg>
          Send Order on WhatsApp
        </button>
      </div>
    </form>
  </div>
</div>
