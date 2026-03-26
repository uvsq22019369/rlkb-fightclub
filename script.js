// ===== FORMULAIRE D'INSCRIPTION AVEC BASE DE DONNÉES =====
const inscriptionForm = document.getElementById('inscriptionForm');
const formMessage = document.getElementById('formMessage');

if (inscriptionForm) {
    inscriptionForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = {
            nom: document.getElementById('nom').value,
            email: document.getElementById('email').value,
            telephone: document.getElementById('telephone').value,
            date_naissance: document.getElementById('naissance').value,
            discipline: document.getElementById('discipline').value,
            formule: document.querySelector('input[name="formule"]:checked')?.value,
            niveau: document.getElementById('niveau').value,
            newsletter: document.getElementById('newsletter').checked
        };
        
        // Validation
        if (!formData.nom || !formData.email || !formData.telephone || 
            !formData.date_naissance || !formData.discipline || !formData.formule) {
            showMessage('Veuillez remplir tous les champs obligatoires', 'error');
            return;
        }
        
        if (!document.getElementById('conditions').checked) {
            showMessage('Vous devez accepter les conditions générales', 'error');
            return;
        }
        
        if (!isValidEmail(formData.email)) {
            showMessage('Veuillez entrer un email valide', 'error');
            return;
        }
        
        try {
            const response = await fetch('api_inscription.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (result.success) {
                showMessage('✅ Inscription enregistrée avec succès !', 'success');
                inscriptionForm.reset();
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 3000);
            } else {
                showMessage('❌ ' + result.message, 'error');
            }
        } catch (error) {
            showMessage('❌ Erreur de connexion au serveur', 'error');
        }
    });
}