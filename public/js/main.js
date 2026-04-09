/**
 * Shoepla Main Application Script
 */

document.addEventListener('DOMContentLoaded', () => {
    initThemeManager();
    initHeaderScroll();
});

/**
 * Handle Theme Toggling (Dark / Light)
 */
function initThemeManager() {
    const themeBtn = document.getElementById('theme-toggle');
    const htmlObj = document.documentElement;
    const bodyObj = document.body;
    const icon = themeBtn.querySelector('i');

    // Check Local Storage
    const savedTheme = localStorage.getItem('theme');
    
    // Check OS preference if no local storage
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        htmlObj.setAttribute('data-theme', 'dark');
        bodyObj.classList.replace('light-mode', 'dark-mode');
        icon.classList.replace('fa-moon', 'fa-sun');
    }

    themeBtn.addEventListener('click', () => {
        if (htmlObj.getAttribute('data-theme') === 'dark') {
            // Switch to Light
            htmlObj.setAttribute('data-theme', 'light');
            bodyObj.classList.replace('dark-mode', 'light-mode');
            icon.classList.replace('fa-sun', 'fa-moon');
            localStorage.setItem('theme', 'light');
        } else {
            // Switch to Dark
            htmlObj.setAttribute('data-theme', 'dark');
            bodyObj.classList.replace('light-mode', 'dark-mode');
            icon.classList.replace('fa-moon', 'fa-sun');
            localStorage.setItem('theme', 'dark');
        }
    });
}

/**
 * Handle Header styling on scroll
 */
function initHeaderScroll() {
    const header = document.querySelector('.main-header');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
}

/**
 * Toast Notification System
 * @param {string} message 
 * @param {string} type (success, error, info)
 */
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    let iconClass = 'fa-info-circle';
    if (type === 'success') iconClass = 'fa-check-circle';
    if (type === 'error') iconClass = 'fa-exclamation-circle';
    
    toast.innerHTML = `
        <i class="fa-solid ${iconClass}"></i>
        <span>${message}</span>
    `;
    
    container.appendChild(toast);
    
    // Animate in
    setTimeout(() => toast.style.transform = 'translateY(0)', 10);
    
    // Animate out and remove
    setTimeout(() => {
        toast.style.transform = 'translateY(-100%)';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

document.addEventListener('DOMContentLoaded', () => {
    // Setup Add to Cart AJAX Binding
    const addBtns = document.querySelectorAll('.add-to-cart-btn, #addToCartForm');
    
    addBtns.forEach(btn => {
        if(btn.tagName === 'FORM') {
            btn.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(btn);
                // Hardcoding product id logic based on url for simplicity here
                const parts = window.location.pathname.split('/');
                const productId = parts[parts.length - 1];
                formData.append('product_id', productId);
                
                // Get qty
                const qtyInput = btn.querySelector('input[type="number"]');
                if(qtyInput) formData.append('quantity', qtyInput.value);

                handleAddToCart(formData);
            });
        } else {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const productId = btn.getAttribute('data-id');
                const formData = new FormData();
                formData.append('product_id', productId);
                formData.append('quantity', 1);
                handleAddToCart(formData);
            });
        }
    });

    function handleAddToCart(data) {
        // Find URLROOT from the DOM, hardcode fallback for now
        const urlRoot = window.location.origin + '/Shoepla';
        
        fetch(urlRoot + '/cart/add', {
            method: 'POST',
            body: data
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                const badge = document.getElementById('cart-count');
                if(badge) {
                    badge.textContent = data.cart_count;
                    // Pop animation
                    badge.style.transform = 'scale(1.5)';
                    setTimeout(() => badge.style.transform = 'scale(1)', 200);
                }
                showToast('Product added to cart!', 'success');
            }
        })
        .catch(err => {
            console.error('Error adding to cart:', err);
            showToast('Failed to add product to cart.', 'error');
        });
    }
});
