<?php
include 'header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="neu-card">
                <h2 class="mb-3 text-primary" style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em;">
                    Modifier la course #<?php echo htmlspecialchars($course['id_course_pending']); ?>
                </h2>
                <p class="mb-4" style="color: #b0b0b0;">
                    Modifiez les informations de la course. Le montant est en <strong>Ariary</strong>
                    et la consommation est en <strong>litre par kilomètre (L/km)</strong>.
                </p>

                <form method="post" action="index.php/course/validation">
                    <input type="hidden" name="id_course_pending" value="<?php echo htmlspecialchars($course['id_course_pending']); ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_conducteur" class="form-label">Conducteur</label>
                            <select id="id_conducteur" name="id_conducteur" class="form-select neu-input" required>
                                <option value="">-- Choisir un conducteur --</option>
                                <?php if (!empty($conducteurs)): ?>
                                    <?php foreach ($conducteurs as $conducteur): ?>
                                        <option value="<?php echo htmlspecialchars($conducteur['id_conducteur']); ?>"
                                            <?php if ($conducteur['id_conducteur'] == $course['id_conducteur']) echo 'selected'; ?>>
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
                                        <option value="<?php echo htmlspecialchars($moto['id_moto']); ?>"
                                            <?php if ($moto['id_moto'] == $course['id_moto']) echo 'selected'; ?>>
                                            <?php echo htmlspecialchars($moto['marque'] . ' - ' . $moto['immatriculation']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="date_course" class="form-label">Date de la course</label>
                            <input type="date" id="date_course" name="date_course" class="form-control neu-input" 
                                   value="<?php echo htmlspecialchars($course['date_course']); ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label for="heure_debut" class="form-label">Heure de début</label>
                            <input type="time" id="heure_debut" name="heure_debut" class="form-control neu-input" 
                                   value="<?php echo htmlspecialchars($course['heure_debut']); ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label for="heure_fin" class="form-label">Heure de fin</label>
                            <input type="time" id="heure_fin" name="heure_fin" class="form-control neu-input" 
                                   value="<?php echo htmlspecialchars($course['heure_fin']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="distance_km" class="form-label">Distance (en km)</label>
                            <input type="number" step="0.001" min="0.001" id="distance_km" name="distance_km" 
                                   class="form-control neu-input" value="<?php echo htmlspecialchars($course['distance_km']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="prix_course" class="form-label">Prix de la course</label>
                            <div class="input-group">
                                <input type="number" step="1" min="0" id="prix_course" name="prix_course" 
                                       class="form-control neu-input" value="<?php echo htmlspecialchars($course['prix_course']); ?>" required>
                                <span class="input-group-text currency-label">Ariary</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="lieu_depart" class="form-label">Lieu de départ</label>
                            <input type="text" id="lieu_depart" name="lieu_depart" class="form-control neu-input" 
                                   value="<?php echo htmlspecialchars($course['lieu_depart']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="lieu_arrivee" class="form-label">Lieu d'arrivée</label>
                            <input type="text" id="lieu_arrivee" name="lieu_arrivee" class="form-control neu-input" 
                                   value="<?php echo htmlspecialchars($course['lieu_arrivee']); ?>" required>
                        </div>

                        <div class="col-12 d-flex gap-2 justify-content-end mt-4">
                            <a href="index.php/course/validation" class="btn" 
                               style="background: #2a2a2a; border: 1px solid #3a3a3a; color: #f5f5f5; padding: 0.8rem 2rem; border-radius: 999px; text-decoration: none;">
                                Annuler
                            </a>
                            <button type="submit" name="action" value="valider" class="neu-btn-primary">
                                Enregistrer et Valider
                            </button>
                            <button type="submit" name="action" value="refuser" class="btn" 
                                    style="background: rgba(220, 53, 69, 0.3); border: 1px solid rgba(220, 53, 69, 0.5); color: #ff6b6b; padding: 0.8rem 2rem; border-radius: 999px;"
                                    onclick="return confirm('Êtes-vous sûr de vouloir refuser cette course ?');">
                                Enregistrer et Refuser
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
