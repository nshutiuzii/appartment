// =============================================================================
// APARTMENT DASHBOARD FUNCTIONALITY
// =============================================================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize dashboard
    initDashboard();
    
    // Add event listeners
    addEventListeners();
    
    // Start real-time updates
    startRealTimeUpdates();
});

// Initialize dashboard components
function initDashboard() {
    console.log('Initializing Apartment Dashboard...');
    
    // Animate stats on load
    animateStats();
    
    // Initialize charts
    initCharts();
    
    // Load sample data
    loadSampleData();
}

// Add event listeners for interactive elements
function addEventListeners() {
    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    
    // Quick action cards
    const actionCards = document.querySelectorAll('.action-card');
    actionCards.forEach(card => {
        card.addEventListener('click', handleQuickAction);
    });
    
    // Navigation items
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', handleNavigation);
    });
    
    // Navigation section headers
    const navSectionHeaders = document.querySelectorAll('.nav-section-header');
    navSectionHeaders.forEach(header => {
        header.addEventListener('click', toggleNavSection);
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('input', handleSearch);
    }
    
    // Add Room button
    const addRoomBtn = document.querySelector('.btn-primary');
    if (addRoomBtn) {
        addRoomBtn.addEventListener('click', handleAddRoom);
    }
}

// Toggle sidebar on mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('open');
}

// Handle quick action card clicks
function handleQuickAction(event) {
    const actionCard = event.currentTarget;
    const actionType = actionCard.classList[1]; // check-in, check-out, room-changes, maintenance
    
    // Show action feedback
    showActionFeedback(actionType);
    
    // Handle specific actions
    switch(actionType) {
        case 'check-in':
            showCheckInModal();
            break;
        case 'check-out':
            showCheckOutModal();
            break;
        case 'room-changes':
            showRoomChangesModal();
            break;
        case 'maintenance':
            showMaintenanceModal();
            break;
    }
}

// Handle navigation item clicks
function handleNavigation(event) {
    const navItem = event.currentTarget;
    
    // Remove active class from all nav items
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Add active class to clicked item
    navItem.classList.add('active');
    
    // Handle navigation logic
    const navTitle = navItem.querySelector('.nav-title').textContent;
    console.log(`Navigating to: ${navTitle}`);
    
    // Here you would typically navigate to different dashboard views
    // For now, just log the navigation
}

// Toggle navigation section expansion
function toggleNavSection(event) {
    const sectionHeader = event.currentTarget;
    const navSection = sectionHeader.closest('.nav-section');
    const navItems = navSection.querySelector('.nav-items');
    const dropdownArrow = sectionHeader.querySelector('.dropdown-arrow');
    
    // Toggle visibility
    if (navItems.style.display === 'none') {
        navItems.style.display = 'block';
        dropdownArrow.style.transform = 'rotate(0deg)';
    } else {
        navItems.style.display = 'none';
        dropdownArrow.style.transform = 'rotate(180deg)';
    }
}

// Handle search functionality
function handleSearch(event) {
    const searchTerm = event.target.value.toLowerCase();
    console.log(`Searching for: ${searchTerm}`);
    
    // Here you would implement actual search functionality
    // For now, just log the search term
}

// Handle add item button
function handleAddRoom() {
    showAddRoomModal();
}

// Animate statistics on page load
function animateStats() {
    const statValues = document.querySelectorAll('.stat-value');
    
    statValues.forEach((stat, index) => {
        const finalValue = stat.textContent;
        const isCurrency = finalValue.includes('$');
        const numericValue = parseFloat(finalValue.replace(/[$,]/g, ''));
        
        // Animate from 0 to final value
        animateNumber(stat, 0, numericValue, isCurrency, 1000 + (index * 200));
    });
}

// Animate number counting
function animateNumber(element, start, end, isCurrency, duration) {
    const startTime = performance.now();
    
    function updateNumber(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Easing function for smooth animation
        const easeOutQuart = 1 - Math.pow(1 - progress, 4);
        const current = start + (end - start) * easeOutQuart;
        
        if (isCurrency) {
            element.textContent = '$' + Math.round(current).toLocaleString();
        } else {
            element.textContent = Math.round(current).toLocaleString();
        }
        
        if (progress < 1) {
            requestAnimationFrame(updateNumber);
        }
    }
    
    requestAnimationFrame(updateNumber);
}

// Initialize dashboard charts
function initCharts() {
    // Animate live tracking indicator
    const liveIndicator = document.querySelector('.indicator-dot.live');
    if (liveIndicator) {
        // The pulse animation is handled by CSS
        console.log('Live tracking indicator initialized');
    }
}

