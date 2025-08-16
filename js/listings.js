// =============================================================================
// LISTINGS JAVASCRIPT FILE - APARTMENT LISTINGS FUNCTIONALITY
// =============================================================================

class ApartmentListings {
    constructor() {
        this.listings = [];
        this.filteredListings = [];
        this.filters = {
            location: '',
            beds: '',
            baths: '',
            priceMin: '',
            priceMax: '',
            available: true
        };
        this.sortBy = 'price';
        this.sortOrder = 'asc';
        this.currentView = 'grid'; // 'grid' or 'list'
        
        this.init();
    }

    async init() {
        try {
            await this.loadListings();
            this.setupEventListeners();
            this.renderListings();
            this.updateResultsCount();
        } catch (error) {
            console.error('Error initializing listings:', error);
            this.showErrorMessage('Failed to load apartment listings. Please try again later.');
        }
    }

    async loadListings() {
        try {
            const response = await fetch('../data/listings.json');
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            this.listings = await response.json();
            this.filteredListings = [...this.listings];
        } catch (error) {
            console.error('Error loading listings:', error);
            // Fallback to sample data if JSON file fails to load
            this.listings = this.getSampleData();
            this.filteredListings = [...this.listings];
        }
    }

    getSampleData() {
        return [
            {
                id: 'apt-001',
                title: 'Modern 1BR Apartment',
                description: 'Spacious 1-bedroom with city views, hardwood floors, and modern appliances. Perfect for professionals or students.',
                price: 1800,
                beds: 1,
                baths: 1,
                sqft: 750,
                available: true,
                location: 'Downtown',
                images: ['apt-001-1.jpg', 'apt-001-2.jpg'],
                amenities: ['In-unit laundry', 'Balcony', 'Parking'],
                badge: 'New'
            },
            {
                id: 'apt-002',
                title: 'Luxury 2BR Corner Unit',
                description: 'Premium 2-bedroom corner unit with floor-to-ceiling windows, gourmet kitchen, and walk-in closet.',
                price: 2800,
                beds: 2,
                baths: 2,
                sqft: 1100,
                available: true,
                location: 'Midtown',
                images: ['apt-002-1.jpg', 'apt-002-2.jpg'],
                amenities: ['Doorman', 'Gym', 'Pool'],
                badge: 'Premium'
            },
            {
                id: 'apt-003',
                title: 'Cozy Studio Apartment',
                description: 'Efficiently designed studio with built-in storage, modern fixtures, and great natural light.',
                price: 1400,
                beds: 0,
                baths: 1,
                sqft: 500,
                available: true,
                location: 'Uptown',
                images: ['apt-003-1.jpg', 'apt-003-2.jpg'],
                amenities: ['Built-in storage', 'Modern fixtures', 'Natural light'],
                badge: 'Available'
            },
            {
                id: 'apt-004',
                title: 'Spacious 3BR Family Unit',
                description: 'Large 3-bedroom apartment perfect for families, featuring open floor plan and private balcony.',
                price: 3500,
                beds: 3,
                baths: 2,
                sqft: 1400,
                available: false,
                location: 'Suburbs',
                images: ['apt-004-1.jpg', 'apt-004-2.jpg'],
                amenities: ['Private balcony', 'Storage unit', 'Pet friendly'],
                badge: 'Coming Soon'
            },
            {
                id: 'apt-005',
                title: 'Penthouse 2BR Suite',
                description: 'Exclusive penthouse with panoramic city views, high-end finishes, and private terrace.',
                price: 4500,
                beds: 2,
                baths: 2.5,
                sqft: 1200,
                available: true,
                location: 'Downtown',
                images: ['apt-005-1.jpg', 'apt-005-2.jpg'],
                amenities: ['Private terrace', 'High-end finishes', 'Concierge'],
                badge: 'Luxury'
            },
            {
                id: 'apt-006',
                title: 'Efficient 1BR Loft',
                description: 'Modern loft-style 1-bedroom with high ceilings, exposed brick, and industrial design elements.',
                price: 2200,
                beds: 1,
                baths: 1,
                sqft: 800,
                available: true,
                location: 'Arts District',
                images: ['apt-006-1.jpg', 'apt-006-2.jpg'],
                amenities: ['High ceilings', 'Exposed brick', 'Industrial design'],
                badge: 'Unique'
            }
        ];
    }

