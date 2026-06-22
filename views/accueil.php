<div class="text-center py-5">
    <h1 class="display-4">Bienvenue sur la Plateforme de Location</h1>
    <p class="lead">Trouvez et louez les meilleurs biens immobiliers</p>
    
    <?php if (!estConnecte()): ?>
        <a href="?page=auth&action=connexion" class="btn btn-primary btn-lg mx-2">Connexion</a>
        <a href="?page=auth&action=inscription" class="btn btn-success btn-lg mx-2">Inscription</a>
    <?php else: ?>
        <a href="?page=annonces" class="btn btn-primary btn-lg mx-2">Parcourir les annonces</a>
        <?php if ($_SESSION['role'] === 'proprietaire'): ?>
            <a href="?page=annonces&action=creer" class="btn btn-success btn-lg mx-2">Créer une annonce</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

<hr class="my-5">

<div class="row mt-5">
    <div class="col-md-4 text-center">
        <h3>🔍 Trouvez</h3>
        <p>Parcourez des milliers d'annonces de location</p>
    </div>
    <div class="col-md-4 text-center">
        <h3>📅 Réservez</h3>
        <p>Réservez vos dates préférées en quelques clics</p>
    </div>
    <div class="col-md-4 text-center">
        <h3>⭐ Avisez</h3>
        <p>Partagez votre expérience avec d'autres utilisateurs</p>
    </div>
</div>
