/**
 * Search Manager
 */
class SearchManager {
    constructor() {
        this.searchTimeout = null;
        this.searchDelay = 300;
        this.minQueryLength = 2;
        this.maxRecentSearches = 5;
        this.recentSearchesKey = 'recent_searches';

        this.init();
    }

    init() {
        this.bindDesktopSearch();
        this.bindMobileSearch();
        this.loadRecentSearches();
    }

    // ==========================================
    // DESKTOP SEARCH
    // ==========================================

    bindDesktopSearch() {
        const input = document.getElementById('searchInput');
        const dropdown = document.getElementById('searchDropdown');

        if (!input || !dropdown) return;

        input.addEventListener('focus', () => {
            dropdown.classList.add('active');
            if (input.value.length < this.minQueryLength) {
                this.showDesktopRecent();
            }
        });

        input.addEventListener('input', (e) => {
            clearTimeout(this.searchTimeout);
            const query = e.target.value.trim();

            if (query.length < this.minQueryLength) {
                this.showDesktopRecent();
                return;
            }

            this.searchTimeout = setTimeout(() => {
                this.performSearch(query, 'desktop');
            }, this.searchDelay);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                const query = input.value.trim();
                if (query.length > 0) {
                    this.saveRecentSearch(query);
                    window.location.href = `/search?q=${encodeURIComponent(query)}`;
                }
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-container')) {
                dropdown.classList.remove('active');
            }
        });

