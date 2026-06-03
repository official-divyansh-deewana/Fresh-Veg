/**
 * Fresh Veg - Premium Vegetable and Fruit Ordering Website
 * Interactive Frontend JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
  // Initialize Lucide icons
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

  // Initialize AOS (Animate on Scroll)
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 800,
      once: true,
      easing: 'ease-out-cubic'
    });
  }

  // Sticky Header Effect
  const header = document.getElementById('navbar-header');
  if (header) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        header.classList.add('shadow-md', 'py-3');
        header.classList.remove('py-5');
      } else {
        header.classList.remove('shadow-md', 'py-3');
        header.classList.add('py-5');
      }
    });
  }

  // Mobile Hamburger Menu
  const mobileMenuBtn = document.getElementById('btn-mobile-menu');
  const mobileMenu = document.getElementById('mobile-menu');

  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
      const icon = mobileMenuBtn.querySelector('i');
      if (icon) {
        if (mobileMenu.classList.contains('hidden')) {
          icon.setAttribute('data-lucide', 'menu');
        } else {
          icon.setAttribute('data-lucide', 'x');
        }
        lucide.createIcons();
      }
    });

    // Close mobile menu on link click
    const mobileLinks = mobileMenu.querySelectorAll('a');
    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        const icon = mobileMenuBtn.querySelector('i');
        if (icon) {
          icon.setAttribute('data-lucide', 'menu');
          lucide.createIcons();
        }
      });
    });
  }

  // Back to Top Button
  const backToTopBtn = document.getElementById('back-to-top');
  if (backToTopBtn) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 300) {
        backToTopBtn.classList.add('active', 'scale-100');
        backToTopBtn.classList.remove('hidden', 'scale-0');
      } else {
        backToTopBtn.classList.remove('active', 'scale-100');
        backToTopBtn.classList.add('hidden', 'scale-0');
      }
    });

    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // Delivery Timer (Real-time countdown banner on Homepage)
  const timerElement = document.getElementById('countdown-timer');
  if (timerElement) {
    // Standard timer countdown of 4 hours
    let hours = 3;
    let minutes = 54;
    let seconds = 12;

    const interval = setInterval(() => {
      if (seconds > 0) {
        seconds--;
      } else {
        seconds = 59;
        if (minutes > 0) {
          minutes--;
        } else {
          minutes = 59;
          if (hours > 0) {
            hours--;
          } else {
            // reset to random 4 hours loop
            hours = 4;
            minutes = 0;
            seconds = 0;
          }
        }
      }

      const formattedHours = hours.toString().padStart(2, '0');
      const formattedMinutes = minutes.toString().padStart(2, '0');
      const formattedSeconds = seconds.toString().padStart(2, '0');

      timerElement.textContent = `${formattedHours}:${formattedMinutes}:${formattedSeconds}`;
    }, 1000);
  }

  // Catalog Category Filters (Products Page)
  const categoryButtons = document.querySelectorAll('.category-btn');
  const productCards = document.querySelectorAll('.product-card');

  if (categoryButtons.length > 0 && productCards.length > 0) {
    categoryButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        // Change button styles
        categoryButtons.forEach(b => {
          b.classList.remove('bg-primary', 'text-white', 'shadow-md');
          b.classList.add('bg-white', 'text-stone-700', 'hover:bg-amber-50');
        });
        btn.classList.add('bg-primary', 'text-white', 'shadow-md');
        btn.classList.remove('bg-white', 'text-stone-700', 'hover:bg-amber-50');

        const filter = btn.getAttribute('data-category');

        productCards.forEach(card => {
          const category = card.getAttribute('data-product-category');
          if (filter === 'all' || category === filter) {
            card.classList.remove('hidden');
            // Re-apply animation triggers
            card.style.opacity = '1';
            card.style.transform = 'scale(1)';
          } else {
            card.classList.add('hidden');
          }
        });
      });
    });
  }

  // Catalog Live Search Filter (Products Page)
  const searchInput = document.getElementById('product-search');
  if (searchInput && productCards.length > 0) {
    searchInput.addEventListener('input', (e) => {
      const query = e.target.value.toLowerCase().trim();

      productCards.forEach(card => {
        const productName = card.querySelector('.product-title').textContent.toLowerCase();
        const shortDesc = card.querySelector('.product-desc')?.textContent.toLowerCase() || '';

        if (productName.includes(query) || shortDesc.includes(query)) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });
    });
  }

  // ORDER MODAL & WA-TRANSIT SYSTEM
  const orderModal = document.getElementById('order-modal');
  const modalCloseBtn = document.getElementById('close-modal-btn');
  const modalCancelBtn = document.getElementById('cancel-modal-btn');
  const orderForm = document.getElementById('whatsapp-order-form');

  // Input elements inside order form
  const inputProductName = document.getElementById('order-product-name');
  const inputQuantity = document.getElementById('order-quantity');
  const priceIndicatorLabel = document.getElementById('order-price-val');
  const priceBlock = document.getElementById('calculated-price-block');

  let currentProductPrice = 0; // Per KG/Unit
  let currentProductUnit = 'KG';

  // Open modal globally
  window.openOrderModal = function(productName, pricePerUnit, unit = 'KG') {
    if (!orderModal) return;

    currentProductPrice = parseFloat(pricePerUnit);
    currentProductUnit = unit;

    // Prefill form values
    if (inputProductName) {
      inputProductName.value = productName;
    }
    if (inputQuantity) {
      inputQuantity.value = '1';
    }

    // Update unit text descriptors
    const unitLbl = document.getElementById('order-unit-label');
    if (unitLbl) {
      unitLbl.textContent = unit;
    }

    updateCalculatedPrice();

    // Show modal with smooth scale check
    orderModal.classList.remove('hidden');
    orderModal.classList.add('flex');
    setTimeout(() => {
      const modalBox = orderModal.querySelector('.modal-box');
      if (modalBox) {
        modalBox.classList.remove('scale-95', 'opacity-0');
        modalBox.classList.add('scale-100', 'opacity-100');
      }
    }, 10);
  };

  // Safe Close Modal
  function closeOrderModal() {
    if (!orderModal) return;
    const modalBox = orderModal.querySelector('.modal-box');
    if (modalBox) {
      modalBox.classList.remove('scale-100', 'opacity-100');
      modalBox.classList.add('scale-95', 'opacity-0');
    }
    setTimeout(() => {
      orderModal.classList.add('hidden');
      orderModal.classList.remove('flex');
    }, 200);
  }

  if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeOrderModal);
  if (modalCancelBtn) modalCancelBtn.addEventListener('click', closeOrderModal);

  // Close modal when clicking on dark dynamic overlay
  if (orderModal) {
    orderModal.addEventListener('click', (e) => {
      if (e.target === orderModal) {
        closeOrderModal();
      }
    });
  }

  // Price auto calculator when editing quantity
  if (inputQuantity) {
    inputQuantity.addEventListener('input', updateCalculatedPrice);
    inputQuantity.addEventListener('change', updateCalculatedPrice);
  }

  function updateCalculatedPrice() {
    if (!priceIndicatorLabel || !inputQuantity || currentProductPrice <= 0) return;
    const qty = parseFloat(inputQuantity.value) || 0;
    const total = (qty * currentProductPrice).toFixed(0);
    priceIndicatorLabel.textContent = `₹${total}`;
    if (priceBlock) {
      priceBlock.classList.remove('hidden');
    }
  }

  // SUBMIT WHATSAPP FORM
  if (orderForm) {
    orderForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const customerName = document.getElementById('order-customer-name').value.trim();
      const mobileNumber = document.getElementById('order-customer-phone').value.trim();
      const address = document.getElementById('order-customer-address').value.trim();
      const productName = document.getElementById('order-product-name').value.trim();
      const quantity = document.getElementById('order-quantity').value.trim();
      const deliveryNote = document.getElementById('order-delivery-note').value.trim() || 'Fresh delivery please';

      // Validation
      if (!customerName || !mobileNumber || !address || !productName || !quantity) {
        alert('Please fill out all required fields.');
        return;
      }

      // Format WhatsApp Message Body
      const waNumber = "918882829982"; // Admin Indian Number requested
      const textMessage = `Hello Fresh Veg,

I want to order:
*Product:* ${productName}
*Quantity:* ${quantity} ${currentProductUnit}
*Estimated Price:* ₹${(parseFloat(quantity) * currentProductPrice).toFixed(0)}

*Customer Details:*
--------------------------
*Name:* ${customerName}
*Phone:* ${mobileNumber}
*Address:* ${address}
*Delivery Note:* ${deliveryNote}

Thank you! Fresh Veg is amazing!`;

      const encodedMessage = encodeURIComponent(textMessage);
      const waURL = `https://wa.me/${waNumber}?text=${encodedMessage}`;

      // Open dynamic WhatsApp url in new window/tab as requested
      window.open(waURL, '_blank');
      
      // Close modal gracefully
      closeOrderModal();
    });
  }

  // PRODUCT QUICK VIEW MODAL
  const quickViewModal = document.getElementById('quick-view-modal');
  const quickViewClose = document.getElementById('close-qv-btn');

  window.openQuickView = function(name, img, desc, price, unit = 'KG', origin = 'Fresh Indian Farm', category = 'Fresh Garden') {
    if (!quickViewModal) return;

    document.getElementById('qv-title').textContent = name;
    document.getElementById('qv-img').src = img;
    document.getElementById('qv-desc').textContent = desc;
    document.getElementById('qv-price').textContent = `₹${price}`;
    document.getElementById('qv-unit').textContent = ` / ${unit}`;
    document.getElementById('qv-origin').textContent = origin;
    document.getElementById('qv-category').textContent = category;

    // Attach order details dynamically to Order Now button inside Quick View
    const qvOrderBtn = document.getElementById('qv-order-btn');
    if (qvOrderBtn) {
      qvOrderBtn.onclick = function() {
        // Close Quick View and open Order Modal
        quickViewModal.classList.add('hidden');
        window.openOrderModal(name, price, unit);
      };
    }

    quickViewModal.classList.remove('hidden');
    quickViewModal.classList.add('flex');
    setTimeout(() => {
      const qvBox = quickViewModal.querySelector('.modal-box');
      if (qvBox) {
        qvBox.classList.remove('scale-95', 'opacity-0');
        qvBox.classList.add('scale-100', 'opacity-100');
      }
    }, 10);
  };

  if (quickViewClose) {
    quickViewClose.addEventListener('click', () => {
      if (!quickViewModal) return;
      const qvBox = quickViewModal.querySelector('.modal-box');
      if (qvBox) {
        qvBox.classList.remove('scale-100', 'opacity-100');
        qvBox.classList.add('scale-95', 'opacity-0');
      }
      setTimeout(() => {
        quickViewModal.classList.add('hidden');
        quickViewModal.classList.remove('flex');
      }, 200);
    });
  }

  if (quickViewModal) {
    quickViewModal.addEventListener('click', (e) => {
      if (e.target === quickViewModal) {
        quickViewClose.click();
      }
    });
  }

  // Special Home Page offer popup standard timing trigger (After 6 seconds)
  const offerPopup = document.getElementById('special-offer-popup');
  const offerPopupClose = document.getElementById('close-offer-popup');
  if (offerPopup) {
    setTimeout(() => {
      // Check session storage so we do not annoy users who already closed it
      if (!sessionStorage.getItem('fresh_veg_offer_closed')) {
        offerPopup.classList.remove('hidden');
        offerPopup.classList.add('flex');
        setTimeout(() => {
          const innerBox = offerPopup.querySelector('.modal-box');
          if (innerBox) {
             innerBox.classList.remove('scale-95', 'opacity-0', 'translate-y-10');
             innerBox.classList.add('scale-100', 'opacity-100', 'translate-y-0');
          }
        }, 10);
      }
    }, 7000);

    if (offerPopupClose) {
      offerPopupClose.addEventListener('click', () => {
        const innerBox = offerPopup.querySelector('.modal-box');
        if (innerBox) {
          innerBox.classList.add('scale-95', 'opacity-0', 'translate-y-10');
        }
        setTimeout(() => {
          offerPopup.classList.add('hidden');
          offerPopup.classList.remove('flex');
          sessionStorage.setItem('fresh_veg_offer_closed', 'true');
        }, 200);
      });
    }
  }

  // FAQ Accordion Toggle (Contact Page)
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const btn = item.querySelector('.faq-btn');
    const answer = item.querySelector('.faq-answer');
    const plusIcon = item.querySelector('.plus-icon');
    const minusIcon = item.querySelector('.minus-icon');
    
    if (btn && answer) {
      btn.addEventListener('click', () => {
        // Toggle the target answer transition
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', !expanded);
        answer.classList.toggle('hidden');
        
        if (plusIcon && minusIcon) {
          plusIcon.classList.toggle('hidden');
          minusIcon.classList.toggle('hidden');
        }
      });
    }
  });

  // GSAP custom animations if GSAP is available
  if (typeof gsap !== 'undefined') {
    // Elegant floating animations for organic vegetable/fruit illustrations
    gsap.to('.hero-floating-item-1', {
      y: -15,
      rotation: 12,
      duration: 3.5,
      yoyo: true,
      repeat: -1,
      ease: "power1.inOut"
    });
    gsap.to('.hero-floating-item-2', {
      y: 18,
      rotation: -10,
      duration: 4.2,
      yoyo: true,
      repeat: -1,
      ease: "power1.inOut"
    });
    gsap.to('.hero-floating-item-3', {
      y: -10,
      rotation: 8,
      duration: 3,
      yoyo: true,
      repeat: -1,
      ease: "power1.inOut"
    });
  }

  // Standalone order.php navigation prefilled triggers
  const urlParams = new URLSearchParams(window.location.search);
  const paramProduct = urlParams.get('product');
  const paramPrice = urlParams.get('price');
  const paramUnit = urlParams.get('unit') || 'KG';

  if (paramProduct && paramPrice) {
    setTimeout(() => {
      window.openOrderModal(decodeURIComponent(paramProduct), paramPrice, paramUnit);
    }, 250);
  } else if (window.location.pathname.endsWith('order.php') || window.location.pathname === '/order') {
    // Standard direct navigation to order page opens default Combo Order pack
    setTimeout(() => {
      window.openOrderModal('Seasonal Organic Subzi Combo Pack', '249', 'Pack');
    }, 250);
  }
});
