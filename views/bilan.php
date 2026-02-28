<?php
include 'header.php';
?>

<div class="container my-4">
    <h2 class="mb-4 text-primary" style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em;">
        📊 Bilan Financier
    </h2>

    <?php if (!empty($bilan['avertissements'])): ?>
        <div class="alert alert-warning mb-4" role="alert" style="background: rgba(255, 193, 7, 0.2); border: 1px solid rgba(255, 193, 7, 0.5); color: #ffd700;">
            <strong>⚠️ Avertissements :</strong>
            <ul class="mb-0 mt-2" style="margin-left: 1.5rem;">
                <?php foreach ($bilan['avertissements'] as $avertissement): ?>
                    <li><?php echo htmlspecialchars($avertissement); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Filtre par date -->
    <div class="neu-card mb-4" style="padding: 1.5rem;">
        <form method="get" action="index.php/course/bilan" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label for="date_filtre" class="form-label">Filtrer par date</label>
                <input type="date" id="date_filtre" name="date" class="form-control neu-input" 
                       value="<?php echo htmlspecialchars($bilan['date_filtre']); ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="neu-btn-primary w-100">Appliquer le filtre</button>
                <?php if ($bilan['date_filtre']): ?>
                    <a href="index.php/course/bilan" class="btn w-100 mt-2" 
                       style="background: #2a2a2a; border: 1px solid #3a3a3a; color: #f5f5f5; padding: 0.6rem; border-radius: 999px; text-decoration: none;">
                        Réinitialiser
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Statistiques principales -->
    <div class="row g-4 mb-4">
        <!-- Nombre total de courses -->
        <div class="col-md-6 col-lg-3">
            <div class="neu-card" style="text-align: center; padding: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🚗</div>
                <h3 style="color: #ffd700; font-size: 2.5rem; margin-bottom: 0.5rem; font-weight: 700;">
                    <?php echo number_format($bilan['total_courses'], 0, ',', ' '); ?>
                </h3>
                <p style="color: #b0b0b0; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.85rem; margin: 0;">
                    Total Courses
                </p>
            </div>
        </div>

        <!-- Courses pour la date -->
        <?php if ($bilan['date_filtre']): ?>
        <div class="col-md-6 col-lg-3">
            <div class="neu-card" style="text-align: center; padding: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📅</div>
                <h3 style="color: #4ade80; font-size: 2.5rem; margin-bottom: 0.5rem; font-weight: 700;">
                    <?php echo number_format($bilan['courses_date'], 0, ',', ' '); ?>
                </h3>
                <p style="color: #b0b0b0; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.85rem; margin: 0;">
                    Courses du <?php echo date('d/m/Y', strtotime($bilan['date_filtre'])); ?>
                </p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Bilan financier détaillé -->
    <div class="row g-4">
        <!-- Recette -->
        <div class="col-md-6 col-lg-4">
            <div class="neu-card" style="border-left: 4px solid #4ade80;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1rem; margin: 0;">
                        💰 Recette Totale
                    </h4>
                    <span style="font-size: 2rem;">💵</span>
                </div>
                <h2 style="color: #4ade80; font-size: 2.2rem; font-weight: 700; margin: 0;">
                    <?php echo number_format($bilan['recette_totale'], 0, ',', ' '); ?> Ar
                </h2>
                <p style="color: #b0b0b0; font-size: 0.85rem; margin-top: 0.5rem; margin-bottom: 0;">
                    Total des montants perçus
                </p>
            </div>
        </div>

        <!-- Dépenses Essence -->
        <div class="col-md-6 col-lg-4">
            <div class="neu-card" style="border-left: 4px solid #ff6b6b;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1rem; margin: 0;">
                        ⛽ Dépenses Essence
                    </h4>
                    <span style="font-size: 2rem;">⛽</span>
                </div>
                <h2 style="color: #ff6b6b; font-size: 2.2rem; font-weight: 700; margin: 0;">
                    <?php echo number_format($bilan['depenses_essence'], 0, ',', ' '); ?> Ar
                </h2>
                <p style="color: #b0b0b0; font-size: 0.85rem; margin-top: 0.5rem; margin-bottom: 0;">
                    Coût total du carburant
                </p>
            </div>
        </div>

        <!-- Dépenses Entretien -->
        <div class="col-md-6 col-lg-4">
            <div class="neu-card" style="border-left: 4px solid #ffa500;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1rem; margin: 0;">
                        🔧 Dépenses Entretien
                    </h4>
                    <span style="font-size: 2rem;">🔧</span>
                </div>
                <h2 style="color: #ffa500; font-size: 2.2rem; font-weight: 700; margin: 0;">
                    <?php echo number_format($bilan['depenses_entretien'], 0, ',', ' '); ?> Ar
                </h2>
                <p style="color: #b0b0b0; font-size: 0.85rem; margin-top: 0.5rem; margin-bottom: 0;">
                    Coût total de maintenance
                </p>
            </div>
        </div>

        <!-- Dépenses Salaire -->
        <div class="col-md-6 col-lg-4">
            <div class="neu-card" style="border-left: 4px solid #9b59b6;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1rem; margin: 0;">
                        👤 Dépenses Salaire
                    </h4>
                    <span style="font-size: 2rem;">💼</span>
                </div>
                <h2 style="color: #9b59b6; font-size: 2.2rem; font-weight: 700; margin: 0;">
                    <?php echo number_format($bilan['depenses_salaire'], 0, ',', ' '); ?> Ar
                </h2>
                <p style="color: #b0b0b0; font-size: 0.85rem; margin-top: 0.5rem; margin-bottom: 0;">
                    Total des salaires versés
                </p>
            </div>
        </div>

        <!-- Dépenses Totales -->
        <div class="col-md-6 col-lg-4">
            <div class="neu-card" style="border-left: 4px solid #e74c3c;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1rem; margin: 0;">
                        📉 Dépenses Totales
                    </h4>
                    <span style="font-size: 2rem;">📊</span>
                </div>
                <h2 style="color: #e74c3c; font-size: 2.2rem; font-weight: 700; margin: 0;">
                    <?php echo number_format($bilan['depenses_totales'], 0, ',', ' '); ?> Ar
                </h2>
                <p style="color: #b0b0b0; font-size: 0.85rem; margin-top: 0.5rem; margin-bottom: 0;">
                    Essence + Entretien + Salaire
                </p>
            </div>
        </div>

        <!-- Bénéfices -->
        <div class="col-md-6 col-lg-4">
            <div class="neu-card" style="border-left: 4px solid <?php echo $bilan['benefices'] >= 0 ? '#4ade80' : '#ff6b6b'; ?>; 
                                         background: <?php echo $bilan['benefices'] >= 0 ? 'rgba(74, 222, 128, 0.1)' : 'rgba(255, 107, 107, 0.1)'; ?>;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1rem; margin: 0;">
                        <?php echo $bilan['benefices'] >= 0 ? '✅' : '❌'; ?> Bénéfices
                    </h4>
                    <span style="font-size: 2rem;"><?php echo $bilan['benefices'] >= 0 ? '📈' : '📉'; ?></span>
                </div>
                <h2 style="color: <?php echo $bilan['benefices'] >= 0 ? '#4ade80' : '#ff6b6b'; ?>; font-size: 2.2rem; font-weight: 700; margin: 0;">
                    <?php echo number_format($bilan['benefices'], 0, ',', ' '); ?> Ar
                </h2>
                <p style="color: #b0b0b0; font-size: 0.85rem; margin-top: 0.5rem; margin-bottom: 0;">
                    Recette - Dépenses
                </p>
            </div>
        </div>
    </div>

    <!-- Répartition des dépenses -->
    <?php if ($bilan['depenses_totales'] > 0): ?>
    <div class="neu-card mt-4">
        <h3 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 2rem;">
            📊 Répartition des Dépenses
        </h3>
        <div class="row g-3">
            <div class="col-md-4">
                <div style="margin-bottom: 1rem;">
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color: #f5f5f5;">Essence</span>
                        <span style="color: #ffd700; font-weight: 600;">
                            <?php echo number_format(($bilan['depenses_essence'] / $bilan['depenses_totales']) * 100, 1); ?>%
                        </span>
                    </div>
                    <div style="background: #2a2a2a; border-radius: 10px; height: 12px; overflow: hidden;">
                        <div style="background: linear-gradient(90deg, #ff6b6b, #ff8787); height: 100%; width: <?php echo ($bilan['depenses_essence'] / $bilan['depenses_totales']) * 100; ?>%; transition: width 0.3s;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="margin-bottom: 1rem;">
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color: #f5f5f5;">Entretien</span>
                        <span style="color: #ffd700; font-weight: 600;">
                            <?php echo number_format(($bilan['depenses_entretien'] / $bilan['depenses_totales']) * 100, 1); ?>%
                        </span>
                    </div>
                    <div style="background: #2a2a2a; border-radius: 10px; height: 12px; overflow: hidden;">
                        <div style="background: linear-gradient(90deg, #ffa500, #ffb84d); height: 100%; width: <?php echo ($bilan['depenses_entretien'] / $bilan['depenses_totales']) * 100; ?>%; transition: width 0.3s;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="margin-bottom: 1rem;">
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color: #f5f5f5;">Salaire</span>
                        <span style="color: #ffd700; font-weight: 600;">
                            <?php echo number_format(($bilan['depenses_salaire'] / $bilan['depenses_totales']) * 100, 1); ?>%
                        </span>
                    </div>
                    <div style="background: #2a2a2a; border-radius: 10px; height: 12px; overflow: hidden;">
                        <div style="background: linear-gradient(90deg, #9b59b6, #bb8fce); height: 100%; width: <?php echo ($bilan['depenses_salaire'] / $bilan['depenses_totales']) * 100; ?>%; transition: width 0.3s;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Résumé -->
    <div class="neu-card mt-4" style="background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 179, 0, 0.05)); border: 2px solid rgba(255, 215, 0, 0.3);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">
                    💡 Résumé
                </h3>
                <p style="color: #b0b0b0; margin: 0; line-height: 1.6;">
                    <?php if ($bilan['date_filtre']): ?>
                        Pour la date du <strong style="color: #ffd700;"><?php echo date('d/m/Y', strtotime($bilan['date_filtre'])); ?></strong>, 
                        vous avez effectué <strong style="color: #4ade80;"><?php echo $bilan['courses_date']; ?></strong> course(s) 
                        pour une recette de <strong style="color: #4ade80;"><?php echo number_format($bilan['recette_totale'], 0, ',', ' '); ?> Ar</strong>.
                    <?php else: ?>
                        Sur un total de <strong style="color: #4ade80;"><?php echo $bilan['total_courses']; ?></strong> course(s) validée(s), 
                        vous avez généré une recette de <strong style="color: #4ade80;"><?php echo number_format($bilan['recette_totale'], 0, ',', ' '); ?> Ar</strong> 
                        avec des dépenses totales de <strong style="color: #ff6b6b;"><?php echo number_format($bilan['depenses_totales'], 0, ',', ' '); ?> Ar</strong>.
                    <?php endif; ?>
                    <br>
                    Votre bénéfice net est de <strong style="color: <?php echo $bilan['benefices'] >= 0 ? '#4ade80' : '#ff6b6b'; ?>;">
                        <?php echo number_format($bilan['benefices'], 0, ',', ' '); ?> Ar
                    </strong>.
                </p>
            </div>
            <div class="col-md-4 text-center">
                <div style="font-size: 5rem; opacity: 0.3;">
                    <?php echo $bilan['benefices'] >= 0 ? '📈' : '📉'; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>
