<?php

namespace app\controllers;

use flight\Engine;
use Flight;
use PDOException;

class CourseController
{
    protected $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    // ===========================
    // Formulaire principale
    // ===========================
    public function showForm()
    {
        $db = Flight::db();

        // Récupération des conducteurs
        $conducteurs = [];
        try {
            $sql = "SELECT id_conducteur, nom_conducteur, prenom_conducteur
                    FROM Conducteurs
                    ORDER BY nom_conducteur, prenom_conducteur";
            $sth = $db->prepare($sql);
            $sth->execute();
            $conducteurs = $sth->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        // Récupération des motos
        $motos = [];
        try {
            $sql = "SELECT id_moto, marque, immatriculation
                    FROM Motos
                    ORDER BY marque, immatriculation";
            $sth = $db->prepare($sql);
            $sth->execute();
            $motos = $sth->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        $this->app->render('formulaire', [
            'conducteurs' => $conducteurs,
            'motos'       => $motos,
        ]);
    }

    // ===========================
    // Modifier une course
    // ===========================
    public function showEditCourse($id)
    {
        $db = Flight::db();
        $course = null;
        $conducteurs = [];
        $motos = [];

        try {
            // Récupérer la course avec ses informations
            $sql = "SELECT cp.*, a.id_conducteur, a.id_moto,
                           c.nom_conducteur, c.prenom_conducteur,
                           m.marque, m.immatriculation
                    FROM Courses_pending cp
                    JOIN Affectation a ON cp.id_affectation = a.id_affectation
                    JOIN Conducteurs c ON a.id_conducteur = c.id_conducteur
                    JOIN Motos m ON a.id_moto = m.id_moto
                    WHERE cp.id_course_pending = :id";
            $sth = $db->prepare($sql);
            $sth->execute([':id' => $id]);
            $course = $sth->fetch();

            if (!$course) {
                Flight::halt(404, 'Course introuvable');
                return;
            }

            // Vérifier que la course est en attente
            if ($course['statut_course'] !== 'pending') {
                $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
                $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/validation';
                Flight::redirect($fullUrl);
                return;
            }

            // Récupération des conducteurs
            $sth = $db->prepare("SELECT id_conducteur, nom_conducteur, prenom_conducteur FROM Conducteurs ORDER BY nom_conducteur, prenom_conducteur");
            $sth->execute();
            $conducteurs = $sth->fetchAll();

            // Récupération des motos
            $sth = $db->prepare("SELECT id_moto, marque, immatriculation FROM Motos ORDER BY marque, immatriculation");
            $sth->execute();
            $motos = $sth->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::halt(500, 'Erreur lors de la récupération des données');
            return;
        }

        $this->app->render('modifier_formulaire', [
            'course' => $course,
            'conducteurs' => $conducteurs,
            'motos' => $motos,
        ]);
    }

    // ===========================
    // Ajouter Conducteur
    // ===========================
    public function showAddConducteur()
    {
        $this->app->render('ajouter_conducteur');
    }

    public function saveConducteur()
    {
        $db = Flight::db();

        $nom = isset($_POST['nom_conducteur']) ? trim($_POST['nom_conducteur']) : '';
        $prenom = isset($_POST['prenom_conducteur']) ? trim($_POST['prenom_conducteur']) : '';
        $pourcentage_salaire = isset($_POST['pourcentage_salaire']) ? (float) $_POST['pourcentage_salaire'] : 0;

        if ($nom === '' || $prenom === '' || $pourcentage_salaire <= 0 || $pourcentage_salaire > 100) {
            $this->showAddConducteur();
            return;
        }

        try {
            $db->beginTransaction();

            // Insérer le conducteur
            $sql = "INSERT INTO Conducteurs (nom_conducteur, prenom_conducteur)
                    VALUES (:nom, :prenom)";
            $sth = $db->prepare($sql);
            $sth->execute([
                ':nom'    => $nom,
                ':prenom' => $prenom,
            ]);
            $id_conducteur = $db->lastInsertId();

            // Insérer le pourcentage de salaire dans l'historique avec la date actuelle
            $sqlHist = "INSERT INTO Historique_Pourcentage_Salaire (id_conducteur, pourcentage_salaire, date_effet)
                        VALUES (:id_conducteur, :pourcentage, CURRENT_DATE)";
            $sthHist = $db->prepare($sqlHist);
            $sthHist->execute([
                ':id_conducteur' => $id_conducteur,
                ':pourcentage' => $pourcentage_salaire,
            ]);

            $db->commit();
            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/ajouter-conducteur?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            $db->rollBack();
            error_log($e->getMessage());
            $this->showAddConducteur();
        }
    }

    // ===========================
    // Ajouter Moto
    // ===========================
    public function showAddMoto()
    {
        $this->app->render('ajouter_moto');
    }

    public function saveMoto()
    {
        $db = Flight::db();

        $marque = isset($_POST['marque']) ? trim($_POST['marque']) : '';
        $immatriculation = isset($_POST['immatriculation']) ? trim($_POST['immatriculation']) : '';
        $conso = isset($_POST['consommation_par_km']) ? (float) $_POST['consommation_par_km'] : 0;
        $pourcentage_entretien = isset($_POST['pourcentage_entretien']) ? (float) $_POST['pourcentage_entretien'] : 0;

        if ($marque === '' || $immatriculation === '' || $conso <= 0 || $pourcentage_entretien <= 0 || $pourcentage_entretien > 100) {
            $this->showAddMoto();
            return;
        }

        try {
            $db->beginTransaction();

            // Insérer la moto
            $sql = "INSERT INTO Motos (marque, immatriculation, consommation_par_km)
                    VALUES (:marque, :immat, :conso)";
            $sth = $db->prepare($sql);
            $sth->execute([
                ':marque' => $marque,
                ':immat'  => $immatriculation,
                ':conso'  => $conso,
            ]);
            $id_moto = $db->lastInsertId();

            // Insérer le pourcentage d'entretien dans l'historique avec la date actuelle
            $sqlHist = "INSERT INTO Historique_Pourcentage_Entretien (id_moto, pourcentage_entretien, date_effet)
                        VALUES (:id_moto, :pourcentage, CURRENT_DATE)";
            $sthHist = $db->prepare($sqlHist);
            $sthHist->execute([
                ':id_moto' => $id_moto,
                ':pourcentage' => $pourcentage_entretien,
            ]);

            $db->commit();
            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/ajouter-moto?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            $db->rollBack();
            error_log($e->getMessage());
            $this->showAddMoto();
        }
    }

    // ===========================
    // Validation / refus des courses pending
    // ===========================
    public function showValidation()
    {
        $db = Flight::db();
        $pending = [];
        $conducteurs = [];
        $motos = [];

        try {
            $sql = "SELECT cp.*, a.id_conducteur, a.id_moto,
                           c.nom_conducteur, c.prenom_conducteur,
                           m.marque, m.immatriculation
                    FROM Courses_pending cp
                    JOIN Affectation a ON cp.id_affectation = a.id_affectation
                    JOIN Conducteurs c ON a.id_conducteur = c.id_conducteur
                    JOIN Motos m ON a.id_moto = m.id_moto
                    ORDER BY cp.date_course DESC, cp.id_course_pending DESC";
            $sth = $db->prepare($sql);
            $sth->execute();
            $pending = $sth->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        // listes pour modification
        try {
            $sth = $db->prepare("SELECT id_conducteur, nom_conducteur, prenom_conducteur FROM Conducteurs ORDER BY nom_conducteur, prenom_conducteur");
            $sth->execute();
            $conducteurs = $sth->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
        try {
            $sth = $db->prepare("SELECT id_moto, marque, immatriculation FROM Motos ORDER BY marque, immatriculation");
            $sth->execute();
            $motos = $sth->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        $this->app->render('validation', [
            'pending' => $pending,
            'conducteurs' => $conducteurs,
            'motos' => $motos
        ]);
    }

    public function processValidation()
    {
        $db = Flight::db();

        $id_course = isset($_POST['id_course_pending']) ? (int) $_POST['id_course_pending'] : 0;
        $action    = isset($_POST['action']) ? $_POST['action'] : '';
        $id_conducteur = isset($_POST['id_conducteur']) ? (int) $_POST['id_conducteur'] : 0;
        $id_moto       = isset($_POST['id_moto']) ? (int) $_POST['id_moto'] : 0;
        $date_course   = isset($_POST['date_course']) ? $_POST['date_course'] : '';
        $heure_debut   = isset($_POST['heure_debut']) ? $_POST['heure_debut'] : '';
        $heure_fin     = isset($_POST['heure_fin']) ? $_POST['heure_fin'] : '';
        $distance_km   = isset($_POST['distance_km']) ? (float) $_POST['distance_km'] : 0;
        $prix_course   = isset($_POST['prix_course']) ? (float) $_POST['prix_course'] : 0;
        $lieu_depart   = isset($_POST['lieu_depart']) ? trim($_POST['lieu_depart']) : '';
        $lieu_arrivee  = isset($_POST['lieu_arrivee']) ? trim($_POST['lieu_arrivee']) : '';

        if ($id_course <= 0 || ($action !== 'valider' && $action !== 'refuser' && $action !== 'modifier')) {
            $this->showValidation();
            return;
        }

        try {
            $db->beginTransaction();

            // Récupérer la course pending complète
            $sql = "SELECT cp.*, a.id_conducteur, a.id_moto
                    FROM Courses_pending cp
                    JOIN Affectation a ON cp.id_affectation = a.id_affectation
                    WHERE cp.id_course_pending = :id";
            $sth = $db->prepare($sql);
            $sth->execute([':id' => $id_course]);
            $row = $sth->fetch();

            if (!$row) {
                $db->rollBack();
                $this->showValidation();
                return;
            }

            $id_affectation = $row['id_affectation'];

            // Mettre à jour l'affectation si conducteur/moto changent
            if ($id_conducteur > 0 && $id_moto > 0) {
                $sqlUpdAff = "UPDATE Affectation
                              SET id_conducteur = :idc, id_moto = :idm
                              WHERE id_affectation = :ida";
                $sth = $db->prepare($sqlUpdAff);
                $sth->execute([
                    ':idc' => $id_conducteur,
                    ':idm' => $id_moto,
                    ':ida' => $id_affectation,
                ]);
            }

            // Mettre à jour la course pending avec les champs modifiables
            $sqlUpdCourse = "UPDATE Courses_pending
                             SET date_course = :date_course,
                                 heure_debut = :heure_debut,
                                 heure_fin = :heure_fin,
                                 distance_km = :distance_km,
                                 prix_course = :prix_course,
                                 lieu_depart = :lieu_depart,
                                 lieu_arrivee = :lieu_arrivee
                             WHERE id_course_pending = :id";
            $sth = $db->prepare($sqlUpdCourse);
            $sth->execute([
                ':date_course' => $date_course ?: $row['date_course'],
                ':heure_debut' => $heure_debut ?: $row['heure_debut'],
                ':heure_fin'   => $heure_fin ?: $row['heure_fin'],
                ':distance_km' => $distance_km > 0 ? $distance_km : $row['distance_km'],
                ':prix_course' => $prix_course > 0 ? $prix_course : $row['prix_course'],
                ':lieu_depart' => $lieu_depart !== '' ? $lieu_depart : $row['lieu_depart'],
                ':lieu_arrivee'=> $lieu_arrivee !== '' ? $lieu_arrivee : $row['lieu_arrivee'],
                ':id' => $id_course,
            ]);

            // Recharger les données mises à jour
            $sth = $db->prepare("SELECT * FROM Courses_pending WHERE id_course_pending = :id");
            $sth->execute([':id' => $id_course]);
            $row = $sth->fetch();

            if ($action === 'modifier') {
                // Juste mettre à jour les données sans changer le statut
                // Ne rien faire de plus, les données sont déjà mises à jour
            } elseif ($action === 'valider') {
                // Mettre à jour pending -> done
                $sqlUpdate = "UPDATE Courses_pending
                              SET statut_course = 'done',
                                  date_ok = CURRENT_DATE,
                                  date_refus = NULL
                              WHERE id_course_pending = :id";
                $sth = $db->prepare($sqlUpdate);
                $sth->execute([':id' => $id_course]);

                // Vérifier si la course existe déjà dans Courses_done
                $sqlCheck = "SELECT COUNT(*) as count FROM Courses_done 
                            WHERE id_affectation = :id_affectation 
                            AND date_course = :date_course 
                            AND heure_debut = :heure_debut 
                            AND heure_fin = :heure_fin";
                $sth = $db->prepare($sqlCheck);
                $sth->execute([
                    ':id_affectation' => $row['id_affectation'],
                    ':date_course'    => $row['date_course'],
                    ':heure_debut'    => $row['heure_debut'],
                    ':heure_fin'      => $row['heure_fin'],
                ]);
                $exists = $sth->fetch()['count'] > 0;

                // Insérer dans Courses_done seulement si elle n'existe pas déjà
                if (!$exists) {
                $sqlDone = "INSERT INTO Courses_done (
                                id_affectation,
                                date_course,
                                heure_debut,
                                heure_fin,
                                distance_km,
                                prix_course,
                                lieu_depart,
                                lieu_arrivee,
                                statut_course
                            ) VALUES (
                                :id_affectation,
                                :date_course,
                                :heure_debut,
                                :heure_fin,
                                :distance_km,
                                :prix_course,
                                :lieu_depart,
                                :lieu_arrivee,
                                'done'
                            )";
                $sth = $db->prepare($sqlDone);
                $sth->execute([
                    ':id_affectation' => $row['id_affectation'],
                    ':date_course'    => $row['date_course'],
                    ':heure_debut'    => $row['heure_debut'],
                    ':heure_fin'      => $row['heure_fin'],
                    ':distance_km'    => $row['distance_km'],
                    ':prix_course'    => $row['prix_course'],
                    ':lieu_depart'    => $row['lieu_depart'],
                    ':lieu_arrivee'   => $row['lieu_arrivee'],
                ]);
                }
            } else {
                // Refuser : on marque refus, sans insérer dans Courses_done
                $sqlUpdate = "UPDATE Courses_pending
                              SET statut_course = 'refused',
                                  date_ok = NULL,
                                  date_refus = CURRENT_DATE
                              WHERE id_course_pending = :id";
                $sth = $db->prepare($sqlUpdate);
                $sth->execute([':id' => $id_course]);
            }

            $db->commit();
            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/validation?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            $db->rollBack();
            error_log($e->getMessage());
            $this->showValidation();
        }
    }

    // ===========================
    // Formulaire de course (création)
    // ===========================
    public function createCourse()
    {
        $db = Flight::db();

        // Récupération des données du formulaire (syntax simple)
        $id_conducteur = isset($_POST['id_conducteur']) ? (int) $_POST['id_conducteur'] : 0;
        $id_moto       = isset($_POST['id_moto']) ? (int) $_POST['id_moto'] : 0;
        $date_course   = isset($_POST['date_course']) ? $_POST['date_course'] : '';
        $heure_debut   = isset($_POST['heure_debut']) ? $_POST['heure_debut'] : '';
        $heure_fin     = isset($_POST['heure_fin']) ? $_POST['heure_fin'] : '';
        $distance_km   = isset($_POST['distance_km']) ? (float) $_POST['distance_km'] : 0;
        $prix_course   = isset($_POST['prix_course']) ? (float) $_POST['prix_course'] : 0;
        $lieu_depart   = isset($_POST['lieu_depart']) ? trim($_POST['lieu_depart']) : '';
        $lieu_arrivee  = isset($_POST['lieu_arrivee']) ? trim($_POST['lieu_arrivee']) : '';

        if ($id_conducteur <= 0 || $id_moto <= 0 || $date_course === '' || $heure_debut === '' || $heure_fin === '' || $distance_km <= 0 || $prix_course <= 0 || $lieu_depart === '' || $lieu_arrivee === '') {
            // Si données invalides, on réaffiche le formulaire
            $this->showForm();
            return;
        }

        try {
            $db->beginTransaction();

            // Création d'une affectation simple pour cette course
            $sqlAffectation = "INSERT INTO Affectation (id_conducteur, id_moto, date_affectation)
                               VALUES (:id_conducteur, :id_moto, :date_affectation)";
            $sth = $db->prepare($sqlAffectation);
            $sth->execute([
                ':id_conducteur'   => $id_conducteur,
                ':id_moto'         => $id_moto,
                ':date_affectation'=> $date_course,
            ]);

            $id_affectation = $db->lastInsertId();

            // Insertion dans Courses_pending
            $sqlCourse = "INSERT INTO Courses_pending (
                              id_affectation,
                              date_course,
                              heure_debut,
                              heure_fin,
                              distance_km,
                              prix_course,
                              lieu_depart,
                              lieu_arrivee
                          ) VALUES (
                              :id_affectation,
                              :date_course,
                              :heure_debut,
                              :heure_fin,
                              :distance_km,
                              :prix_course,
                              :lieu_depart,
                              :lieu_arrivee
                          )";
            $sth = $db->prepare($sqlCourse);
            $sth->execute([
                ':id_affectation' => $id_affectation,
                ':date_course'    => $date_course,
                ':heure_debut'    => $heure_debut,
                ':heure_fin'      => $heure_fin,
                ':distance_km'    => $distance_km,
                ':prix_course'    => $prix_course,
                ':lieu_depart'    => $lieu_depart,
                ':lieu_arrivee'   => $lieu_arrivee,
            ]);

            $db->commit();

            // Redirection vers le formulaire avec un flag de succès
            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/nouvelle?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            $db->rollBack();
            error_log($e->getMessage());
            $this->showForm();
        }
    }

    // ===========================
    // Bilan financier
    // ===========================
    public function showBilan()
    {
        $db = Flight::db();
        $dateFiltre = isset($_GET['date']) ? $_GET['date'] : '';
        
        $bilan = [
            'total_courses' => 0,
            'courses_date' => 0,
            'recette_totale' => 0,
            'depenses_essence' => 0,
            'depenses_entretien' => 0,
            'depenses_salaire' => 0,
            'depenses_totales' => 0,
            'benefices' => 0,
            'date_filtre' => $dateFiltre,
            'avertissements' => []
        ];

        try {
            // Récupérer le prix de l'essence
            $sth = $db->prepare("SELECT prix_essence FROM Parametres LIMIT 1");
            $sth->execute();
            $parametres = $sth->fetch();
            $prix_essence = $parametres ? $parametres['prix_essence'] : 5000;

            // Nombre total de courses
            $sth = $db->prepare("SELECT COUNT(*) as total FROM Courses_done");
            $sth->execute();
            $result = $sth->fetch();
            $bilan['total_courses'] = $result['total'] ?? 0;

            // Requête de base pour les courses avec leurs informations
            $sqlBase = "SELECT cd.*, a.id_conducteur, a.id_moto, a.date_affectation,
                               m.consommation_par_km
                        FROM Courses_done cd
                        JOIN Affectation a ON cd.id_affectation = a.id_affectation
                        JOIN Motos m ON a.id_moto = m.id_moto";
            
            $params = [];
            if ($dateFiltre) {
                $sqlBase .= " WHERE cd.date_course = :date_filtre";
                $params[':date_filtre'] = $dateFiltre;
            }

            $sth = $db->prepare($sqlBase);
            $sth->execute($params);
            $courses = $sth->fetchAll();

            // Nombre de courses pour la date donnée
            if ($dateFiltre) {
                $bilan['courses_date'] = count($courses);
            } else {
                $bilan['courses_date'] = $bilan['total_courses'];
            }

            // Calculer recette, dépenses pour chaque course
            foreach ($courses as $course) {
                $prix_course = (float)$course['prix_course'];
                $distance_km = (float)$course['distance_km'];
                $consommation = (float)$course['consommation_par_km'];
                $date_course = $course['date_course'];
                $id_moto = (int)$course['id_moto'];
                $id_conducteur = (int)$course['id_conducteur'];

                // Recette
                $bilan['recette_totale'] += $prix_course;

                // Dépenses essence
                $essence_litres = $distance_km * $consommation;
                $cout_essence = $essence_litres * $prix_essence;
                $bilan['depenses_essence'] += $cout_essence;

                // Récupérer le pourcentage d'entretien actif pour cette moto
                // Utiliser la valeur la plus récente avec date_effet <= date_course
                // Si plusieurs entrées ont la même date, prendre la plus récente (par id ou timestamp)
                $sqlEntretien = "SELECT pourcentage_entretien 
                                FROM Historique_Pourcentage_Entretien 
                                WHERE id_moto = :id_moto 
                                AND date_effet <= :date_course 
                                ORDER BY date_effet DESC, id_historique_entretien DESC 
                                LIMIT 1";
                $sthEntretien = $db->prepare($sqlEntretien);
                $sthEntretien->execute([
                    ':id_moto' => $id_moto,
                    ':date_course' => $date_course
                ]);
                $entretien = $sthEntretien->fetch();
                
                // Si aucun pourcentage trouvé avec la condition de date, prendre le plus récent disponible
                if (!$entretien || $entretien['pourcentage_entretien'] === null) {
                    $sqlEntretienFallback = "SELECT pourcentage_entretien 
                                            FROM Historique_Pourcentage_Entretien 
                                            WHERE id_moto = :id_moto 
                                            ORDER BY date_effet DESC, id_historique_entretien DESC 
                                            LIMIT 1";
                    $sthEntretienFallback = $db->prepare($sqlEntretienFallback);
                    $sthEntretienFallback->execute([':id_moto' => $id_moto]);
                    $entretien = $sthEntretienFallback->fetch();
                }
                
                $pourcentage_entretien = ($entretien && isset($entretien['pourcentage_entretien'])) ? (float)$entretien['pourcentage_entretien'] : 0;
                if ($pourcentage_entretien == 0) {
                    $bilan['avertissements'][] = "Aucun pourcentage d'entretien trouvé pour la moto ID $id_moto (course #{$course['id_course_done']})";
                }
                $cout_entretien = $prix_course * ($pourcentage_entretien / 100);
                $bilan['depenses_entretien'] += $cout_entretien;

                // Récupérer le pourcentage de salaire actif pour ce conducteur
                // Utiliser la valeur la plus récente avec date_effet <= date_course
                // Si plusieurs entrées ont la même date, prendre la plus récente (par id ou timestamp)
                $sqlSalaire = "SELECT pourcentage_salaire 
                              FROM Historique_Pourcentage_Salaire 
                              WHERE id_conducteur = :id_conducteur 
                              AND date_effet <= :date_course 
                              ORDER BY date_effet DESC, id_historique_salaire DESC 
                              LIMIT 1";
                $sthSalaire = $db->prepare($sqlSalaire);
                $sthSalaire->execute([
                    ':id_conducteur' => $id_conducteur,
                    ':date_course' => $date_course
                ]);
                $salaire = $sthSalaire->fetch();
                
                // Si aucun pourcentage trouvé avec la condition de date, prendre le plus récent disponible
                if (!$salaire || $salaire['pourcentage_salaire'] === null) {
                    $sqlSalaireFallback = "SELECT pourcentage_salaire 
                                          FROM Historique_Pourcentage_Salaire 
                                          WHERE id_conducteur = :id_conducteur 
                                          ORDER BY date_effet DESC, id_historique_salaire DESC 
                                          LIMIT 1";
                    $sthSalaireFallback = $db->prepare($sqlSalaireFallback);
                    $sthSalaireFallback->execute([':id_conducteur' => $id_conducteur]);
                    $salaire = $sthSalaireFallback->fetch();
                }
                
                $pourcentage_salaire = ($salaire && isset($salaire['pourcentage_salaire'])) ? (float)$salaire['pourcentage_salaire'] : 0;
                if ($pourcentage_salaire == 0) {
                    $bilan['avertissements'][] = "Aucun pourcentage de salaire trouvé pour le conducteur ID $id_conducteur (course #{$course['id_course_done']})";
                }
                $cout_salaire = $prix_course * ($pourcentage_salaire / 100);
                $bilan['depenses_salaire'] += $cout_salaire;
            }

            // Calculer les totaux
            $bilan['depenses_totales'] = $bilan['depenses_essence'] + $bilan['depenses_entretien'] + $bilan['depenses_salaire'];
            $bilan['benefices'] = $bilan['recette_totale'] - $bilan['depenses_totales'];

        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        $this->app->render('bilan', ['bilan' => $bilan]);
    }

    // ===========================
    // Bilan par conducteur
    // ===========================
    public function showBilanConducteur()
    {
        $db = Flight::db();
        $bilans_conducteurs = [];

        try {
            // Récupérer tous les conducteurs
            $sth = $db->prepare("SELECT id_conducteur, nom_conducteur, prenom_conducteur FROM Conducteurs ORDER BY nom_conducteur, prenom_conducteur");
            $sth->execute();
            $conducteurs = $sth->fetchAll();

            // Récupérer le prix de l'essence
            $sth = $db->prepare("SELECT prix_essence FROM Parametres LIMIT 1");
            $sth->execute();
            $parametres = $sth->fetch();
            $prix_essence = $parametres ? $parametres['prix_essence'] : 5000;

            foreach ($conducteurs as $conducteur) {
                $id_conducteur = (int)$conducteur['id_conducteur'];
                
                // Récupérer toutes les courses validées de ce conducteur
                $sql = "SELECT cd.*, a.id_moto, m.consommation_par_km
                        FROM Courses_done cd
                        JOIN Affectation a ON cd.id_affectation = a.id_affectation
                        JOIN Motos m ON a.id_moto = m.id_moto
                        WHERE a.id_conducteur = :id_conducteur";
                $sth = $db->prepare($sql);
                $sth->execute([':id_conducteur' => $id_conducteur]);
                $courses = $sth->fetchAll();

                $bilan_conducteur = [
                    'id_conducteur' => $id_conducteur,
                    'nom' => $conducteur['nom_conducteur'],
                    'prenom' => $conducteur['prenom_conducteur'],
                    'total_courses' => count($courses),
                    'recette_totale' => 0,
                    'depenses_essence' => 0,
                    'depenses_entretien' => 0,
                    'depenses_salaire' => 0,
                    'depenses_totales' => 0,
                    'benefices' => 0
                ];

                foreach ($courses as $course) {
                    $prix_course = (float)$course['prix_course'];
                    $distance_km = (float)$course['distance_km'];
                    $consommation = (float)$course['consommation_par_km'];
                    $date_course = $course['date_course'];
                    $id_moto = (int)$course['id_moto'];

                    // Recette
                    $bilan_conducteur['recette_totale'] += $prix_course;

                    // Dépenses essence
                    $essence_litres = $distance_km * $consommation;
                    $cout_essence = $essence_litres * $prix_essence;
                    $bilan_conducteur['depenses_essence'] += $cout_essence;

                    // Pourcentage entretien - utiliser la valeur la plus récente
                    $sqlEntretien = "SELECT pourcentage_entretien 
                                    FROM Historique_Pourcentage_Entretien 
                                    WHERE id_moto = :id_moto 
                                    AND date_effet <= :date_course 
                                    ORDER BY date_effet DESC, id_historique_entretien DESC 
                                    LIMIT 1";
                    $sthEntretien = $db->prepare($sqlEntretien);
                    $sthEntretien->execute([
                        ':id_moto' => $id_moto,
                        ':date_course' => $date_course
                    ]);
                    $entretien = $sthEntretien->fetch();
                    if (!$entretien || $entretien['pourcentage_entretien'] === null) {
                        $sqlEntretienFallback = "SELECT pourcentage_entretien 
                                                FROM Historique_Pourcentage_Entretien 
                                                WHERE id_moto = :id_moto 
                                                ORDER BY date_effet DESC, id_historique_entretien DESC 
                                                LIMIT 1";
                        $sthEntretienFallback = $db->prepare($sqlEntretienFallback);
                        $sthEntretienFallback->execute([':id_moto' => $id_moto]);
                        $entretien = $sthEntretienFallback->fetch();
                    }
                    $pourcentage_entretien = ($entretien && isset($entretien['pourcentage_entretien'])) ? (float)$entretien['pourcentage_entretien'] : 0;
                    $cout_entretien = $prix_course * ($pourcentage_entretien / 100);
                    $bilan_conducteur['depenses_entretien'] += $cout_entretien;

                    // Pourcentage salaire - utiliser la valeur la plus récente
                    $sqlSalaire = "SELECT pourcentage_salaire 
                                  FROM Historique_Pourcentage_Salaire 
                                  WHERE id_conducteur = :id_conducteur 
                                  AND date_effet <= :date_course 
                                  ORDER BY date_effet DESC, id_historique_salaire DESC 
                                  LIMIT 1";
                    $sthSalaire = $db->prepare($sqlSalaire);
                    $sthSalaire->execute([
                        ':id_conducteur' => $id_conducteur,
                        ':date_course' => $date_course
                    ]);
                    $salaire = $sthSalaire->fetch();
                    if (!$salaire || $salaire['pourcentage_salaire'] === null) {
                        $sqlSalaireFallback = "SELECT pourcentage_salaire 
                                              FROM Historique_Pourcentage_Salaire 
                                              WHERE id_conducteur = :id_conducteur 
                                              ORDER BY date_effet DESC, id_historique_salaire DESC 
                                              LIMIT 1";
                        $sthSalaireFallback = $db->prepare($sqlSalaireFallback);
                        $sthSalaireFallback->execute([':id_conducteur' => $id_conducteur]);
                        $salaire = $sthSalaireFallback->fetch();
                    }
                    $pourcentage_salaire = ($salaire && isset($salaire['pourcentage_salaire'])) ? (float)$salaire['pourcentage_salaire'] : 0;
                    $cout_salaire = $prix_course * ($pourcentage_salaire / 100);
                    $bilan_conducteur['depenses_salaire'] += $cout_salaire;
                }

                // Calculer les totaux
                $bilan_conducteur['depenses_totales'] = $bilan_conducteur['depenses_essence'] + $bilan_conducteur['depenses_entretien'] + $bilan_conducteur['depenses_salaire'];
                $bilan_conducteur['benefices'] = $bilan_conducteur['recette_totale'] - $bilan_conducteur['depenses_totales'];

                $bilans_conducteurs[] = $bilan_conducteur;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        $this->app->render('bilan_conducteur', ['bilans_conducteurs' => $bilans_conducteurs]);
    }

    // ===========================
    // Paramètres
    // ===========================
    public function showParametres()
    {
        $db = Flight::db();
        $parametres = [
            'prix_essence' => 5000,
            'conducteurs' => [],
            'motos' => []
        ];

        try {
            // Récupérer le prix de l'essence
            $sth = $db->prepare("SELECT prix_essence FROM Parametres LIMIT 1");
            $sth->execute();
            $result = $sth->fetch();
            if ($result) {
                $parametres['prix_essence'] = (float)$result['prix_essence'];
            }

            // Récupérer tous les conducteurs avec leur pourcentage actuel (le plus récent)
            $sql = "SELECT c.id_conducteur, c.nom_conducteur, c.prenom_conducteur,
                           (SELECT pourcentage_salaire 
                            FROM Historique_Pourcentage_Salaire 
                            WHERE id_conducteur = c.id_conducteur 
                            ORDER BY date_effet DESC, id_historique_salaire DESC 
                            LIMIT 1) as pourcentage_salaire
                    FROM Conducteurs c
                    ORDER BY c.nom_conducteur, c.prenom_conducteur";
            $sth = $db->prepare($sql);
            $sth->execute();
            $parametres['conducteurs'] = $sth->fetchAll();

            // Récupérer toutes les motos avec leur pourcentage d'entretien et consommation actuels (le plus récent)
            $sql = "SELECT m.id_moto, m.marque, m.immatriculation, m.consommation_par_km,
                           (SELECT pourcentage_entretien 
                            FROM Historique_Pourcentage_Entretien 
                            WHERE id_moto = m.id_moto 
                            ORDER BY date_effet DESC, id_historique_entretien DESC 
                            LIMIT 1) as pourcentage_entretien
                    FROM Motos m
                    ORDER BY m.marque, m.immatriculation";
            $sth = $db->prepare($sql);
            $sth->execute();
            $parametres['motos'] = $sth->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }

        $this->app->render('parametres', ['parametres' => $parametres]);
    }

    public function updatePrixEssence()
    {
        $db = Flight::db();
        $prix_essence = isset($_POST['prix_essence']) ? (float) $_POST['prix_essence'] : 0;

        if ($prix_essence <= 0) {
            $this->showParametres();
            return;
        }

        try {
            // Mettre à jour le prix de l'essence (il n'y a qu'une seule ligne dans Parametres)
            $sql = "UPDATE Parametres SET prix_essence = :prix";
            $sth = $db->prepare($sql);
            $sth->execute([':prix' => $prix_essence]);

            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/parametres?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->showParametres();
        }
    }

    public function updatePourcentageSalaire()
    {
        $db = Flight::db();
        $id_conducteur = isset($_POST['id_conducteur']) ? (int) $_POST['id_conducteur'] : 0;
        $pourcentage = isset($_POST['pourcentage_salaire']) ? (float) $_POST['pourcentage_salaire'] : 0;

        if ($id_conducteur <= 0 || $pourcentage <= 0 || $pourcentage > 100) {
            $this->showParametres();
            return;
        }

        try {
            // Insérer un nouveau pourcentage dans l'historique avec la date actuelle
            $sql = "INSERT INTO Historique_Pourcentage_Salaire (id_conducteur, pourcentage_salaire, date_effet)
                    VALUES (:id_conducteur, :pourcentage, CURRENT_DATE)";
            $sth = $db->prepare($sql);
            $sth->execute([
                ':id_conducteur' => $id_conducteur,
                ':pourcentage' => $pourcentage
            ]);

            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/parametres?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->showParametres();
        }
    }

    public function updatePourcentageEntretien()
    {
        $db = Flight::db();
        $id_moto = isset($_POST['id_moto']) ? (int) $_POST['id_moto'] : 0;
        $pourcentage = isset($_POST['pourcentage_entretien']) ? (float) $_POST['pourcentage_entretien'] : 0;

        if ($id_moto <= 0 || $pourcentage <= 0 || $pourcentage > 100) {
            $this->showParametres();
            return;
        }

        try {
            // Insérer un nouveau pourcentage dans l'historique avec la date actuelle
            $sql = "INSERT INTO Historique_Pourcentage_Entretien (id_moto, pourcentage_entretien, date_effet)
                    VALUES (:id_moto, :pourcentage, CURRENT_DATE)";
            $sth = $db->prepare($sql);
            $sth->execute([
                ':id_moto' => $id_moto,
                ':pourcentage' => $pourcentage
            ]);

            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/parametres?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->showParametres();
        }
    }

    public function updateConsommationMoto()
    {
        $db = Flight::db();
        $id_moto = isset($_POST['id_moto']) ? (int) $_POST['id_moto'] : 0;
        $consommation = isset($_POST['consommation_par_km']) ? (float) $_POST['consommation_par_km'] : 0;

        if ($id_moto <= 0 || $consommation <= 0) {
            $this->showParametres();
            return;
        }

        try {
            // Mettre à jour la consommation dans la table Motos
            $sql = "UPDATE Motos SET consommation_par_km = :consommation WHERE id_moto = :id_moto";
            $sth = $db->prepare($sql);
            $sth->execute([
                ':id_moto' => $id_moto,
                ':consommation' => $consommation
            ]);

            $baseUrl = rtrim(Flight::get('flight.base_url') ?: Flight::request()->base, '/');
            $fullUrl = Flight::request()->scheme . '://' . Flight::request()->host . $baseUrl . '/index.php/course/parametres?success=1';
            Flight::redirect($fullUrl);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->showParametres();
        }
    }
}


