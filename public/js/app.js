// ============================================
// INKAURA STUDIO - Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {
    // Smooth scroll for valid in-page anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href && href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function () {
        document.querySelectorAll('.alert').forEach(function (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
});

// Add to Cart Function (AJAX)
function addToCart(artworkId, quantity = 1) {
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({ artwork_id: artworkId, quantity: quantity })
    })
    .then(r => r.json())
    .then(() => location.reload())
    .catch(() => {
        alert('Please sign in to add items to your bag.');
    });
}

function confirmDelete(message = 'Are you sure?') {
    return confirm(message);
}