    setupEventListeners() {
        // Filter form
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            filterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.applyFilters();
            });

            // Real-time filter updates
            const filterInputs = filterForm.querySelectorAll('input, select');
            filterInputs.forEach(input => {
                input.addEventListener('change', () => this.applyFilters());
                input.addEventListener('input', this.debounce(() => this.applyFilters(), 300));
            });
        }

        // Sort options
        const sortSelect = document.getElementById('sort-select');
        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => {
                this.sortBy = e.target.value;
                this.applySorting();
                this.renderListings();
            });
        }

        // View toggle
        const gridToggle = document.getElementById('grid-toggle');
        const listToggle = document.getElementById('list-toggle');
        
        if (gridToggle) {
            gridToggle.addEventListener('click', () => this.setView('grid'));
        }
        if (listToggle) {
            listToggle.addEventListener('click', () => this.setView('list'));
        }

        // Clear filters
        const clearFiltersBtn = document.getElementById('clear-filters');
        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', () => this.clearFilters());
        }
    }

    applyFilters() {
        this.filteredListings = this.listings.filter(listing => {
            // Location filter
            if (this.filters.location && !listing.location.toLowerCase().includes(this.filters.location.toLowerCase())) {
                return false;
            }

            // Beds filter
            if (this.filters.beds && listing.beds < parseInt(this.filters.beds)) {
                return false;
            }

            // Baths filter
            if (this.filters.baths && listing.baths < parseFloat(this.filters.baths)) {
                return false;
            }

            // Price range filter
            if (this.filters.priceMin && listing.price < parseInt(this.filters.priceMin)) {
                return false;
            }
            if (this.filters.priceMax && listing.price > parseInt(this.filters.priceMax)) {
                return false;
            }

            // Availability filter
            if (this.filters.available && !listing.available) {
                return false;
            }

            return true;
        });

        this.applySorting();
        this.renderListings();
        this.updateResultsCount();
        this.updateURL();
    }

    applySorting() {
        this.filteredListings.sort((a, b) => {
            let aValue, bValue;

            switch (this.sortBy) {
                case 'price':
                    aValue = a.price;
                    bValue = b.price;
                    break;
                case 'newest':
                    aValue = a.id;
                    bValue = b.id;
                    break;
                case 'size':
                    aValue = a.sqft;
                    bValue = b.sqft;
                    break;
                case 'beds':
                    aValue = a.beds;
                    bValue = b.beds;
                    break;
                default:
                    aValue = a.price;
                    bValue = b.price;
            }

            if (this.sortOrder === 'asc') {
                return aValue - bValue;
            } else {
                return bValue - aValue;
            }
        });
    }

    renderListings() {
        const container = document.getElementById('apartments-container');
        if (!container) return;

        if (this.filteredListings.length === 0) {
            container.innerHTML = this.renderNoResults();
            return;
        }

        const listingsHTML = this.filteredListings.map(listing => 
            this.renderListingCard(listing)
        ).join('');

        container.innerHTML = listingsHTML;
        this.initializeListingCards();
    }

    renderListingCard(listing) {
        const badgeClass = this.getBadgeClass(listing.badge);
        const availabilityClass = listing.available ? 'available' : 'unavailable';
        
        return `
            <article class="apartment-card ${this.currentView === 'list' ? 'apartment-card-list' : ''}" data-id="${listing.id}">
                <div class="apartment-image">
                                    <img src="../images/apartments/${listing.images[0]}" 
                     alt="${listing.title}" 
                     loading="lazy"
                     onerror="this.src='../images/placeholders/apartment-placeholder.svg'">
                    ${listing.badge ? `<span class="apartment-badge ${badgeClass}">${listing.badge}</span>` : ''}
                    <div class="apartment-status ${availabilityClass}">
                        ${listing.available ? 'Available Now' : 'Coming Soon'}
                    </div>
                </div>
                <div class="apartment-content">
                    <h3 class="apartment-title">${listing.title}</h3>
                    <div class="apartment-price">$${listing.price.toLocaleString()}/month</div>
                    <div class="apartment-features">
                        <span><i class="icon-bed"></i> ${listing.beds} bed${listing.beds !== 1 ? 's' : ''}</span>
                        <span><i class="icon-bath"></i> ${listing.baths} bath${listing.baths !== 1 ? 's' : ''}</span>
                        <span><i class="icon-size"></i> ${listing.sqft} sq ft</span>
                    </div>
                    <p class="apartment-description">${listing.description}</p>
                    <div class="apartment-amenities">
                        ${listing.amenities.slice(0, 3).map(amenity => 
                            `<span class="amenity-tag">${amenity}</span>`
                        ).join('')}
                    </div>
                    <div class="apartment-actions">
                        <a href="apartment-detail.php?id=${listing.id}" class="btn btn-primary">View Details</a>
                        <button class="btn btn-outline schedule-tour-btn" data-id="${listing.id}">Schedule Tour</button>
                    </div>
                </div>
            </article>
        `;
    }

    renderNoResults() {
        return `
            <div class="no-results">
                <div class="no-results-icon">🏠</div>
                <h3>No apartments found</h3>
                <p>Try adjusting your filters or search criteria to find available units.</p>
                <button class="btn btn-primary" onclick="this.clearFilters()">Clear All Filters</button>
            </div>
        `;
    }

    getBadgeClass(badge) {
        const badgeClasses = {
            'New': 'badge-new',
            'Premium': 'badge-premium',
            'Luxury': 'badge-luxury',
            'Available': 'badge-available',
            'Coming Soon': 'badge-coming-soon',
            'Unique': 'badge-unique'
        };
        return badgeClasses[badge] || 'badge-default';
    }

    initializeListingCards() {
        // Schedule tour buttons
        const scheduleButtons = document.querySelectorAll('.schedule-tour-btn');
        scheduleButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const listingId = e.target.dataset.id;
                this.openScheduleTourModal(listingId);
            });
        });

        // Add hover effects and animations
        const cards = document.querySelectorAll('.apartment-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('hover');
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('hover');
            });
        });
    }

    openScheduleTourModal(listingId) {
        const listing = this.listings.find(l => l.id === listingId);
        if (!listing) return;

        // Create and show modal
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal">
                <div class="modal-header">
                    <h3>Schedule a Tour</h3>
                    <button class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <p>Schedule a tour for <strong>${listing.title}</strong></p>
                    <form id="tour-form">
                        <div class="form-group">
                            <label for="tour-name">Name</label>
                            <input type="text" id="tour-name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="tour-email">Email</label>
                            <input type="email" id="tour-email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="tour-phone">Phone</label>
                            <input type="tel" id="tour-phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="tour-date">Preferred Date</label>
                            <input type="date" id="tour-date" name="date" required>
                        </div>
                        <div class="form-group">
                            <label for="tour-time">Preferred Time</label>
                            <select id="tour-time" name="time" required>
                                <option value="">Select time</option>
                                <option value="9:00 AM">9:00 AM</option>
                                <option value="10:00 AM">10:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="1:00 PM">1:00 PM</option>
                                <option value="2:00 PM">2:00 PM</option>
                                <option value="3:00 PM">3:00 PM</option>
                                <option value="4:00 PM">4:00 PM</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Schedule Tour</button>
                            <button type="button" class="btn btn-outline modal-cancel">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        document.body.style.overflow = 'hidden';

        // Event listeners
        const closeBtn = modal.querySelector('.modal-close');
        const cancelBtn = modal.querySelector('.modal-cancel');
        const form = modal.querySelector('#tour-form');

        closeBtn.addEventListener('click', () => this.closeModal(modal));
        cancelBtn.addEventListener('click', () => this.closeModal(modal));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) this.closeModal(modal);
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleTourSubmission(form, listing);
        });
    }

    closeModal(modal) {
        modal.remove();
        document.body.style.overflow = '';
    }

    async handleTourSubmission(form, listing) {
        const formData = new FormData(form);
        const tourData = {
            listingId: listing.id,
            listingTitle: listing.title,
            name: formData.get('name'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            date: formData.get('date'),
            time: formData.get('time'),
            timestamp: new Date().toISOString()
        };

        try {
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Scheduling...';
            submitBtn.disabled = true;

            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1000));

            // Show success message
            this.showSuccessMessage('Tour scheduled successfully! We\'ll contact you to confirm.');
            
            // Close modal
            const modal = form.closest('.modal-overlay');
            if (modal) this.closeModal(modal);

        } catch (error) {
            console.error('Error scheduling tour:', error);
            this.showErrorMessage('Failed to schedule tour. Please try again.');
        }
    }

    setView(view) {
        this.currentView = view;
        
        // Update toggle buttons
        const gridToggle = document.getElementById('grid-toggle');
        const listToggle = document.getElementById('list-toggle');
        
        if (gridToggle && listToggle) {
            gridToggle.classList.toggle('active', view === 'grid');
            listToggle.classList.toggle('active', view === 'list');
        }

        // Update container class
        const container = document.getElementById('apartments-container');
        if (container) {
            container.className = `apartments-grid ${view === 'list' ? 'apartments-list' : ''}`;
        }

        // Re-render with new view
        this.renderListings();
        
        // Save preference
        localStorage.setItem('apartmentView', view);
    }

    clearFilters() {
        this.filters = {
            location: '',
            beds: '',
            baths: '',
            priceMin: '',
            priceMax: '',
            available: true
        };

        // Reset form inputs
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            filterForm.reset();
        }

        // Reset sort
        this.sortBy = 'price';
        this.sortOrder = 'asc';
        
        const sortSelect = document.getElementById('sort-select');
        if (sortSelect) {
            sortSelect.value = 'price';
        }

        // Apply cleared filters
        this.applyFilters();
    }

    updateResultsCount() {
        const countElement = document.getElementById('results-count');
        if (countElement) {
            const total = this.listings.length;
            const filtered = this.filteredListings.length;
            
            if (filtered === total) {
                countElement.textContent = `Showing ${total} apartments`;
            } else {
                countElement.textContent = `Showing ${filtered} of ${total} apartments`;
            }
        }
    }

    updateURL() {
        const params = new URLSearchParams();
        
        Object.entries(this.filters).forEach(([key, value]) => {
            if (value) params.append(key, value);
        });
        
        if (this.sortBy !== 'price') params.append('sort', this.sortBy);
        if (this.currentView !== 'grid') params.append('view', this.currentView);
        
        const newURL = `${window.location.pathname}${params.toString() ? '?' + params.toString() : ''}`;
        window.history.replaceState({}, '', newURL);
    }

    showSuccessMessage(message) {
        this.showMessage(message, 'success');
    }

    showErrorMessage(message) {
        this.showMessage(message, 'error');
    }

    showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${type}`;
        messageDiv.textContent = message;
        
        document.body.appendChild(messageDiv);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

// Initialize listings when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on a listings page
    if (document.getElementById('apartments-container') || 
        document.getElementById('filter-form')) {
        window.apartmentListings = new ApartmentListings();
    }
});

// Export for global use
window.ApartmentListings = ApartmentListings;
