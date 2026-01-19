// Add to Cart
function addToCart(productId) {
    fetch('cart_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update Icon Badge
                const badge = document.getElementById('cart-count');
                if (badge) badge.innerText = data.count;

                // Update Dropdown Content
                const dropdown = document.querySelector('.cart-preview-content');
                if (dropdown) dropdown.innerHTML = data.html;

                // Show temporary success feedback (optional)
                alert('Item added to basket!');
            } else {
                alert('Failed to add item');
            }
        })
        .catch(error => console.error('Error:', error));
}

// Hero Slider
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.slide');
    if (slides.length > 0) {
        let currentSlide = 0;

        setInterval(() => {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 5000); // Change every 5 seconds
    }
});
