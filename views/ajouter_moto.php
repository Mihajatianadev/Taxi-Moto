<?php
include 'header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="neu-card">
                <?php if (!empty($_GET['success'])): ?>
                    <div class="alert alert-success mb-4" role="alert">
                        Moto ajoutée avec succès.
                    </div>
                <?php endif; ?>
                <h2 class="mb-3 text-primary" style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em;">Ajouter une moto</h2>
                <p class="mb-4" style="color: #b0b0b0; font-size: 0.9rem;">
                    Remplissez les informations de la moto. Le pourcentage d'entretien sera déduit du montant de chaque course.
                </p>
                <form method="post" action="index.php/course/ajouter-moto">
                    <div class="row g-3">
                        <div class="col-md-6">
                        <label class="form-label" for="marque">Marque</label>
                        <input type="text" class="form-control neu-input" id="marque" name="marque" required>
                    </div>
                        <div class="col-md-6">
                        <label class="form-label" for="immatriculation">Immatriculation</label>
                        <input type="text" class="form-control neu-input" id="immatriculation" name="immatriculation" required>
                    </div>
                        <div class="col-md-6">
                            <label class="form-label" for="consommation_par_km">
                                Consommation (L/km)
                                <small style="color: #777; display: block; font-weight: normal; margin-top: 0.25rem;">
                                    Litres consommés par kilomètre parcouru
                                </small>
                            </label>
                            <input type="number" step="0.001" min="0.001" class="form-control neu-input" 
                                   id="consommation_par_km" name="consommation_par_km" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="pourcentage_entretien">
                                Pourcentage d'entretien (%)
                                <small style="color: #777; display: block; font-weight: normal; margin-top: 0.25rem;">
                                    Pourcentage du montant de chaque course pour l'entretien
                                </small>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="100" class="form-control neu-input" 
                                       id="pourcentage_entretien" name="pourcentage_entretien" 
                                       placeholder="Ex: 10" required>
                                <span class="input-group-text currency-label">%</span>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" class="neu-btn-primary">Ajouter la moto</button>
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

