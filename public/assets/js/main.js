// Jenny Beauty & Jewelry Store - Core Interactive Javascript

document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Management (Dark/Light mode)
    const themeToggleBtn = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    // Apply initial theme
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeIcon(currentTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const activeTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = activeTheme === 'light' ? 'dark' : 'light';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            
            showToast(`Switched to ${newTheme} mode!`, 'success');
        });
    }

    function updateThemeIcon(theme) {
        const icon = document.querySelector('#theme-toggle i');
        if (icon) {
            if (theme === 'dark') {
                icon.className = 'bi bi-sun-fill';
            } else {
                icon.className = 'bi bi-moon-stars-fill';
            }
        }
    }

    // 2. Hide Page Loader
    const loader = document.getElementById('loading-screen');
    if (loader) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }, 300);
        });
    }

    // 3. Back to Top Button
    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // 4. AJAX: Add to Cart
    document.body.addEventListener('click', (e) => {
        const btn = e.target.closest('.ajax-add-to-cart');
        if (btn) {
            e.preventDefault();
            const productId = btn.dataset.productId;
            const quantityInput = document.getElementById(`quantity-${productId}`);
            const qty = quantityInput ? quantityInput.value : 1;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';

            fetch(`/cart/add/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ quantity: qty })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-bag-plus"></i> Add To Cart';

                if (data.success) {
                    showToast(data.message, 'success');
                    
                    // Update header cart badges
                    const badges = document.querySelectorAll('.cart-badge');
                    badges.forEach(b => {
                        b.textContent = data.cart_count;
                        b.classList.remove('d-none');
                    });
                } else {
                    showToast(data.message || 'Failed to add item.', 'error');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-bag-plus"></i> Add To Cart';
                showToast('An error occurred. Please try again.', 'error');
            });
        }
    });

    // 5. AJAX: Wishlist Toggle
    document.body.addEventListener('click', (e) => {
        const btn = e.target.closest('.ajax-wishlist-toggle');
        if (btn) {
            e.preventDefault();
            const productId = btn.dataset.productId;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/wishlist/toggle/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => {
                if (res.status === 401) {
                    showToast('Please login to save products!', 'error');
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 1200);
                    throw new Error('Unauthorized');
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    if (data.status === 'added') {
                        btn.classList.add('active');
                        btn.querySelector('i').className = 'bi bi-heart-fill';
                    } else {
                        btn.classList.remove('active');
                        btn.querySelector('i').className = 'bi bi-heart';
                    }
                }
            })
            .catch(err => {
                // Handled in auth fail redirect
            });
        }
    });

    // 6. Cart Page: Quantity Adjusters
    const cartTable = document.getElementById('cart-table-container');
    if (cartTable) {
        cartTable.addEventListener('change', (e) => {
            const input = e.target.closest('.cart-qty-input');
            if (input) {
                updateCartQuantity(input);
            }
        });

        cartTable.addEventListener('click', (e) => {
            const btn = e.target.closest('.qty-adjust-btn');
            if (btn) {
                const targetId = btn.dataset.target;
                const input = document.getElementById(targetId);
                let val = parseInt(input.value);
                const max = parseInt(input.getAttribute('max'));
                
                if (btn.classList.contains('qty-plus')) {
                    if (val < max) input.value = val + 1;
                } else {
                    if (val > 1) input.value = val - 1;
                }
                updateCartQuantity(input);
            }
        });
    }

    function updateCartQuantity(input) {
        const productId = input.dataset.productId;
        const val = input.value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/cart/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ id: productId, quantity: val })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Update line total
                const lineTotalSpan = document.getElementById(`line-total-${productId}`);
                if (lineTotalSpan) {
                    lineTotalSpan.textContent = `$${data.item_total}`;
                }
                // Update totals block
                const subtotalBlock = document.getElementById('cart-subtotal');
                const shippingBlock = document.getElementById('cart-shipping');
                const totalBlock = document.getElementById('cart-total');

                if (subtotalBlock) subtotalBlock.textContent = `$${data.subtotal}`;
                if (shippingBlock) shippingBlock.textContent = data.shipping;
                if (totalBlock) totalBlock.textContent = `$${data.total}`;
                
                showToast(data.message, 'success');
            } else {
                showToast(data.message, 'error');
                // Revert
                if (data.available_stock) {
                    input.value = data.available_stock;
                }
            }
        })
        .catch(err => {
            showToast('Failed to update quantity.', 'error');
        });
    }

    // 7. E-Commerce AJAX: Quick View Modal
    const quickViewModalElement = document.getElementById('quickViewModal');
    let quickViewModal = null;
    if (quickViewModalElement) {
        quickViewModal = new bootstrap.Modal(quickViewModalElement);
    }

    document.body.addEventListener('click', (e) => {
        const btn = e.target.closest('.trigger-quickview');
        if (btn) {
            e.preventDefault();
            const productId = btn.dataset.productId;
            
            fetch(`/product/quickview/${productId}`)
            .then(res => res.json())
            .then(prod => {
                // Set data
                document.getElementById('qv-title').textContent = prod.name;
                document.getElementById('qv-category').textContent = prod.category;
                document.getElementById('qv-desc').textContent = prod.description;
                document.getElementById('qv-rating').textContent = `${prod.rating} / 5.0`;
                
                // Set Prices
                const priceDiv = document.getElementById('qv-price-wrapper');
                if (prod.sale_price) {
                    priceDiv.innerHTML = `<span class="product-price-reg text-danger">$${prod.sale_price}</span> <span class="product-price-old text-muted">$${prod.price}</span>`;
                } else {
                    priceDiv.innerHTML = `<span class="product-price-reg">$${prod.price}</span>`;
                }

                // Set Stock Status
                const stockSpan = document.getElementById('qv-stock');
                if (prod.stock > 0) {
                    stockSpan.textContent = `In Stock (${prod.stock})`;
                    stockSpan.className = 'badge bg-success';
                } else {
                    stockSpan.textContent = 'Out of Stock';
                    stockSpan.className = 'badge bg-danger';
                }

                // Set Add to Cart action details
                const cartActionBtn = document.getElementById('qv-add-to-cart-btn');
                if (cartActionBtn) {
                    cartActionBtn.dataset.productId = prod.id;
                    cartActionBtn.disabled = prod.stock <= 0;
                }

                // Set Main Image
                const img = document.getElementById('qv-image');
                if (img) {
                    img.src = prod.images && prod.images.length > 0 ? prod.images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop';
                }

                // View Details Button link
                const detailsBtn = document.getElementById('qv-details-btn');
                if (detailsBtn) {
                    detailsBtn.href = `/product/${prod.slug}`;
                }

                if (quickViewModal) {
                    quickViewModal.show();
                }
            })
            .catch(err => {
                showToast('Failed to load product details.', 'error');
            });
        }
    });

    // 8. Checkout: Date of Birth Calendar validation (18+ constraint example, or simple format)
    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            const phone = document.getElementById('cell_phone');
            if (phone && phone.value.trim().length < 8) {
                e.preventDefault();
                showToast('Please enter a valid cell number (at least 8 digits).', 'error');
                phone.focus();
            }
        });
    }
});

// Toast Notification Engine
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container-root');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container-root';
        container.className = 'toast-container-custom';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast-custom toast-${type}`;
    
    const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    
    toast.innerHTML = `
        <div class="d-flex align-items-center gap-2">
            <i class="bi ${icon}"></i>
            <span>${message}</span>
        </div>
        <button class="btn-close text-reset ms-3" style="font-size: 0.8rem;" onclick="this.parentElement.remove()"></button>
    `;

    container.appendChild(toast);

    // Auto dismiss after 3.5 seconds
    setTimeout(() => {
        toast.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            toast.remove();
        }, 500);
    }, 3500);
}