        document.getElementById('clearRecentSearches')?.addEventListener('click', (e) => {
            e.preventDefault();
            this.clearRecentSearches();
        });
    }

    showDesktopRecent() {
        document.getElementById('recentSearchesSection').style.display = 'block';
        document.getElementById('searchResultsSection').style.display = 'none';
        document.getElementById('searchVendorsSection').style.display = 'none';
        this.renderDesktopRecentSearches();
    }

    renderDesktopRecentSearches() {
        const list = document.getElementById('recentSearchesList');
        const section = document.getElementById('recentSearchesSection');
        const searches = this.getRecentSearches();

        if (searches.length === 0) {
            section.style.display = 'none';
            return;
        }

        section.style.display = 'block';
        list.innerHTML = searches.map(search => `
            <div class="search-dropdown-item" data-search="${this.escapeHtml(search)}">
                <i data-lucide="history" class="search-dropdown-item-icon"></i>
                <span class="search-dropdown-item-text">${this.escapeHtml(search)}</span>
                <i data-lucide="x" class="search-dropdown-item-remove" data-remove="${this.escapeHtml(search)}"></i>
            </div>
        `).join('');

        this.bindDesktopRecentClicks();
        if (window.lucide) lucide.createIcons();
    }

    bindDesktopRecentClicks() {
        document.querySelectorAll('#recentSearchesList .search-dropdown-item').forEach(item => {
            item.addEventListener('click', (e) => {
                if (e.target.classList.contains('search-dropdown-item-remove')) {
                    e.stopPropagation();
                    this.removeRecentSearch(e.target.dataset.remove);
                    return;
                }
                const query = item.dataset.search;
                document.getElementById('searchInput').value = query;
                this.saveRecentSearch(query);
                window.location.href = `/search?q=${encodeURIComponent(query)}`;
            });
        });
    }

    renderDesktopResults(data) {
        const recentSection = document.getElementById('recentSearchesSection');
        const resultsSection = document.getElementById('searchResultsSection');
        const vendorsSection = document.getElementById('searchVendorsSection');
        const resultsList = document.getElementById('searchResultsList');
        const vendorsList = document.getElementById('searchVendorsList');

        recentSection.style.display = 'none';

        if (!data.has_results) {
            resultsSection.style.display = 'block';
            vendorsSection.style.display = 'none';
            resultsList.innerHTML = `
                <div class="search-dropdown-item">
                    <i data-lucide="search" class="search-dropdown-item-icon"></i>
                    <span class="search-dropdown-item-text">No results found</span>
                </div>
            `;
            if (window.lucide) lucide.createIcons();
            return;
        }

        // Products & Categories
        let resultsHtml = '';

        data.products.forEach(p => {
            resultsHtml += `
                <a href="${p.url}" class="search-dropdown-item">
                    <i data-lucide="search" class="search-dropdown-item-icon"></i>
                    <span class="search-dropdown-item-text">${this.escapeHtml(p.name)}</span>
                </a>
            `;
        });

        data.categories.forEach(c => {
            resultsHtml += `
                <a href="${c.url}" class="search-dropdown-item">
                    <i data-lucide="search" class="search-dropdown-item-icon"></i>
                    <span class="search-dropdown-item-text">${this.escapeHtml(c.name)}</span>
                </a>
            `;
        });

        if (resultsHtml) {
            resultsSection.style.display = 'block';
            resultsList.innerHTML = resultsHtml;
        } else {
            resultsSection.style.display = 'none';
        }

        // Vendors
        if (data.vendors.length > 0) {
            vendorsSection.style.display = 'block';
            vendorsList.innerHTML = data.vendors.map(v => `
                <a href="${v.url}" class="search-dropdown-seller">
                    <div class="search-dropdown-seller-img" style="background-image: url('${v.logo}')"></div>
                    <div class="search-dropdown-seller-info">
                        <span class="search-dropdown-seller-name">${this.escapeHtml(v.name)}</span>
                        <span class="search-dropdown-seller-label">Seller</span>
                    </div>
                </a>
            `).join('');
        } else {
            vendorsSection.style.display = 'none';
        }

        if (window.lucide) lucide.createIcons();
    }

    // ==========================================
    // MOBILE SEARCH
    // ==========================================

    bindMobileSearch() {
        const input = document.getElementById('mobileSearchInput');
        const dropdown = document.getElementById('mobileSearchDropdown');

        if (!input || !dropdown) return;

        input.addEventListener('focus', () => {
            dropdown.classList.add('active');
            if (input.value.length < this.minQueryLength) {
                this.showMobileRecent();
            }
        });

        input.addEventListener('input', (e) => {
            clearTimeout(this.searchTimeout);
            const query = e.target.value.trim();

            if (query.length < this.minQueryLength) {
                this.showMobileRecent();
                return;
            }

            this.searchTimeout = setTimeout(() => {
                this.performSearch(query, 'mobile');
            }, this.searchDelay);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                const query = input.value.trim();
                if (query.length > 0) {
                    this.saveRecentSearch(query);
                    window.location.href = `/search?q=${encodeURIComponent(query)}`;
                }
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.mobile-sticky-search')) {
                dropdown.classList.remove('active');
            }
        });

        document.getElementById('mobileClearRecent')?.addEventListener('click', (e) => {
            e.preventDefault();
            this.clearRecentSearches();
        });
    }

    showMobileRecent() {
        const recentSection = document.getElementById('mobileRecentSection');
        const resultsSection = document.getElementById('mobileResultsSection');
        const popularSection = document.getElementById('mobilePopularSection');

        resultsSection.style.display = 'none';
        popularSection.style.display = 'block';

        this.renderMobileRecentSearches();
    }

    renderMobileRecentSearches() {
        const list = document.getElementById('mobileRecentSearches');
        const section = document.getElementById('mobileRecentSection');
        const searches = this.getRecentSearches();

        if (searches.length === 0) {
            section.style.display = 'none';
            return;
        }

        section.style.display = 'block';
        list.innerHTML = searches.map(search => `
            <div class="mobile-search-item" data-search="${this.escapeHtml(search)}">
                <i data-lucide="history"></i>
                <span>${this.escapeHtml(search)}</span>
                <i data-lucide="x" width="14" height="14" class="remove-item" data-remove="${this.escapeHtml(search)}"></i>
            </div>
        `).join('');

        this.bindMobileRecentClicks();
        if (window.lucide) lucide.createIcons();
    }

    bindMobileRecentClicks() {
        document.querySelectorAll('#mobileRecentSearches .mobile-search-item').forEach(item => {
            item.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-item')) {
                    e.stopPropagation();
                    this.removeRecentSearch(e.target.dataset.remove);
                    return;
                }
                const query = item.dataset.search;
                document.getElementById('mobileSearchInput').value = query;
                this.saveRecentSearch(query);
                window.location.href = `/search?q=${encodeURIComponent(query)}`;
            });
        });
    }

    renderMobileResults(data) {
        const recentSection = document.getElementById('mobileRecentSection');
        const resultsSection = document.getElementById('mobileResultsSection');
        const popularSection = document.getElementById('mobilePopularSection');
        const resultsList = document.getElementById('mobileResultsList');

        recentSection.style.display = 'none';
        popularSection.style.display = 'none';
        resultsSection.style.display = 'block';

        if (!data.has_results) {
            resultsList.innerHTML = `
                <div class="mobile-search-item">
                    <i data-lucide="search"></i>
                    <span>No results found</span>
                </div>
            `;
            if (window.lucide) lucide.createIcons();
            return;
        }

        let html = '';

        // Products
        data.products.forEach(p => {
            html += `
                <a href="${p.url}" class="mobile-search-item">
                    <i data-lucide="search"></i>
                    <span>${this.escapeHtml(p.name)}</span>
                </a>
            `;
        });

        // Categories
        data.categories.forEach(c => {
            html += `
                <a href="${c.url}" class="mobile-search-item">
                    <i data-lucide="search"></i>
                    <span>${this.escapeHtml(c.name)}</span>
                </a>
            `;
        });

        // Vendors
        data.vendors.forEach(v => {
            html += `
                <a href="${v.url}" class="mobile-search-item">
                    <i data-lucide="store"></i>
                    <span>${this.escapeHtml(v.name)} (Seller)</span>
                </a>
            `;
        });

        // View all
        html += `
            <a href="${data.search_url}" class="mobile-search-item">
                <span>View all results</span>
            </a>
        `;

        resultsList.innerHTML = html;
        if (window.lucide) lucide.createIcons();
    }

    // ==========================================
    // API
    // ==========================================

    async performSearch(query, target) {
        try {
            const response = await fetch(`/api/search?q=${encodeURIComponent(query)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await response.json();

            if (target === 'desktop') {
                this.renderDesktopResults(data);
            } else {
                this.renderMobileResults(data);
            }
        } catch (error) {
            console.error('Search error:', error);
        }
    }

    // ==========================================
    // RECENT SEARCHES
    // ==========================================

    getRecentSearches() {
        try {
            return JSON.parse(localStorage.getItem(this.recentSearchesKey)) || [];
        } catch {
            return [];
        }
    }

    saveRecentSearch(query) {
        const searches = this.getRecentSearches();
        const filtered = searches.filter(s => s.toLowerCase() !== query.toLowerCase());
        filtered.unshift(query);
        localStorage.setItem(this.recentSearchesKey, JSON.stringify(filtered.slice(0, this.maxRecentSearches)));
    }

    removeRecentSearch(query) {
        const searches = this.getRecentSearches().filter(s => s !== query);
        localStorage.setItem(this.recentSearchesKey, JSON.stringify(searches));
        this.renderDesktopRecentSearches();
        this.renderMobileRecentSearches();
    }

    clearRecentSearches() {
        localStorage.removeItem(this.recentSearchesKey);
        this.renderDesktopRecentSearches();
        this.renderMobileRecentSearches();
    }

    loadRecentSearches() {
        this.renderDesktopRecentSearches();
        this.renderMobileRecentSearches();
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.searchManager = new SearchManager();
});