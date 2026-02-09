// Initialize Lucide icons
lucide.createIcons();

// Catalog mega menu functionality
const catalogBtn = document.getElementById('catalogBtn');
const megaMenu = document.getElementById('megaMenu');

catalogBtn.addEventListener('click', () => {
    catalogBtn.classList.toggle('active');
    megaMenu.classList.toggle('active');
    lucide.createIcons();
});

// Close menu when clicking outside
document.addEventListener('click', (e) => {
    if (!catalogBtn.contains(e.target) && !megaMenu.contains(e.target)) {
        catalogBtn.classList.remove('active');
        megaMenu.classList.remove('active');
    }
});

// Category hover effect
const categories = document.querySelectorAll('.mega-menu-category');
categories.forEach(cat => {
    cat.addEventListener('mouseenter', () => {
        categories.forEach(c => c.classList.remove('active'));
        cat.classList.add('active');
    });
});

// Search dropdown functionality
const searchInput = document.getElementById('searchInput');
const searchDropdown = document.getElementById('searchDropdown');

searchInput.addEventListener('focus', () => {
    searchDropdown.classList.add('active');
    searchInput.classList.add('active');
    lucide.createIcons();
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
        searchDropdown.classList.remove('active');
        searchInput.classList.remove('active');
    }
});

// Handle remove buttons for recent searches
const removeButtons = document.querySelectorAll('.search-dropdown-item-remove');
removeButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        btn.closest('.search-dropdown-item').remove();
    });
});

// Handle clear all
const clearBtn = document.querySelector('.search-dropdown-clear');
clearBtn.addEventListener('click', (e) => {
    e.preventDefault();
    const recentItems = document.querySelectorAll('.search-dropdown-section:first-of-type .search-dropdown-item');
    recentItems.forEach(item => item.remove());
});

// Cart dropdown functionality
const cartIcon = document.getElementById('cartIcon');
const cartDropdown = document.getElementById('cartDropdown');
const cartClose = document.getElementById('cartClose');

cartIcon.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    cartDropdown.classList.toggle('active');
    lucide.createIcons();
});

cartClose.addEventListener('click', (e) => {
    e.stopPropagation();
    cartDropdown.classList.remove('active');
});

// Close cart dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!cartIcon.contains(e.target) && !cartDropdown.contains(e.target)) {
        cartDropdown.classList.remove('active');
    }
});

// Prevent dropdown from closing when clicking inside
cartDropdown.addEventListener('click', (e) => {
    e.stopPropagation();
});

// Quantity buttons
document.querySelectorAll('.cart-dropdown .quantity-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const quantityValue = btn.parentElement.querySelector('.quantity-value');
        let currentValue = parseInt(quantityValue.textContent);

        if (btn.textContent === '+') {
            quantityValue.textContent = currentValue + 1;
        } else if (btn.textContent === '−' && currentValue > 1) {
            quantityValue.textContent = currentValue - 1;
        }
    });
});

// Remove item buttons
document.querySelectorAll('.cart-item-remove').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        btn.closest('.cart-item').remove();
        lucide.createIcons();

        // Check if cart is empty
        const remainingItems = document.querySelectorAll('.cart-item').length;
        if (remainingItems === 0) {
            // Update badge
            document.querySelector('.cart-badge').textContent = '0';
        } else {
            document.querySelector('.cart-badge').textContent = remainingItems;
        }
    });
});

// ========================================
// MOBILE STICKY BAR & SIDEBAR FUNCTIONALITY
// ========================================

// ===== Elements =====
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
const mobileMenuSidebar = document.getElementById('mobileMenuSidebar');
const mobileMenuClose = document.getElementById('mobileMenuClose');
const mobileCatalogToggle = document.getElementById('mobileCatalogToggle');
const mobileCatalogSubmenu = document.getElementById('mobileCatalogSubmenu');

const mobileCartBtn = document.getElementById('mobileCartBtn');
const mobileCartOverlay = document.getElementById('mobileCartOverlay');
const mobileCartSidebar = document.getElementById('mobileCartSidebar');
const mobileCartClose = document.getElementById('mobileCartClose');

const mobileSearchInput = document.getElementById('mobileSearchInput');
const mobileSearchDropdown = document.getElementById('mobileSearchDropdown');

// ===== Mobile Menu Functions =====
function openMobileMenu() {
    mobileMenuOverlay.classList.add('active');
    mobileMenuSidebar.classList.add('active');
    document.body.classList.add('menu-open');
    lucide.createIcons();
}

function closeMobileMenu() {
    mobileMenuOverlay.classList.remove('active');
    mobileMenuSidebar.classList.remove('active');
    document.body.classList.remove('menu-open');
}

