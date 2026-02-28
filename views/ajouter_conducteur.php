<?php
include 'header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="neu-card">
                <?php if (!empty($_GET['success'])): ?>
                    <div class="alert alert-success mb-4" role="alert">
                        Conducteur ajouté avec succès.
                    </div>
                <?php endif; ?>
                <h2 class="mb-3 text-primary" style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em;">Ajouter un conducteur</h2>
                <p class="mb-4" style="color: #b0b0b0; font-size: 0.9rem;">
                    Remplissez les informations du conducteur. Le pourcentage de salaire sera appliqué sur chaque course.
                </p>
                <form method="post" action="index.php/course/ajouter-conducteur">
                    <div class="row g-3">
                        <div class="col-md-6">
                        <label class="form-label" for="nom_conducteur">Nom</label>
                        <input type="text" class="form-control neu-input" id="nom_conducteur" name="nom_conducteur" required>
                    </div>
                        <div class="col-md-6">
                        <label class="form-label" for="prenom_conducteur">Prénom</label>
                        <input type="text" class="form-control neu-input" id="prenom_conducteur" name="prenom_conducteur" required>
                    </div>
                        <div class="col-md-12">
                            <label class="form-label" for="pourcentage_salaire">
                                Pourcentage de salaire (%)
                                <small style="color: #777; display: block; font-weight: normal; margin-top: 0.25rem;">
                                    Pourcentage du montant de chaque course qui sera versé au conducteur
                                </small>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="100" class="form-control neu-input" 
                                       id="pourcentage_salaire" name="pourcentage_salaire" 
                                       placeholder="Ex: 30" required>
                                <span class="input-group-text currency-label">%</span>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" class="neu-btn-primary">Ajouter le conducteur</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>

