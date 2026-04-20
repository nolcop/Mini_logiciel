document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Gestion des confirmations de suppression
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const confirmed = confirm("Êtes-vous sûr de vouloir supprimer cet étudiant ? Cette action est irréversible.");
            
            if (!confirmed) {
                e.preventDefault(); // Annule l'action si l'utilisateur clique sur "Annuler"
            }
        });
    });

    // 2. Animation subtile au survol des lignes du tableau
    const tableRows = document.querySelectorAll('tr.row-animate');
    
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', () => {
            row.style.transform = 'scale(1.01)';
            row.style.transition = 'transform 0.2s ease';
        });
        
        row.addEventListener('mouseleave', () => {
            row.style.transform = 'scale(1)';
        });
    });

    // 3. Auto-disparition des messages d'alerte (si tu en ajoutes plus tard)
    const alerts = document.querySelectorAll('.alert');
    if (alerts) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 3000);
    }
});