mobileMenuBtn.addEventListener('click', openMobileMenu);
mobileMenuClose.addEventListener('click', closeMobileMenu);
mobileMenuOverlay.addEventListener('click', closeMobileMenu);

// Catalog submenu toggle
mobileCatalogToggle.addEventListener('click', function () {
    mobileCatalogSubmenu.classList.toggle('active');
    const arrow = this.querySelector('.mobile-menu-item-arrow');
    if (mobileCatalogSubmenu.classList.contains('active')) {
        arrow.style.transform = 'rotate(180deg)';
    } else {
        arrow.style.transform = 'rotate(0deg)';
    }
});

// ===== Mobile Cart Functions =====
function openMobileCart() {
    mobileCartOverlay.classList.add('active');
    mobileCartSidebar.classList.add('active');
    document.body.classList.add('menu-open');
    lucide.createIcons();
}

function closeMobileCart() {
    mobileCartOverlay.classList.remove('active');
    mobileCartSidebar.classList.remove('active');
    document.body.classList.remove('menu-open');
}

mobileCartBtn.addEventListener('click', openMobileCart);
mobileCartClose.addEventListener('click', closeMobileCart);
mobileCartOverlay.addEventListener('click', closeMobileCart);

// ===== Mobile Cart Quantity & Remove =====
document.querySelectorAll('.mobile-cart-qty-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const qtyEl = this.parentElement.querySelector('.mobile-cart-qty-value');
        let qty = parseInt(qtyEl.textContent);

        if (this.dataset.action === 'plus') {
            qty++;
        } else if (this.dataset.action === 'minus' && qty > 1) {
            qty--;
        }

        qtyEl.textContent = qty;
        updateMobileCartTotals();
        syncCartBadges();
    });
});

document.querySelectorAll('.mobile-cart-item-remove').forEach(btn => {
    btn.addEventListener('click', function () {
        const item = this.closest('.mobile-cart-item');
        item.style.transition = 'all 0.3s';
        item.style.opacity = '0';
        item.style.transform = 'translateX(50px)';

        setTimeout(() => {
            item.remove();
            updateMobileCartTotals();
            syncCartBadges();
            checkMobileCartEmpty();
        }, 300);
    });
});

function updateMobileCartTotals() {
    const items = document.querySelectorAll('.mobile-cart-item');
    let total = 0;
    let count = 0;

    items.forEach(item => {
        const price = parseInt(item.dataset.price) || 0;
        const qty = parseInt(item.querySelector('.mobile-cart-qty-value').textContent);
        total += price * qty;
        count += qty;
    });

    const formatted = total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' UZS';

    document.getElementById('mobileCartSubtotal').textContent = formatted;
    document.getElementById('mobileCartTotal').textContent = formatted;
    document.getElementById('mobileCartCount').textContent = items.length + ' item' + (items.length !== 1 ? 's' : '');

    // Sync with desktop
    const desktopTotal = document.querySelector('.cart-total-amount');
    if (desktopTotal) desktopTotal.textContent = formatted;
}

function syncCartBadges() {
    const items = document.querySelectorAll('.mobile-cart-item');
    let count = 0;
    items.forEach(item => {
        count += parseInt(item.querySelector('.mobile-cart-qty-value').textContent);
    });

    const mobileBadge = document.getElementById('mobileCartBadge');
    const desktopBadge = document.querySelector('.cart-badge');

    if (mobileBadge) {
        mobileBadge.textContent = count;
        mobileBadge.style.display = count > 0 ? 'flex' : 'none';
    }
    if (desktopBadge) {
        desktopBadge.textContent = count;
    }
}

function checkMobileCartEmpty() {
    const items = document.querySelectorAll('.mobile-cart-item');
    if (items.length === 0) {
        document.getElementById('mobileCartItems').innerHTML = `
            <div class="mobile-cart-empty">
                <div class="mobile-cart-empty-icon">🛒</div>
                <div class="mobile-cart-empty-title">Your cart is empty</div>
                <div class="mobile-cart-empty-text">Looks like you haven't added any items yet</div>
                <button class="mobile-cart-empty-btn" onclick="closeMobileCart()">Start Shopping</button>
            </div>
        `;
        document.getElementById('mobileCartFooter').style.display = 'none';
    }
}

// ===== Mobile Search Dropdown =====
mobileSearchInput.addEventListener('focus', function () {
    mobileSearchDropdown.classList.add('active');
    lucide.createIcons();
});

document.addEventListener('click', function (e) {
    if (!mobileSearchInput.contains(e.target) && !mobileSearchDropdown.contains(e.target)) {
        mobileSearchDropdown.classList.remove('active');
    }
});

