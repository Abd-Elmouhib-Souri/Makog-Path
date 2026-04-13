document.addEventListener('DOMContentLoaded', function() {
    // Aperçu de l'image lorsqu'elle est sélectionnée
    const photoInput = document.getElementById('profilePhoto');
    
    if (photoInput) {
        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Si nous sommes sur la page de formulaire, nous pourrions ajouter un aperçu
                    const previewContainer = document.createElement('div');
                    previewContainer.className = 'photo-preview';
                    previewContainer.innerHTML = `<img src="${e.target.result}" alt="Aperçu">`;
                    
                    // Remplacer l'aperçu existant s'il y en a un
                    const existingPreview = document.querySelector('.photo-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }
                    
                    photoInput.parentNode.appendChild(previewContainer);
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Validation du formulaire
    const form = document.getElementById('profileForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validation simple des champs requis
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('invalid');
                    isValid = false;
                } else {
                    field.classList.remove('invalid');
                }
            });
            
            // Validation spécifique de l'email
            const emailField = document.getElementById('email');
            if (emailField && emailField.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value)) {
                    emailField.classList.add('invalid');
                    isValid = false;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir correctement tous les champs obligatoires.');
            }
        });
    }
    // Ajoutez ce code dans le fichier HTML de votre formulaire original
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Empêche la soumission traditionnelle du formulaire
    
    // Récupération des données du formulaire
    const formData = {
        name: document.getElementById('name').value,
        specialties: document.getElementById('specialties').value.split('\n'),
        education: document.getElementById('education').value.split('\n'),
        experience: document.getElementById('experience').value.split('\n'),
        address: document.getElementById('address').value,
        inPersonPrice: document.getElementById('inPersonPrice').value,
        onlinePrice: document.getElementById('onlinePrice').value,
        phone: document.getElementById('phone').value,
        email: document.getElementById('email').value,
    };
    
    // Récupération de la photo
    const photoInput = document.getElementById('profilePhoto');
    if (photoInput.files && photoInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            formData.profilePhoto = e.target.result;
            // Stockage des données dans localStorage
            localStorage.setItem('profileData', JSON.stringify(formData));
            // Redirection vers la page de profil
            window.location.href = 'profile_view.html';
        };
        reader.readAsDataURL(photoInput.files[0]);
    } else {
        // Pas de photo, stockage des données et redirection
        localStorage.setItem('profileData', JSON.stringify(formData));
        window.location.href = 'profile_view.html';
    }
});
});