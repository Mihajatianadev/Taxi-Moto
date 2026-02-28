<?php
include 'header.php';
?>

<div class="container-fluid my-4" style="max-width: 100%; padding: 0 2rem;">
    <h2 class="mb-4 text-primary" style="color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em;">Validation des courses</h2>

    <?php if (!empty($_GET['success'])): ?>
        <div class="alert alert-success mb-4" role="alert" style="background: rgba(40, 167, 69, 0.2); border: 1px solid rgba(40, 167, 69, 0.5); color: #4ade80;">
            ✓ Action effectuée avec succès.
        </div>
    <?php endif; ?>

    <?php if (empty($pending)): ?>
        <div class="neu-card">
            <p class="text-center mb-0" style="color: #b0b0b0;">Aucune course enregistrée.</p>
        </div>
    <?php else: ?>
        <div class="neu-card" style="overflow-x: visible;">
            <table class="table table-dark table-hover mb-0" style="width: 100%; border-collapse: separate; border-spacing: 0; font-size: 0.9rem;">
                    <thead>
                        <tr style="background: #1a1a1a; border-bottom: 2px solid #ffd700;">
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 60px;">ID</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 140px;">Conducteur</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 100px;">Moto</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 120px;">Immatriculation</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 110px;">Date</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 100px;">Heure début</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 100px;">Heure fin</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 100px;">Distance (km)</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 110px;">Prix (Ar)</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 150px;">Départ</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 150px;">Arrivée</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; white-space: nowrap; width: 120px;">Statut</th>
                            <th style="padding: 0.75rem; color: #ffd700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.8rem; font-weight: 600; text-align: center; white-space: nowrap; width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending as $row): 
                            $statut = $row['statut_course'];
                            $statutLabel = '';
                            $statutClass = '';
                            if ($statut === 'done') {
                                $statutLabel = 'Validée';
                                $statutClass = 'success';
                            } elseif ($statut === 'refused') {
                                $statutLabel = 'Refusée';
                                $statutClass = 'danger';
                            } else {
                                $statutLabel = 'En attente';
                                $statutClass = 'warning';
                            }
                        ?>
                            <tr style="border-bottom: 1px solid #2a2a2a; transition: background 0.2s;" 
                                onmouseover="this.style.background='#1a1a1a'" 
                                onmouseout="this.style.background='transparent'">
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;">#<?php echo htmlspecialchars($row['id_course_pending']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo htmlspecialchars($row['nom_conducteur'] . ' ' . $row['prenom_conducteur']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo htmlspecialchars($row['marque']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo htmlspecialchars($row['immatriculation']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo htmlspecialchars($row['date_course']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo htmlspecialchars($row['heure_debut']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo htmlspecialchars($row['heure_fin']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo number_format($row['distance_km'], 2); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap;"><?php echo number_format($row['prix_course'], 0, ',', ' '); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap; max-width: 150px; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($row['lieu_depart']); ?>"><?php echo htmlspecialchars($row['lieu_depart']); ?></td>
                                <td style="padding: 0.75rem; color: #f5f5f5; white-space: nowrap; max-width: 150px; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($row['lieu_arrivee']); ?>"><?php echo htmlspecialchars($row['lieu_arrivee']); ?></td>
                                <td style="padding: 0.75rem;">
                                    <span class="badge bg-<?php echo $statutClass; ?>" 
                                          style="padding: 0.35rem 0.7rem; border-radius: 6px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; white-space: nowrap;">
                                        <?php echo $statutLabel; ?>
                                    </span>
                                </td>
                                <td style="padding: 0.75rem; text-align: center; white-space: nowrap;">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <?php if ($statut === 'pending'): ?>
                                            <form method="post" action="index.php/course/validation" style="display: inline;" 
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir valider cette course ?');">
                                                <input type="hidden" name="id_course_pending" value="<?php echo htmlspecialchars($row['id_course_pending']); ?>">
                                                <input type="hidden" name="id_conducteur" value="<?php echo htmlspecialchars($row['id_conducteur']); ?>">
                                                <input type="hidden" name="id_moto" value="<?php echo htmlspecialchars($row['id_moto']); ?>">
                                                <input type="hidden" name="date_course" value="<?php echo htmlspecialchars($row['date_course']); ?>">
                                                <input type="hidden" name="heure_debut" value="<?php echo htmlspecialchars($row['heure_debut']); ?>">
                                                <input type="hidden" name="heure_fin" value="<?php echo htmlspecialchars($row['heure_fin']); ?>">
                                                <input type="hidden" name="distance_km" value="<?php echo htmlspecialchars($row['distance_km']); ?>">
                                                <input type="hidden" name="prix_course" value="<?php echo htmlspecialchars($row['prix_course']); ?>">
                                                <input type="hidden" name="lieu_depart" value="<?php echo htmlspecialchars($row['lieu_depart']); ?>">
                                                <input type="hidden" name="lieu_arrivee" value="<?php echo htmlspecialchars($row['lieu_arrivee']); ?>">
                                                <button type="submit" name="action" value="valider" 
                                                        class="btn btn-sm" 
                                                        style="background: rgba(40, 167, 69, 0.2); border: 1px solid rgba(40, 167, 69, 0.5); color: #4ade80; padding: 0.5rem 0.8rem; border-radius: 8px; font-size: 1.2rem; transition: all 0.2s;"
                                                        onmouseover="this.style.background='rgba(40, 167, 69, 0.4)'; this.style.transform='scale(1.1)'"
                                                        onmouseout="this.style.background='rgba(40, 167, 69, 0.2)'; this.style.transform='scale(1)'"
                                                        title="Valider">
                                                    ✅
                                                </button>
                                            </form>
                                            <form method="post" action="index.php/course/validation" style="display: inline;"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir refuser cette course ?');">
                            <input type="hidden" name="id_course_pending" value="<?php echo htmlspecialchars($row['id_course_pending']); ?>">
                                                <input type="hidden" name="id_conducteur" value="<?php echo htmlspecialchars($row['id_conducteur']); ?>">
                                                <input type="hidden" name="id_moto" value="<?php echo htmlspecialchars($row['id_moto']); ?>">
                                                <input type="hidden" name="date_course" value="<?php echo htmlspecialchars($row['date_course']); ?>">
                                                <input type="hidden" name="heure_debut" value="<?php echo htmlspecialchars($row['heure_debut']); ?>">
                                                <input type="hidden" name="heure_fin" value="<?php echo htmlspecialchars($row['heure_fin']); ?>">
                                                <input type="hidden" name="distance_km" value="<?php echo htmlspecialchars($row['distance_km']); ?>">
                                                <input type="hidden" name="prix_course" value="<?php echo htmlspecialchars($row['prix_course']); ?>">
                                                <input type="hidden" name="lieu_depart" value="<?php echo htmlspecialchars($row['lieu_depart']); ?>">
                                                <input type="hidden" name="lieu_arrivee" value="<?php echo htmlspecialchars($row['lieu_arrivee']); ?>">
                                                <button type="submit" name="action" value="refuser" 
                                                        class="btn btn-sm" 
                                                        style="background: rgba(220, 53, 69, 0.2); border: 1px solid rgba(220, 53, 69, 0.5); color: #ff6b6b; padding: 0.5rem 0.8rem; border-radius: 8px; font-size: 1.2rem; transition: all 0.2s;"
                                                        onmouseover="this.style.background='rgba(220, 53, 69, 0.4)'; this.style.transform='scale(1.1)'"
                                                        onmouseout="this.style.background='rgba(220, 53, 69, 0.2)'; this.style.transform='scale(1)'"
                                                        title="Refuser">
                                                    ❌
                                                </button>
                        </form>
                                        <?php endif; ?>
                                        <?php if ($statut === 'pending'): ?>
                                            <a href="index.php/course/modifier/<?php echo htmlspecialchars($row['id_course_pending']); ?>" 
                                               class="btn btn-sm" 
                                               style="background: rgba(255, 215, 0, 0.2); border: 1px solid rgba(255, 215, 0, 0.5); color: #ffd700; padding: 0.5rem 0.8rem; border-radius: 8px; font-size: 1.2rem; transition: all 0.2s; text-decoration: none; display: inline-block;"
                                               onmouseover="this.style.background='rgba(255, 215, 0, 0.4)'; this.style.transform='scale(1.1)'"
                                               onmouseout="this.style.background='rgba(255, 215, 0, 0.2)'; this.style.transform='scale(1)'"
                                               title="Éditer">
                                                ✏️
                                            </a>
                                        <?php endif; ?>
                    </div>
                                </td>
                            </tr>
            <?php endforeach; ?>
                    </tbody>
                </table>
        </div>
    <?php endif; ?>
</div>

<?php
include 'footer.php';
?>
