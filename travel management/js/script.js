// Travel Management System - JavaScript Functionality

// DOM Elements
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');
const navLinks = document.querySelectorAll('.nav-link');
const hotelSearchForm = document.getElementById('hotel-search-form');
const flightSearchForm = document.getElementById('flight-search-form');
const contactForm = document.getElementById('contact-form');
const hotelsResults = document.getElementById('hotels-results');
const flightsResults = document.getElementById('flights-results');
const pricingPlans = document.getElementById('pricing-plans');

// API Base URL
const API_BASE = 'api/';

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeNavigation();
    initializeForms();
    loadPricingPlans();
    loadOffers();
    initializeScrollEffects();
});

// Navigation functionality
function initializeNavigation() {
    // Mobile menu toggle
    hamburger.addEventListener('click', function() {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Close mobile menu when clicking on a link
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });

    // Smooth scrolling for navigation links
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Active navigation link highlighting
    window.addEventListener('scroll', function() {
        let current = '';
        const sections = document.querySelectorAll('section');
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (scrollY >= (sectionTop - 200)) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });
    });
}

// Form initialization
function initializeForms() {
    // Hotel search form
    if (hotelSearchForm) {
        hotelSearchForm.addEventListener('submit', handleHotelSearch);
    }

    // Flight search form
    if (flightSearchForm) {
        flightSearchForm.addEventListener('submit', handleFlightSearch);
    }

    // Contact form
    if (contactForm) {
        contactForm.addEventListener('submit', handleContactSubmit);
    }

    // Set minimum dates for booking forms
    setMinimumDates();
}

// Set minimum dates for date inputs
function setMinimumDates() {
    const today = new Date().toISOString().split('T')[0];
    const checkInInput = document.getElementById('check-in');
    const checkOutInput = document.getElementById('check-out');
    const departureDateInput = document.getElementById('departure-date');

    if (checkInInput) {
        checkInInput.min = today;
        checkInInput.addEventListener('change', function() {
            if (checkOutInput) {
                checkOutInput.min = this.value;
            }
        });
    }

    if (checkOutInput) {
        checkOutInput.min = today;
    }

    if (departureDateInput) {
        departureDateInput.min = today;
    }
}

// Hotel search functionality
async function handleHotelSearch(e) {
    e.preventDefault();
    
    const formData = new FormData(hotelSearchForm);
    const searchParams = {
        location: formData.get('location'),
        check_in: formData.get('check_in'),
        check_out: formData.get('check_out'),
        guests: formData.get('guests')
    };

    showLoading(hotelsResults);
    
    try {
        const response = await fetch(`${API_BASE}hotels.php?search=1&${new URLSearchParams(searchParams)}`);
        const data = await response.json();
        
        if (data.success) {
            displayHotels(data.data);
        } else {
            showError(hotelsResults, data.message);
        }
    } catch (error) {
        showError(hotelsResults, 'Error searching hotels. Please try again.');
        console.error('Hotel search error:', error);
    }
}

// Display hotel results
function displayHotels(hotels) {
    if (hotels.length === 0) {
        hotelsResults.innerHTML = '<div class="no-results">No hotels found matching your criteria.</div>';
        return;
    }

    const hotelsHTML = hotels.map(hotel => `
        <div class="hotel-card">
            <div class="hotel-image">
                <i class="fas fa-hotel"></i>
            </div>
            <div class="hotel-content">
                <h3 class="hotel-name">${hotel.name}</h3>
                <p class="hotel-location">${hotel.location}, ${hotel.country}</p>
                <div class="hotel-rating">
                    <div class="stars">
                        ${'★'.repeat(Math.floor(hotel.rating))}${'☆'.repeat(5 - Math.floor(hotel.rating))}
                    </div>
                    <span>${hotel.rating}/5</span>
                </div>
                <p class="hotel-price">$${hotel.price_per_night}/night</p>
                <p class="hotel-description">${hotel.description || 'Comfortable accommodation with modern amenities.'}</p>
                <button class="book-btn" onclick="bookHotel(${hotel.id})">Book Now</button>
            </div>
        </div>
    `).join('');

    hotelsResults.innerHTML = hotelsHTML;
}

// Flight search functionality
async function handleFlightSearch(e) {
    e.preventDefault();
    
    const formData = new FormData(flightSearchForm);
    const searchParams = {
        departure: formData.get('departure'),
        arrival: formData.get('arrival'),
        departure_date: formData.get('departure_date'),
        passengers: formData.get('passengers')
    };

    showLoading(flightsResults);
    
    try {
        const response = await fetch(`${API_BASE}flights.php?search=1&${new URLSearchParams(searchParams)}`);
        const data = await response.json();
        
        if (data.success) {
            displayFlights(data.data);
        } else {
            showError(flightsResults, data.message);
        }
    } catch (error) {
        showError(flightsResults, 'Error searching flights. Please try again.');
        console.error('Flight search error:', error);
    }
}