// Load sample data for demonstration
function loadSampleData() {
    console.log('Loading sample stock management data...');
    
    // Simulate loading delays
    setTimeout(() => {
        updateStockCounts();
    }, 1000);
}

// Show action feedback
function showActionFeedback(actionType) {
    const actionNames = {
        'stock-in': 'Stock In',
        'stock-out': 'Stock Out',
        'transfers': 'Transfers',
        'alerts': 'Alerts'
    };
    
    const actionName = actionNames[actionType] || actionType;
    
    // Create feedback element
    const feedback = document.createElement('div');
    feedback.className = 'action-feedback';
    feedback.textContent = `${actionName} action initiated...`;
    feedback.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #22c55e;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
        z-index: 1000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
    `;
    
    document.body.appendChild(feedback);
    
    // Animate in
    setTimeout(() => {
        feedback.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after delay
    setTimeout(() => {
        feedback.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (feedback.parentNode) {
                document.body.removeChild(feedback);
            }
        }, 300);
    }, 3000);
}

// Update stock counts
function updateStockCounts() {
    // This would typically update from an API
    console.log('Updating stock counts...');
}

// Start real-time updates
function startRealTimeUpdates() {
    // Simulate real-time data updates
    setInterval(() => {
        updateRandomStats();
    }, 30000); // Update every 30 seconds
    
    // Simulate new guest activities
    setInterval(() => {
        simulateNewGuestActivity();
    }, 45000); // New activity every 45 seconds
}

// Update random statistics
function updateRandomStats() {
    const statCards = document.querySelectorAll('.stat-card');
    const randomCard = statCards[Math.floor(Math.random() * statCards.length)];
    
    if (randomCard) {
        const trendElement = randomCard.querySelector('.stat-trend');
        if (trendElement) {
            // Simulate small changes
            const currentTrend = trendElement.textContent;
            const isPositive = currentTrend.includes('+');
            const change = Math.floor(Math.random() * 5) + 1;
            
            if (isPositive) {
                trendElement.textContent = `+${change} from last month`;
            } else {
                trendElement.textContent = `+${change} from last month`;
            }
            
            // Add subtle animation
            trendElement.style.transform = 'scale(1.1)';
            setTimeout(() => {
                trendElement.style.transform = 'scale(1)';
            }, 200);
        }
    }
}

// Simulate new guest activity
function simulateNewGuestActivity() {
    const activitiesContent = document.querySelector('.recent-activities .section-content');
    if (!activitiesContent) return;
    
    const newActivity = document.createElement('div');
    newActivity.className = 'guest-activity';
    newActivity.innerHTML = `
        <div class="activity-info">
            <span class="activity-type">Check In</span>
            <span class="activity-item">New guest checked in</span>
            <span class="activity-time">Just now</span>
        </div>
    `;
    
    // Add animation
    newActivity.style.opacity = '0';
    newActivity.style.transform = 'translateX(-20px)';
    
    activitiesContent.appendChild(newActivity);
    
    // Animate in
    setTimeout(() => {
        newActivity.style.transition = 'all 0.3s ease';
        newActivity.style.opacity = '1';
        newActivity.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 5 minutes
    setTimeout(() => {
        newActivity.style.opacity = '0';
        newActivity.style.transform = 'translateX(-20px)';
        setTimeout(() => {
            if (newActivity.parentNode) {
                activitiesContent.removeChild(newActivity);
            }
        }, 300);
    }, 300000);
}

// Modal functions (placeholder implementations)
function showCheckInModal() {
    console.log('Opening Check In Modal...');
    // Implementation would show a modal for guest check-ins
}

function showCheckOutModal() {
    console.log('Opening Check Out Modal...');
    // Implementation would show a modal for guest check-outs
}

function showRoomChangesModal() {
    console.log('Opening Room Changes Modal...');
    // Implementation would show a modal for room transfers
}

function showMaintenanceModal() {
    console.log('Opening Maintenance Modal...');
    // Implementation would show a modal for maintenance requests
}

function showAddRoomModal() {
    console.log('Opening Add Room Modal...');
    // Implementation would show a modal for adding new rooms
}

// Export functions for potential external use
window.ApartmentDashboardManager = {
    initDashboard,
    addEventListeners,
    startRealTimeUpdates,
    showActionFeedback,
    toggleSidebar,
    handleQuickAction,
    handleNavigation
};
