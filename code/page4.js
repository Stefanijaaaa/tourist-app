document.addEventListener('DOMContentLoaded', function() {
    fetch('fetch_reviews.php')
        .then(response => response.json())
        .then(data => {
            const reviewsContainer = document.getElementById('reviewsDisplay');
            if (Array.isArray(data)) {
                data.forEach(review => {
                    const reviewElement = document.createElement('div');
                    reviewElement.className = 'review';
                    reviewElement.innerHTML = `<strong>${review.username}</strong> (${review.created_at}): ${review.review_text}`;
                    reviewsContainer.appendChild(reviewElement);
                });
            } else {
                reviewsContainer.innerHTML = '<p>No reviews found.</p>';
            }
        })
        .catch(error => {
            console.error('Error fetching reviews:', error);
            document.getElementById('reviewsDisplay').innerHTML = '<p>Error loading reviews.</p>';
        });

    const imageUploadInput = document.getElementById('imageUpload');
    const imageUploadForm = imageUploadInput ? imageUploadInput.nextElementSibling : null;
    const imageGallery = document.querySelector('.image-gallery');

    if (imageUploadInput) {
        imageUploadInput.addEventListener('change', function() {
            const formData = new FormData(imageUploadForm);
            formData.append('image', imageUploadInput.files[0]);

            fetch('upload_delete.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(result => {
                console.log('Success:', result);
                fetchPhotos(); 
            })
            .catch(error => {
                console.error('Error uploading photo:', error);
            });
        });
    }

    function fetchPhotos() {
        fetch('fetch_photos.php')
            .then(response => response.json())
            .then(data => {
                imageGallery.innerHTML = ''; 
                if (Array.isArray(data)) {
                    data.forEach(photo => {
                        const photoElement = document.createElement('div');
                        photoElement.className = 'photo';
                        photoElement.innerHTML = `
                            <img src="${photo.file_path}" alt="Photo">
                            ${imageUploadInput ? `
                            <form action="upload_delete.php" method="post">
                                <input type="hidden" name="delete_photo_id" value="${photo.id}">
                                <button type="submit">Delete</button>
                            </form>
                            ` : ''}
                        `;
                        imageGallery.appendChild(photoElement);
                    });
                } else {
                    imageGallery.innerHTML = '<p>No photos found.</p>';
                }
            })
            .catch(error => {
                console.error('Error fetching photos:', error);
                imageGallery.innerHTML = '<p>Error loading photos.</p>';
            });
    }

    fetchPhotos();

    var map = L.map('map').setView([41.994428967453885, 21.434050913494556], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var ginoMarker = L.marker([41.994428967453885, 21.434050913494556]).addTo(map).bindPopup('Gino\'s Restaurant').openPopup();

    if ('geolocation' in navigator) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;

            var userMarker = L.marker([userLat, userLng], {title: "Your Location"}).addTo(map);

            var group = L.featureGroup([ginoMarker, userMarker]);
            map.fitBounds(group.getBounds());

            var distance = map.distance([userLat, userLng], ginoMarker.getLatLng());
            var distanceInKm = (distance / 1000).toFixed(2); 

            var distanceDisplay = document.getElementById('distance-info');
            distanceDisplay.textContent = `You are ${distanceInKm} km away from Gino.`;
        }, function(error) {
            console.error(error);
        });
    } else {
        console.log('Geolocation is not supported by your browser.');
    }
});
