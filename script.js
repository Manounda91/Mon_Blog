document.addEventListener('DOMContentLoaded', function() {
    const categoryLinks = document.querySelectorAll('#category-list a');
    const articles = document.querySelectorAll('.article-card');

    categoryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault(); // Empêche le rechargement de la page

            const filterCategory = this.getAttribute('data-category'); // Récupère la catégorie à filtrer

            articles.forEach(article => {
                // Pour une implémentation complète, chaque article aurait besoin d'un attribut data-category
                // Exemple simple : si l'article est "méthode", on le montre.
                
                if (filterCategory === 'all' || article.textContent.toLowerCase().includes(filterCategory.toLowerCase())) {
                    article.style.display = 'block'; // Affiche l'article
                } else {
                    article.style.display = 'none'; // Masque l'article
                }
            });
        });
    });
});