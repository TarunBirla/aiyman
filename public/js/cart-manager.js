/**
 * Cart Manager - Robust Add to Cart System
 * Handles all cart operations with proper error handling and UI updates
 */
class CartManager {
    constructor(options = {}) {
        this.cart = null;
        this.isLoading = false;
        this.loadingItems = new Set();
        this.itemsInCart = new Set(); // Track products in cart

        this.options = {
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',
            baseUrl: options.baseUrl || '/cart/contents',
            onCartUpdate: options.onCartUpdate || null,
            onError: options.onError || null,
            debug: options.debug || false,
        };

        this.endpoints = {
            index: `${this.options.baseUrl}`,
            store: `${this.options.baseUrl}`,
            update: `${this.options.baseUrl}/{id}`,
            destroy: `${this.options.baseUrl}/{id}`,
            clear: `${this.options.baseUrl}/clear`,
            count: `${this.options.baseUrl}/count`,
            validate: `${this.options.baseUrl}/validate`,
        };

        this.init();
    }

    async init() {
        try {
            await this.loadCart();
            this.bindEvents();
            this.bindDropdownEvents();
            this.log('Cart Manager initialized');
        } catch (error) {
            this.log('Initialization failed:', error);
        }
    }

    log(...args) {
        if (this.options.debug) {
            console.log('[CartManager]', ...args);
        }
    }

