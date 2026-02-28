<?php
include 'header.php';
?>

<div class="container my-4">
    <h2 class="mb-4 text-primary" style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em;">
        ⚙️ Paramètres
    </h2>

    <?php if (!empty($_GET['success'])): ?>
        <div class="alert alert-success mb-4" role="alert" style="background: rgba(40, 167, 69, 0.2); border: 1px solid rgba(40, 167, 69, 0.5); color: #4ade80;">
            ✓ Paramètre modifié avec succès.
        </div>
    <?php endif; ?>

    <!-- Prix de l'essence -->
    <div class="neu-card mb-4">
        <h3 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem;">
            ⛽ Prix de l'essence
        </h3>
        <form method="post" action="index.php/course/parametres/prix-essence">
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Prix de l'essence (Ariary par litre)</label>
                    <div class="input-group">
                        <input type="number" step="1" min="0" class="form-control neu-input" 
                               name="prix_essence" value="<?php echo number_format($parametres['prix_essence'], 0, ',', ''); ?>" required>
                        <span class="input-group-text currency-label">Ar/L</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="neu-btn-primary w-100">Modifier</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Pourcentages de salaire par conducteur -->
    <div class="neu-card mb-4">
        <h3 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem;">
            💼 Pourcentages de salaire des conducteurs
        </h3>
        <?php if (empty($parametres['conducteurs'])): ?>
            <p style="color: #b0b0b0;">Aucun conducteur enregistré.</p>
        <?php else: ?>
            <form method="post" action="index.php/course/parametres/pourcentage-salaire" id="formSalaire">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Sélectionner un conducteur</label>
                        <select class="form-select neu-input" name="id_conducteur" id="selectConducteur" required 
                                style="background: #1a1a1a; border: 1px solid #2a2a2a; color: #f5f5f5;">
                            <option value="">-- Choisir un conducteur --</option>
                            <?php foreach ($parametres['conducteurs'] as $conducteur): ?>
                                <option value="<?php echo htmlspecialchars($conducteur['id_conducteur']); ?>" 
                                        data-pourcentage="<?php echo $conducteur['pourcentage_salaire'] ? number_format($conducteur['pourcentage_salaire'], 2, '.', '') : ''; ?>">
                                    <?php echo htmlspecialchars($conducteur['nom_conducteur'] . ' ' . $conducteur['prenom_conducteur']); ?>
                                    <?php if ($conducteur['pourcentage_salaire']): ?>
                                        (<?php echo number_format($conducteur['pourcentage_salaire'], 2, ',', ''); ?>%)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Nouveau pourcentage</label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" max="100" class="form-control neu-input" 
                                   name="pourcentage_salaire" id="inputPourcentageSalaire" 
                                   placeholder="Ex: 30" required>
                            <span class="input-group-text currency-label">%</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="neu-btn-primary w-100">Modifier</button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <!-- Pourcentages d'entretien et consommation des motos -->
    <div class="neu-card mb-4">
        <h3 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem;">
            🔧 Paramètres des motos
        </h3>
        <?php if (empty($parametres['motos'])): ?>
            <p style="color: #b0b0b0;">Aucune moto enregistrée.</p>
        <?php else: ?>
            <!-- Pourcentage d'entretien -->
            <div class="mb-4">
                <h4 style="color: #ffa500; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem;">
                    Pourcentage d'entretien
                </h4>
                <form method="post" action="index.php/course/parametres/pourcentage-entretien" id="formEntretien">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Sélectionner une moto</label>
                            <select class="form-select neu-input" name="id_moto" id="selectMotoEntretien" required 
                                    style="background: #1a1a1a; border: 1px solid #2a2a2a; color: #f5f5f5;">
                                <option value="">-- Choisir une moto --</option>
                                <?php foreach ($parametres['motos'] as $moto): ?>
                                    <option value="<?php echo htmlspecialchars($moto['id_moto']); ?>" 
                                            data-pourcentage="<?php echo $moto['pourcentage_entretien'] ? number_format($moto['pourcentage_entretien'], 2, '.', '') : ''; ?>">
                                        <?php echo htmlspecialchars($moto['marque'] . ' - ' . $moto['immatriculation']); ?>
                                        <?php if ($moto['pourcentage_entretien']): ?>
                                            (<?php echo number_format($moto['pourcentage_entretien'], 2, ',', ''); ?>%)
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Nouveau pourcentage</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="100" class="form-control neu-input" 
                                       name="pourcentage_entretien" id="inputPourcentageEntretien" 
                                       placeholder="Ex: 10" required>
                                <span class="input-group-text currency-label">%</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="neu-btn-primary w-100">Modifier</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Consommation par km -->
            <div>
                <h4 style="color: #4ade80; font-size: 1rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem;">
                    Consommation par km
                </h4>
                <form method="post" action="index.php/course/parametres/consommation-moto" id="formConsommation">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Sélectionner une moto</label>
                            <select class="form-select neu-input" name="id_moto" id="selectMotoConsommation" required 
                                    style="background: #1a1a1a; border: 1px solid #2a2a2a; color: #f5f5f5;">
                                <option value="">-- Choisir une moto --</option>
                                <?php foreach ($parametres['motos'] as $moto): ?>
                                    <option value="<?php echo htmlspecialchars($moto['id_moto']); ?>" 
                                            data-consommation="<?php echo number_format($moto['consommation_par_km'], 3, '.', ''); ?>">
                                        <?php echo htmlspecialchars($moto['marque'] . ' - ' . $moto['immatriculation']); ?>
                                        (<?php echo number_format($moto['consommation_par_km'], 3, ',', ''); ?> L/km)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Nouvelle consommation (L/km)</label>
                            <input type="number" step="0.001" min="0.001" class="form-control neu-input" 
                                   name="consommation_par_km" id="inputConsommation" 
                                   placeholder="Ex: 0.050" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="neu-btn-primary w-100">Modifier</button>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Remplir automatiquement le pourcentage de salaire quand on sélectionne un conducteur
        document.getElementById('selectConducteur')?.addEventListener('change', function() {
            const pourcentage = this.options[this.selectedIndex].getAttribute('data-pourcentage');
            const input = document.getElementById('inputPourcentageSalaire');
            if (pourcentage && input) {
                input.value = pourcentage;
            } else if (input) {
                input.value = '';
            }
        });

        // Remplir automatiquement le pourcentage d'entretien quand on sélectionne une moto
        document.getElementById('selectMotoEntretien')?.addEventListener('change', function() {
            const pourcentage = this.options[this.selectedIndex].getAttribute('data-pourcentage');
            const input = document.getElementById('inputPourcentageEntretien');
            if (pourcentage && input) {
                input.value = pourcentage;
            } else if (input) {
                input.value = '';
            }
        });

        // Remplir automatiquement la consommation quand on sélectionne une moto
        document.getElementById('selectMotoConsommation')?.addEventListener('change', function() {
            const consommation = this.options[this.selectedIndex].getAttribute('data-consommation');
            const input = document.getElementById('inputConsommation');
            if (consommation && input) {
                input.value = consommation;
            } else if (input) {
                input.value = '';
            }
        });
    </script>
</div>

<?php
include 'footer.php';
?>