// Display flight results
function displayFlights(flights) {
    if (flights.length === 0) {
        flightsResults.innerHTML = '<div class="no-results">No flights found matching your criteria.</div>';
        return;
    }

    const flightsHTML = flights.map(flight => `
        <div class="flight-card">
            <div class="flight-content">
                <h3 class="flight-airline">${flight.airline}</h3>
                <p class="flight-route">${flight.departure_airport} → ${flight.arrival_airport}</p>
                <p class="flight-number">Flight: ${flight.flight_number}</p>
                <p class="flight-time">
                    ${formatDateTime(flight.departure_time)} - ${formatDateTime(flight.arrival_time)}
                </p>
                <p class="flight-aircraft">Aircraft: ${flight.aircraft_type}</p>
                <p class="flight-seats">Available seats: ${flight.available_seats}</p>
                <p class="flight-price">$${flight.price}</p>
                <button class="book-btn" onclick="bookFlight(${flight.id})">Book Flight</button>
            </div>
        </div>
    `).join('');

    flightsResults.innerHTML = flightsHTML;
}

// Contact form submission
async function handleContactSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(contactForm);
    const contactData = {
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        country: formData.get('country'),
        state: formData.get('state'),
        subject: formData.get('subject'),
        message: formData.get('message')
    };

    const submitBtn = contactForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Sending...';
    submitBtn.disabled = true;

    try {
        const response = await fetch(`${API_BASE}contact.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(contactData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccess('Thank you for your message! We will get back to you soon.');
            contactForm.reset();
        } else {
            showError(null, data.message);
        }
    } catch (error) {
        showError(null, 'Error sending message. Please try again.');
        console.error('Contact form error:', error);
    } finally {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }
}

// Load pricing plans
async function loadPricingPlans() {
    try {
        const response = await fetch(`${API_BASE}pricing.php`);
        const data = await response.json();
        
        if (data.success) {
            displayPricingPlans(data.data);
        }
    } catch (error) {
        console.error('Error loading pricing plans:', error);
    }
}

// Display pricing plans
function displayPricingPlans(plans) {
    const plansHTML = plans.map(plan => `
        <div class="pricing-card ${plan.is_popular ? 'popular' : ''}">
            <h3 class="plan-name">${plan.plan_name}</h3>
            <div class="plan-price">$${plan.price}<span>/month</span></div>
            <p class="plan-description">${plan.description}</p>
            <ul class="plan-features">
                ${plan.features.split(',').map(feature => `<li><i class="fas fa-check"></i> ${feature.trim()}</li>`).join('')}
            </ul>
            <button class="plan-button" onclick="selectPlan(${plan.id})">Choose Plan</button>
        </div>
    `).join('');

    pricingPlans.innerHTML = plansHTML;
}

// Load offers and vouchers
async function loadOffers() {
    try {
        const response = await fetch(`${API_BASE}pricing.php?offers=1`);
        const data = await response.json();
        
        if (data.success) {
            // You can display offers in a dedicated section or modal
            console.log('Offers loaded:', data.data);
        }
    } catch (error) {
        console.error('Error loading offers:', error);
    }
}

// Booking functions
function bookHotel(hotelId) {
    // For demo purposes, show an alert
    // In a real application, this would open a booking modal or redirect to booking page
    alert(`Booking hotel with ID: ${hotelId}\n\nIn a real application, this would open a booking form with hotel details and payment processing.`);
}

function bookFlight(flightId) {
    // For demo purposes, show an alert
    // In a real application, this would open a booking modal or redirect to booking page
    alert(`Booking flight with ID: ${flightId}\n\nIn a real application, this would open a booking form with flight details and payment processing.`);
}

function selectPlan(planId) {
    // For demo purposes, show an alert
    // In a real application, this would redirect to a payment page or contact form
    alert(`Selected plan with ID: ${planId}\n\nIn a real application, this would redirect to a payment page or contact form for plan selection.`);
}

// Utility functions
function showLoading(container) {
    if (container) {
        container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    }
}

function showError(container, message) {
    const errorHTML = `<div class="error-message" style="text-align: center; color: #e74c3c; padding: 2rem; background: #fdf2f2; border-radius: 8px; margin: 1rem 0;">${message}</div>`;
    
    if (container) {
        container.innerHTML = errorHTML;
    } else {
        // Show as notification
        showNotification(message, 'error');
    }
}

function showSuccess(message) {
    showNotification(message, 'success');
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 2rem;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 10000;
        animation: slideIn 0.3s ease;
        background: ${type === 'success' ? '#27ae60' : '#e74c3c'};
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

function formatDateTime(dateTimeString) {
    const date = new Date(dateTimeString);
    return date.toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Scroll effects
function initializeScrollEffects() {
    // Add scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe elements for animation
    const animatedElements = document.querySelectorAll('.feature-card, .highlight-card, .pricing-card, .hotel-card, .flight-card');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .no-results {
        text-align: center;
        padding: 2rem;
        color: #7f8c8d;
        font-style: italic;
    }
    
    .error-message {
        text-align: center;
        color: #e74c3c;
        padding: 2rem;
        background: #fdf2f2;
        border-radius: 8px;
        margin: 1rem 0;
    }
`;
document.head.appendChild(style);