    /**
     * Make API request with error handling
     */
    async request(url, method = 'GET', data = null) {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': this.options.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        };

        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(url, options);
            const result = await response.json();

            if (!response.ok && !result.success) {
                throw new Error(result.message || `HTTP error! status: ${response.status}`);
            }

            return result;
        } catch (error) {
            this.log('Request failed:', error);
            throw error;
        }
    }

    /**
     * Load cart from server
     */
    async loadCart() {
        try {
            this.isLoading = true;
            const response = await this.request(this.endpoints.index);
            this.cart = response.data || response.cart;
            this.syncItemsInCart(); // Sync items in cart
            this.updateAllUI();
            return this.cart;
        } catch (error) {
            this.log('Failed to load cart:', error);
            this.cart = this.getEmptyCart();
            this.updateAllUI();
        } finally {
            this.isLoading = false;
        }
    }

    /**
     * Sync itemsInCart set with current cart data
     */
    syncItemsInCart() {
        this.itemsInCart.clear();
        if (this.cart?.items) {
            this.cart.items.forEach(item => {
                this.itemsInCart.add(item.product_id);
            });
        }
        this.updateAllAddToCartButtons();
    }

    /**
     * Update all add to cart buttons based on cart state
     */
    updateAllAddToCartButtons() {
        document.querySelectorAll('[data-add-to-cart]').forEach(btn => {
            const productId = parseInt(btn.dataset.addToCart);
            if (this.itemsInCart.has(productId)) {
                this.setButtonInCartState(productId, true, btn);
            } else {
                this.setButtonInCartState(productId, false, btn);
            }
        });
    }

    /**
     * Check if product is in cart
     */
    isProductInCart(productId) {
        return this.itemsInCart.has(productId);
    }

    /**
     * Add item to cart
     */
    async addItem(productId, quantity = 1, options = {}) {
        if (this.isLoading || this.loadingItems.has(productId)) {
            this.log('Request blocked - already loading');
            return null;
        }

        const { showNotification = true, buttonElement = null } = options;

        try {
            this.loadingItems.add(productId);
            this.setButtonLoading(productId, true, buttonElement);

            const response = await this.request(this.endpoints.store, 'POST', {
                product_id: productId,
                quantity: quantity,
            });

            if (response.success) {
                this.cart = response.cart;
                this.itemsInCart.add(productId); // Track this product
                this.updateAllUI();

                // Set button to "In Cart" state
                this.setButtonInCartState(productId, true, buttonElement);

                if (showNotification) {
                    this.showNotification(response.message, 'success');
                }

                this.animateCartBadge();
                this.showCartPreview();

                if (this.options.onCartUpdate) {
                    this.options.onCartUpdate(this.cart, 'add', response.item);
                }
            } else {
                if (showNotification) {
                    this.showNotification(response.message, 'error');
                }
                if (this.options.onError) {
                    this.options.onError(response);
                }
            }

            return response;
        } catch (error) {
            this.showNotification('Failed to add item to cart. Please try again.', 'error');
            if (this.options.onError) {
                this.options.onError({ message: error.message, error_code: 'NETWORK_ERROR' });
            }
            return null;
        } finally {
            this.loadingItems.delete(productId);
            // Don't reset loading state here if successful - let setButtonInCartState handle it
            if (!this.itemsInCart.has(productId)) {
                this.setButtonLoading(productId, false, buttonElement);
            }
        }
    }

    /**
     * Update item quantity
     */
    async updateQuantity(cartItemId, quantity, options = {}) {
        if (this.isLoading || this.loadingItems.has(`item-${cartItemId}`)) {
            return null;
        }

        const { showNotification = false } = options;

        try {
            this.loadingItems.add(`item-${cartItemId}`);
            this.setItemLoading(cartItemId, true);

            const url = this.endpoints.update.replace('{id}', cartItemId);
            const response = await this.request(url, 'PUT', { quantity });

            if (response.success) {
                this.cart = response.cart;
                this.updateAllUI();

                if (this.options.onCartUpdate) {
                    this.options.onCartUpdate(this.cart, 'update', response.item);
                }
            } else {
                if (showNotification) {
                    this.showNotification(response.message, 'error');
                }
                // Reload cart to sync state
                await this.loadCart();
            }

            return response;
        } catch (error) {
            this.showNotification('Failed to update quantity.', 'error');
            await this.loadCart();
            return null;
        } finally {
            this.loadingItems.delete(`item-${cartItemId}`);
            this.setItemLoading(cartItemId, false);
        }
    }

    /**
     * Increment item quantity
     */
    async incrementQuantity(cartItemId) {
        const item = this.cart?.items?.find(i => i.id === cartItemId);
        if (item) {
            const newQty = Math.min(item.quantity + 1, item.max_quantity);
            if (newQty > item.quantity) {
                return this.updateQuantity(cartItemId, newQty);
            } else {
                this.showNotification('Maximum quantity reached.', 'warning');
            }
        }
        return null;
    }

    /**
     * Decrement item quantity
     */
    async decrementQuantity(cartItemId) {
        const item = this.cart?.items?.find(i => i.id === cartItemId);
        if (item) {
            if (item.quantity > 1) {
                return this.updateQuantity(cartItemId, item.quantity - 1);
            } else {
                return this.removeItem(cartItemId);
            }
        }
        return null;
    }

    /**
     * Remove item from cart
     */
    async removeItem(cartItemId, options = {}) {
        const { showNotification = true, confirm = false } = options;

        if (confirm && !window.confirm('Remove this item from cart?')) {
            return null;
        }

        if (this.loadingItems.has(`item-${cartItemId}`)) {
            return null;
        }

        // Find product ID before removing
        const item = this.cart?.items?.find(i => i.id === cartItemId);
        const productId = item?.product_id;

        try {
            this.loadingItems.add(`item-${cartItemId}`);
            this.setItemLoading(cartItemId, true);

            const url = this.endpoints.destroy.replace('{id}', cartItemId);
            const response = await this.request(url, 'DELETE');

            if (response.success) {
                this.cart = response.cart;

                // Remove from tracking and reset button state
                if (productId) {
                    this.itemsInCart.delete(productId);
                    this.setButtonInCartState(productId, false);
                }

                this.updateAllUI();

                if (showNotification) {
                    this.showNotification('Item removed from cart.', 'success');
                }

                if (this.options.onCartUpdate) {
                    this.options.onCartUpdate(this.cart, 'remove', { id: cartItemId });
                }
            } else {
                if (showNotification) {
                    this.showNotification(response.message, 'error');
                }
            }

            return response;
        } catch (error) {
            this.showNotification('Failed to remove item.', 'error');
            return null;
        } finally {
            this.loadingItems.delete(`item-${cartItemId}`);
        }
    }

    /**
     * Clear entire cart
     */
    async clearCart(options = {}) {
        const { showNotification = true, confirm = true } = options;

        if (confirm && !window.confirm('Are you sure you want to clear your cart?')) {
            return null;
        }

        try {
            this.isLoading = true;
            const response = await this.request(this.endpoints.clear, 'POST');

            if (response.success) {
                this.cart = response.cart;
                this.itemsInCart.clear(); // Clear all tracked items
                this.updateAllAddToCartButtons(); // Reset all buttons
                this.updateAllUI();

                if (showNotification) {
                    this.showNotification('Cart cleared.', 'success');
                }

                if (this.options.onCartUpdate) {
                    this.options.onCartUpdate(this.cart, 'clear', null);
                }
            }

            return response;
        } catch (error) {
            this.showNotification('Failed to clear cart.', 'error');
            return null;
        } finally {
            this.isLoading = false;
        }
    }

    /**
     * Validate cart for checkout
     */
    async validateCart() {
        try {
            const response = await this.request(this.endpoints.validate);
            return response.data;
        } catch (error) {
            this.log('Validation failed:', error);
            return { valid: false, errors: ['Failed to validate cart.'] };
        }
    }

    /**
     * Get empty cart structure
     */
    getEmptyCart() {
        return {
            id: null,
            items: [],
            total_items: 0,
            total_unique_items: 0,
            subtotal: 0,
            total: 0,
            formatted_subtotal: '0 UZS',
            formatted_total: '0 UZS',
            is_empty: true,
        };
    }

    /**
     * Bind event listeners using event delegation
     */
    bindEvents() {
        document.addEventListener('click', (e) => {
            // Add to cart buttons
            const addToCartBtn = e.target.closest('[data-add-to-cart]');
            if (addToCartBtn) {
                e.preventDefault();
                e.stopPropagation();
                const productId = parseInt(addToCartBtn.dataset.addToCart || addToCartBtn.dataset.productId);
                const quantity = parseInt(addToCartBtn.dataset.quantity) || 1;

                if (productId) {
                    this.addItem(productId, quantity, { buttonElement: addToCartBtn });
                }
                return;
            }

            // Quantity increment
            const incrementBtn = e.target.closest('[data-cart-increment]');
            if (incrementBtn) {
                e.preventDefault();
                e.stopPropagation();
                const cartItemId = parseInt(incrementBtn.dataset.cartIncrement || incrementBtn.closest('[data-cart-item-id]')?.dataset.cartItemId);
                this.log('Increment clicked, cartItemId:', cartItemId);
                if (cartItemId) {
                    this.incrementQuantity(cartItemId);
                }
                return;
            }

            // Quantity decrement
            const decrementBtn = e.target.closest('[data-cart-decrement]');
            if (decrementBtn) {
                e.preventDefault();
                e.stopPropagation();
                const cartItemId = parseInt(decrementBtn.dataset.cartDecrement || decrementBtn.closest('[data-cart-item-id]')?.dataset.cartItemId);
                this.log('Decrement clicked, cartItemId:', cartItemId);
                if (cartItemId) {
                    this.decrementQuantity(cartItemId);
                }
                return;
            }

            // Remove item
            const removeBtn = e.target.closest('[data-cart-remove]');
            if (removeBtn) {
                e.preventDefault();
                e.stopPropagation();
                const cartItemId = parseInt(removeBtn.dataset.cartRemove || removeBtn.closest('[data-cart-item-id]')?.dataset.cartItemId);
                this.log('Remove clicked, cartItemId:', cartItemId);
                if (cartItemId) {
                    this.removeItem(cartItemId);
                }
                return;
            }

            // Clear cart
            const clearBtn = e.target.closest('[data-cart-clear]');
            if (clearBtn) {
                e.preventDefault();
                e.stopPropagation();
                this.clearCart();
                return;
            }
        }, true); // Use capture phase to ensure we get the event first

        // Quantity input changes
        document.addEventListener('change', (e) => {
            const qtyInput = e.target.closest('[data-cart-quantity-input]');
            if (qtyInput) {
                e.preventDefault();
                const cartItemId = parseInt(qtyInput.dataset.cartQuantityInput || qtyInput.closest('[data-cart-item-id]')?.dataset.cartItemId);
                const quantity = parseInt(qtyInput.value) || 1;
                if (cartItemId) {
                    this.updateQuantity(cartItemId, quantity);
                }
            }
        });
    }

    /**
     * Bind dropdown toggle events
     */
    bindDropdownEvents() {
        const cartIconWrapper = document.getElementById('cartIconWrapper');
        const cartDropdown = document.getElementById('cartDropdown');
        const cartClose = document.getElementById('cartClose');
        const cartIcon = document.getElementById('cartIcon');

        if (cartIcon && cartDropdown) {
            // Toggle dropdown on icon click
            cartIcon.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                cartDropdown.classList.toggle('show');
            });
        }

        if (cartClose && cartDropdown) {
            cartClose.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                cartDropdown.classList.remove('show');
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (cartDropdown && !e.target.closest('#cartIconWrapper') && !e.target.closest('#cartDropdown')) {
                cartDropdown.classList.remove('show');
            }
        });

        // Prevent dropdown from closing when interacting with it
        if (cartDropdown) {
            cartDropdown.addEventListener('click', (e) => {
                // Don't stop propagation for buttons with data attributes
                // They need to be handled by bindEvents
                const isActionButton = e.target.closest('[data-cart-increment], [data-cart-decrement], [data-cart-remove]');
                if (!isActionButton) {
                    e.stopPropagation();
                }
            });
        }
    }

    /**
     * Update all UI elements
     */
    updateAllUI() {
        this.updateCartBadges();
        this.updateCartDropdown();
        this.updateMobileCart();
        this.updateCartPage();
        this.updateAllAddToCartButtons(); // Sync button states
    }

    /**
     * Update cart badges
     */
    updateCartBadges() {
        const count = this.cart?.total_items || 0;

        // Desktop badge
        document.querySelectorAll('.cart-badge').forEach(badge => {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        });

        // Mobile badge
        const mobileBadge = document.getElementById('mobileCartBadge');
        if (mobileBadge) {
            mobileBadge.textContent = count;
            mobileBadge.style.display = count > 0 ? 'flex' : 'none';
        }

        // Mobile Sidebar badge
        const mobileSidebarCartBadge = document.getElementById('mobileSidebarCartBadge');
        if (mobileSidebarCartBadge) {
            mobileSidebarCartBadge.textContent = count;
            mobileSidebarCartBadge.style.display = count > 0 ? 'flex' : 'none';
        }

        // Desktop Menu badge
        const desktopMenuCartBadge = document.getElementById('desktopMenuCartBadge');
        if (desktopMenuCartBadge) {
            desktopMenuCartBadge.textContent = count;
            desktopMenuCartBadge.style.display = count > 0 ? 'flex' : 'none';
        }

        // Update menu badges
        document.querySelectorAll('.mobile-menu-item-badge').forEach(badge => {
            const menuItem = badge.closest('.mobile-menu-item');
            if (menuItem?.querySelector('[data-lucide="handbag"]')) {
                badge.textContent = count;
            }
        });
    }

    /**
     * Update desktop cart dropdown
     */
    updateCartDropdown() {
        const dropdown = document.getElementById('cartDropdown');
        if (!dropdown) return;

        const itemsContainer = dropdown.querySelector('.cart-dropdown-items');
        const footer = dropdown.querySelector('.cart-dropdown-footer');
        const totalAmount = dropdown.querySelector('.cart-total-amount');

        if (!this.cart || this.cart.is_empty) {
            if (itemsContainer) {
                itemsContainer.innerHTML = `
                    <div class="cart-empty">
                        <div class="cart-empty-icon">🛒</div>
                        <div class="cart-empty-text">Your cart is empty</div>
                        <button type="button" class="cart-empty-btn" onclick="window.location.href='/'">Start Shopping</button>
                    </div>
                `;
            }
            if (footer) footer.style.display = 'none';
        } else {
            if (itemsContainer) {
                itemsContainer.innerHTML = this.cart.items.map(item => this.renderDesktopCartItem(item)).join('');
                this.reinitializeIcons(itemsContainer);
            }
            if (footer) footer.style.display = 'block';
            if (totalAmount) totalAmount.textContent = this.cart.formatted_total;
        }
    }

    /**
     * Render desktop cart item HTML
     */
    renderDesktopCartItem(item) {
        const unavailableClass = !item.is_available ? 'cart-item--unavailable' : '';
        const stockWarning = item.has_stock_issue && item.is_available
            ? `<div class="cart-item-warning">Only ${item.stock_available} available</div>`
            : '';

        return `
            <div class="cart-item ${unavailableClass}" data-cart-item-id="${item.id}">
                <img src="${item.image}" alt="${this.escapeHtml(item.name)}" class="cart-item-image" onclick=\"window.location.href = \'${item.url}\'\" '>
                <div class="cart-item-details">
                    <div class="cart-item-name" onclick=\"window.location.href = \'${item.url}\'\" >${this.escapeHtml(item.name)}</div>
                    <div class="cart-item-price">${item.formatted_unit_price}</div>
                    ${stockWarning}
                    <div class="cart-item-quantity">
                        <button type="button" class="quantity-btn" data-cart-decrement="${item.id}" ${item.quantity <= 1 ? 'title="Remove item"' : ''}>−</button>
                        <span class="quantity-value">${item.quantity}</span>
                        <button type="button" class="quantity-btn" data-cart-increment="${item.id}" ${item.quantity >= item.max_quantity ? 'disabled' : ''}>+</button>
                    </div>
                </div>
                <button type="button" class="cart-item-remove" data-cart-remove="${item.id}">
                    <i data-lucide="trash-2" width="18" height="18"></i>
                </button>
            </div>
        `;
    }

    /**
     * Update mobile cart sidebar
     */
    updateMobileCart() {
        const sidebar = document.getElementById('mobileCartSidebar');
        if (!sidebar) return;

        const itemsContainer = document.getElementById('mobileCartItems');
        const footer = document.getElementById('mobileCartFooter');
        const countEl = document.getElementById('mobileCartCount');
        const subtotalEl = document.getElementById('mobileCartSubtotal');
        const totalEl = document.getElementById('mobileCartTotal');

        if (countEl) {
            const count = this.cart?.total_items || 0;
            countEl.textContent = `${count} item${count !== 1 ? 's' : ''}`;
        }

        if (!this.cart || this.cart.is_empty) {
            if (itemsContainer) {
                itemsContainer.innerHTML = `
                    <div class="mobile-cart-empty">
                        <div class="mobile-cart-empty-icon">🛒</div>
                        <div class="mobile-cart-empty-text">Your cart is empty</div>
                        <button type="button" class="mobile-cart-empty-btn" onclick="closeMobileCart(); window.location.href='/';">Start Shopping</button>
                    </div>
                `;
            }
            if (footer) footer.style.display = 'none';
        } else {
            if (itemsContainer) {
                itemsContainer.innerHTML = this.cart.items.map(item => this.renderMobileCartItem(item)).join('');
                this.reinitializeIcons(itemsContainer);
            }
            if (footer) footer.style.display = 'block';
            if (subtotalEl) subtotalEl.textContent = this.cart.formatted_subtotal;
            if (totalEl) totalEl.textContent = this.cart.formatted_total;
        }
    }

    /**
     * Render mobile cart item HTML
     */
    renderMobileCartItem(item) {
        const unavailableClass = !item.is_available ? 'mobile-cart-item--unavailable' : '';
        const stockWarning = item.has_stock_issue && item.is_available
            ? `<div class="mobile-cart-item-warning">Only ${item.stock_available} available</div>`
            : '';

        return `
            <div class="mobile-cart-item ${unavailableClass}" data-cart-item-id="${item.id}">
                <div class="mobile-cart-item-img">
                    <img src="${item.image}" alt="${this.escapeHtml(item.name)}">
                </div>
                <div class="mobile-cart-item-info">
                    <div class="mobile-cart-item-name">${this.escapeHtml(item.name)}</div>
                    <div class="mobile-cart-item-price">${item.formatted_unit_price}</div>
                    ${stockWarning}
                    <div class="mobile-cart-item-controls">
                        <div class="mobile-cart-qty">
                            <button type="button" class="mobile-cart-qty-btn" data-cart-decrement="${item.id}">−</button>
                            <span class="mobile-cart-qty-value">${item.quantity}</span>
                            <button type="button" class="mobile-cart-qty-btn" data-cart-increment="${item.id}" ${item.quantity >= item.max_quantity ? 'disabled' : ''}>+</button>
                        </div>
                        <button type="button" class="mobile-cart-item-remove" data-cart-remove="${item.id}">
                            <i data-lucide="trash-2" width="18" height="18"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Update cart page (if exists)
     */
    updateCartPage() {
        const cartPage = document.getElementById('cartPageContainer');
        if (!cartPage) return;

        // Dispatch custom event for cart page to handle
        window.dispatchEvent(new CustomEvent('cart:updated', { detail: this.cart }));
    }

    /**
     * Show cart preview/dropdown briefly
     */
    showCartPreview() {
        const dropdown = document.getElementById('cartDropdown');
        if (dropdown && window.innerWidth > 768) {
            dropdown.classList.add('show');
            setTimeout(() => {
                // Only remove if not hovering
                if (!dropdown.matches(':hover')) {
                    dropdown.classList.remove('show');
                }
            }, 3000);
        }
    }

    /**
     * Animate cart badge
     */
    animateCartBadge() {
        document.querySelectorAll('.cart-badge, #mobileCartBadge').forEach(badge => {
            badge.classList.remove('bounce');
            void badge.offsetWidth; // Trigger reflow
            badge.classList.add('bounce');
        });
    }

    /**
     * Set button loading state
     */
    setButtonLoading(productId, isLoading, buttonElement = null) {
        const btn = buttonElement || document.querySelector(`[data-add-to-cart="${productId}"], [data-product-id="${productId}"]`);
        if (!btn) return;

        btn.disabled = isLoading;

        if (isLoading) {
            btn.dataset.originalHtml = btn.innerHTML;
            btn.innerHTML = '<span class="btn-spinner"></span> Adding...';
            btn.classList.add('is-loading');
            btn.classList.remove('is-in-cart');
        } else {
            // Only restore original if not in cart
            if (!this.itemsInCart.has(productId)) {
                btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML;
                btn.classList.remove('is-loading');
                delete btn.dataset.originalHtml;
            }
        }
    }

    /**
     * Set button "In Cart" state
     */
    setButtonInCartState(productId, inCart, buttonElement = null) {
        const buttons = buttonElement
            ? [buttonElement]
            : document.querySelectorAll(`[data-add-to-cart="${productId}"]`);

        buttons.forEach(btn => {
            if (!btn) return;

            btn.disabled = false;
            btn.classList.remove('is-loading');

            if (inCart) {
                // Store original HTML if not already stored
                if (!btn.dataset.originalHtml) {
                    btn.dataset.originalHtml = btn.innerHTML;
                }
                btn.innerHTML = '<i data-lucide="check" width="18" height="18"></i> In Cart';
                btn.classList.add('is-in-cart');
                this.reinitializeIcons(btn);
            } else {
                // Restore original state
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                    delete btn.dataset.originalHtml;
                }
                btn.classList.remove('is-in-cart');
                this.reinitializeIcons(btn);
            }
        });
    }

    /**
     * Set item loading state
     */
    setItemLoading(cartItemId, isLoading) {
        document.querySelectorAll(`[data-cart-item-id="${cartItemId}"]`).forEach(item => {
            item.style.opacity = isLoading ? '0.5' : '1';
            item.style.pointerEvents = isLoading ? 'none' : 'auto';
        });
    }

    /**
     * Show notification toast
     */
    showNotification(message, type = 'info') {
        // Remove existing notifications
        document.querySelectorAll('.cart-notification').forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = `cart-notification cart-notification--${type}`;
        notification.innerHTML = `
            <span class="cart-notification__message">${this.escapeHtml(message)}</span>
            <button type="button" class="cart-notification__close">&times;</button>
        `;

        document.body.appendChild(notification);

        // Animate in
        requestAnimationFrame(() => {
            notification.classList.add('cart-notification--visible');
        });

        // Auto dismiss
        const timeout = setTimeout(() => this.dismissNotification(notification), 4000);

        // Close button
        notification.querySelector('.cart-notification__close').addEventListener('click', () => {
            clearTimeout(timeout);
            this.dismissNotification(notification);
        });
    }

    dismissNotification(notification) {
        notification.classList.remove('cart-notification--visible');
        setTimeout(() => notification.remove(), 300);
    }

    /**
     * Reinitialize Lucide icons
     */
    reinitializeIcons(container = document) {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    /**
     * Escape HTML to prevent XSS
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Get current cart data
     */
    getCart() {
        return this.cart;
    }

    /**
     * Check if cart has items
     */
    hasItems() {
        return this.cart && !this.cart.is_empty;
    }

    /**
     * Get total items count
     */
    getItemCount() {
        return this.cart?.total_items || 0;
    }
}

// Initialize cart manager when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.cartManager = new CartManager({
        debug: false,
        // onCartUpdate: (cart, action, item) => {
        //     console.log('Cart updated:', action, cart);
        // },
        // onError: (error) => {
        //     console.error('Cart error:', error);
        // },
    });
});