// Clear recent searches
document.getElementById('mobileClearRecent').addEventListener('click', function () {
    document.getElementById('mobileRecentSearches').innerHTML = '';
});

// Remove individual search items
document.querySelectorAll('.mobile-search-item .remove-item').forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        this.closest('.mobile-search-item').remove();
    });
});

// Search item click
document.querySelectorAll('.mobile-search-item').forEach(item => {
    item.addEventListener('click', function () {
        const text = this.querySelector('span').textContent;
        mobileSearchInput.value = text;
        mobileSearchDropdown.classList.remove('active');
        // Trigger search
        console.log('Searching:', text);
    });
});

// ===== Keyboard & Swipe =====
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeMobileMenu();
        closeMobileCart();
        mobileSearchDropdown.classList.remove('active');
    }
});

// Swipe to close menu (left)
let touchStartX = 0;
mobileMenuSidebar.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
}, { passive: true });

mobileMenuSidebar.addEventListener('touchend', (e) => {
    const touchEndX = e.changedTouches[0].screenX;
    if (touchStartX - touchEndX > 80) {
        closeMobileMenu();
    }
}, { passive: true });

// Swipe to close cart (right)
mobileCartSidebar.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
}, { passive: true });

mobileCartSidebar.addEventListener('touchend', (e) => {
    const touchEndX = e.changedTouches[0].screenX;
    if (touchEndX - touchStartX > 80) {
        closeMobileCart();
    }
}, { passive: true });

// Initialize
syncCartBadges();


// Product Image Slideshow
document.querySelectorAll('.product-image-container').forEach(container => {
    const wrapper = container.querySelector('.product-images-wrapper');
    const dots = container.querySelectorAll('.product-image-dot');
    const images = wrapper?.querySelectorAll('img');

    if (!wrapper || !dots.length || !images?.length) return;

    const totalImages = images.length;

    function goToSlide(index) {
        if (index < 0 || index >= totalImages) return;
        wrapper.style.transform = `translateX(-${index * 100}%)`;
        dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
        wrapper.dataset.current = index;
    }

    // Desktop: Mouse movement left/right over image
    container.addEventListener('mousemove', e => {
        const rect = container.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const percent = x / rect.width;
        const index = Math.floor(percent * totalImages);
        goToSlide(Math.min(index, totalImages - 1));
    });

    // Reset to first image on mouse leave
    container.addEventListener('mouseleave', () => {
        goToSlide(0);
    });

    // Mobile: Touch swipe
    let touchStartX = 0;
    let currentOnStart = 0;

    wrapper.addEventListener('touchstart', e => {
        touchStartX = e.changedTouches[0].screenX;
        currentOnStart = parseInt(wrapper.dataset.current);
    }, { passive: true });

    wrapper.addEventListener('touchend', e => {
        const touchEndX = e.changedTouches[0].screenX;
        const diff = touchStartX - touchEndX;

        if (Math.abs(diff) > 40) {
            if (diff > 0) {
                goToSlide(currentOnStart + 1);
            } else {
                goToSlide(currentOnStart - 1);
            }
        }
    }, { passive: true });
});

// Mega Menu - Dynamic panel switching
const megaMenuCategories = document.querySelectorAll('.mega-menu-category');
const megaMenuPanels = document.querySelectorAll('.mega-menu-panel');

megaMenuCategories.forEach(category => {
    category.addEventListener('mouseenter', function () {
        const targetSlug = this.dataset.category;

        // Update active category
        megaMenuCategories.forEach(c => c.classList.remove('active'));
        this.classList.add('active');

        // Update active panel
        megaMenuPanels.forEach(panel => {
            panel.classList.remove('active');
            if (panel.dataset.panel === targetSlug) {
                panel.classList.add('active');
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const dropdownWrapper = document.querySelector('.user-dropdown-wrapper');
    const dropdownTrigger = document.getElementById('userDropdownTrigger');
    const dropdownMenu = document.getElementById('userDropdownMenu');

    if (dropdownTrigger && dropdownMenu) {
        // Toggle on click
        dropdownTrigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropdownWrapper.classList.toggle('active');

            // Reinitialize Lucide icons in dropdown
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        // Close when clicking outside
        document.addEventListener('click', function (e) {
            if (!dropdownWrapper.contains(e.target)) {
                dropdownWrapper.classList.remove('active');
            }
        });

        // Close on escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                dropdownWrapper.classList.remove('active');
            }
        });

        // Prevent menu from closing when clicking inside
        dropdownMenu.addEventListener('click', function (e) {
            // Allow links and form submissions to work normally
            if (e.target.tagName === 'A' || e.target.closest('form')) {
                return;
            }
            e.stopPropagation();
        });
    }
});