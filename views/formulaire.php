<?php
include 'header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="neu-card">
                <?php if (!empty($_GET['success'])): ?>
                    <div class="alert alert-success mb-4" role="alert">
                        La course a été enregistrée avec succès, veuillez valider ou refuser la course.
                    </div>
                <?php endif; ?>
                <h2 class="mb-3 text-primary">Créer une nouvelle course</h2>
                <p class="mb-4 text-white">
                    Remplissez les informations de la course. Le montant est en <strong>Ariary</strong>
                    et la consommation est en <strong>litre par kilomètre (L/km)</strong>.
                </p>

                <!-- Fallback sans mod_rewrite : on passe par index.php -->
                <form method="post" action="index.php/course/nouvelle">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_conducteur" class="form-label">Conducteur</label>
                            <select id="id_conducteur" name="id_conducteur" class="form-select neu-input" required>
                                <option value="">-- Choisir un conducteur --</option>
                                <?php if (!empty($conducteurs)): ?>
                                    <?php foreach ($conducteurs as $conducteur): ?>
                                        <option value="<?php echo htmlspecialchars($conducteur['id_conducteur']); ?>">
                                            <?php echo htmlspecialchars($conducteur['nom_conducteur'] . ' ' . $conducteur['prenom_conducteur']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="id_moto" class="form-label">Moto</label>
                            <select id="id_moto" name="id_moto" class="form-select neu-input" required>
                                <option value="">-- Choisir une moto --</option>
                                <?php if (!empty($motos)): ?>
                                    <?php foreach ($motos as $moto): ?>
                                        <option value="<?php echo htmlspecialchars($moto['id_moto']); ?>">
                                            <?php echo htmlspecialchars($moto['marque'] . ' - ' . $moto['immatriculation']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="date_course" class="form-label">Date de la course</label>
                            <input type="date" id="date_course" name="date_course" class="form-control neu-input" required>
                        </div>

                        <div class="col-md-4">
                            <label for="heure_debut" class="form-label">Heure de début</label>
                            <input type="time" id="heure_debut" name="heure_debut" class="form-control neu-input" required>
                        </div>

                        <div class="col-md-4">
                            <label for="heure_fin" class="form-label">Heure de fin</label>
                            <input type="time" id="heure_fin" name="heure_fin" class="form-control neu-input" required>
                        </div>

                        <div class="col-md-6">
                            <label for="distance_km" class="form-label">Distance (en km)</label>
                            <input type="number" step="0.001" min="0.001" id="distance_km" name="distance_km" class="form-control neu-input" required>
                        </div>

                        <div class="col-md-6">
                            <label for="prix_course" class="form-label">Prix de la course</label>
                            <div class="input-group">
                                <input type="number" step="1" min="0" id="prix_course" name="prix_course" class="form-control neu-input" required>
                                <span class="input-group-text currency-label">Ariary</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="lieu_depart" class="form-label">Lieu de départ</label>
                            <input type="text" id="lieu_depart" name="lieu_depart" class="form-control neu-input" required>
                        </div>

                        <div class="col-md-6">
                            <label for="lieu_arrivee" class="form-label">Lieu d'arrivée</label>
                            <input type="text" id="lieu_arrivee" name="lieu_arrivee" class="form-control neu-input" required>
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" class="neu-btn-primary">
                                    Enregistrer la course 
                            </button>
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

