<?php
include 'header.php';
?>

<div class="container my-4">
    <h2 class="mb-4 text-primary" style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em;">
        👤 Bilan par Conducteur
    </h2>

    <?php if (empty($bilans_conducteurs)): ?>
        <div class="neu-card">
            <p class="text-center mb-0" style="color: #b0b0b0;">Aucun conducteur enregistré.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($bilans_conducteurs as $bilan): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="neu-card" style="height: 100%;">
                        <div class="text-center mb-3">
                            <div style="font-size: 3rem; margin-bottom: 0.5rem;">👤</div>
                            <h3 style="color: #ffd700; font-size: 1.5rem; margin-bottom: 0.25rem; font-weight: 700;">
                                <?php echo htmlspecialchars($bilan['nom'] . ' ' . $bilan['prenom']); ?>
                            </h3>
                            <p style="color: #b0b0b0; font-size: 0.85rem; margin: 0;">
                                <?php echo $bilan['total_courses']; ?> course(s)
                            </p>
                        </div>

                        <div style="border-top: 1px solid #2a2a2a; padding-top: 1rem; margin-top: 1rem;">
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #b0b0b0; font-size: 0.9rem;">Recette</span>
                                <span style="color: #4ade80; font-weight: 600;">
                                    <?php echo number_format($bilan['recette_totale'], 0, ',', ' '); ?> Ar
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #b0b0b0; font-size: 0.9rem;">Essence</span>
                                <span style="color: #ff6b6b; font-weight: 600;">
                                    <?php echo number_format($bilan['depenses_essence'], 0, ',', ' '); ?> Ar
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #b0b0b0; font-size: 0.9rem;">Entretien</span>
                                <span style="color: #ffa500; font-weight: 600;">
                                    <?php echo number_format($bilan['depenses_entretien'], 0, ',', ' '); ?> Ar
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #b0b0b0; font-size: 0.9rem;">Salaire</span>
                                <span style="color: #9b59b6; font-weight: 600;">
                                    <?php echo number_format($bilan['depenses_salaire'], 0, ',', ' '); ?> Ar
                                </span>
                            </div>
                            <div style="border-top: 2px solid #2a2a2a; margin-top: 0.75rem; padding-top: 0.75rem;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span style="color: #ffd700; font-weight: 600; text-transform: uppercase; font-size: 0.85rem;">Bénéfices</span>
                                    <span style="color: <?php echo $bilan['benefices'] >= 0 ? '#4ade80' : '#ff6b6b'; ?>; font-weight: 700; font-size: 1.2rem;">
                                        <?php echo number_format($bilan['benefices'], 0, ',', ' '); ?> Ar
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
include 'footer.php';
?>
