document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const mainNavUl = document.querySelector('.main-nav ul');
    const dropdownLink = document.querySelector('.dropdown > a');
    const dropdownItem = document.querySelector('.dropdown'); // Le <li> parent
    
    // 1. GESTION DU BOUTON DE MENU MOBILE (☰)
    menuToggle.addEventListener('click', function() {
        mainNavUl.classList.toggle('active');
        this.textContent = mainNavUl.classList.contains('active') ? '✖' : '☰';
    });
    
    // 2. GESTION DU MENU DÉROULANT AU CLIC (pour tous les appareils)
    dropdownLink.addEventListener('click', function(e) {
        // Empêche la navigation immédiate vers l'ancre #expertises
        e.preventDefault(); 
        
        // Bascule la classe 'open' sur l'élément parent (<li>) pour afficher/masquer le menu
        dropdownItem.classList.toggle('open');
    });

    // 3. FERMETURE DU MENU DÉROULANT LORSQUE L'ON CLIQUE AILLEURS (Desktop)
    document.addEventListener('click', function(e) {
        // Si le clic n'est pas à l'intérieur de l'élément .dropdown, fermer le menu
        if (!dropdownItem.contains(e.target) && dropdownItem.classList.contains('open')) {
            dropdownItem.classList.remove('open');
        }
    });
    
    // Ferme le menu de navigation si un lien est cliqué sur mobile
    mainNavUl.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
             if (window.innerWidth < 768) {
                mainNavUl.classList.remove('active');
                menuToggle.textContent = '☰';
            }
        });
    });
});