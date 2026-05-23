// Fetch plant data from PHP API (AJAX)
function loadPlants() {
    fetch('load_plants.php')
        .then(response => response.json())
        .then(data => {
            const gallery = document.querySelector('.plants-gallery');
            gallery.innerHTML = '';
            data.forEach(plant => {
                const plantItem = document.createElement('div');
                plantItem.classList.add('plant-item');
                plantItem.innerHTML = `
                    <img src="images/${plant.image}" alt="${plant.name}">
                    <h3>${plant.name}</h3>
                    <p>${plant.description}</p>
                    <p><strong>Price: $${plant.price}</strong></p>
                `;
                gallery.appendChild(plantItem);
            });
        })
        .catch(error => console.error('Error fetching plant data:', error));
}

document.addEventListener('DOMContentLoaded', loadPlants);

document.addEventListener('DOMContentLoaded', function () {
    let currentIndex = 0;
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;

    // Function to change slides
    function changeSlide() {
        // Remove the 'active' class from the current slide
        slides[currentIndex].classList.remove('active');
        
        // Update the index for the next slide
        currentIndex = (currentIndex + 1) % totalSlides;

        // Add the 'active' class to the next slide
        slides[currentIndex].classList.add('active');
    }

    // Add the 'active' class to the first slide initially
    slides[currentIndex].classList.add('active');

    // Change slide every 3 seconds (3000ms)
    setInterval(changeSlide, 3000);
});
$(document).ready(function() {
    $(".like-form").submit(function(event) {
        event.preventDefault(); // Prevent form from reloading page

        var form = $(this);
        var productId = form.data("product-id");

        $.ajax({
            url: "like.php",
            type: "POST",
            data: { product_id: productId },
            success: function(response) {
                alert(response); // Show success or error message
            }
        });
    });
});
