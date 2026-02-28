CREATE DATABASE TaxiMoto;
USE TaxiMoto;

-- Conducteurs
CREATE TABLE Conducteurs (
    id_conducteur INT AUTO_INCREMENT PRIMARY KEY,
    nom_conducteur VARCHAR(255) NOT NULL,
    prenom_conducteur VARCHAR(255) NOT NULL
);

-- Motos
CREATE TABLE Motos (
    id_moto INT AUTO_INCREMENT PRIMARY KEY,
    marque VARCHAR(255) NOT NULL,
    immatriculation VARCHAR(50) NOT NULL,
    consommation_par_km FLOAT NOT NULL
);

-- Paramètres globaux
CREATE TABLE Parametres (
    prix_essence FLOAT NOT NULL
);

-- Historique des pourcentages de salaire par conducteur
CREATE TABLE Historique_Pourcentage_Salaire (
    id_historique_salaire INT AUTO_INCREMENT PRIMARY KEY,
    id_conducteur INT NOT NULL,
    pourcentage_salaire FLOAT NOT NULL,
    date_effet DATE NOT NULL,
    FOREIGN KEY (id_conducteur) REFERENCES Conducteurs(id_conducteur)
);

-- Historique des pourcentages d'entretien par moto
CREATE TABLE Historique_Pourcentage_Entretien (
    id_historique_entretien INT AUTO_INCREMENT PRIMARY KEY,
    id_moto INT NOT NULL,
    pourcentage_entretien FLOAT NOT NULL,
    date_effet DATE NOT NULL,
    FOREIGN KEY (id_moto) REFERENCES Motos(id_moto)
);

-- Affectation
CREATE TABLE Affectation (
    id_affectation INT AUTO_INCREMENT PRIMARY KEY,
    id_conducteur INT NOT NULL,
    id_moto INT NOT NULL,
    date_affectation DATE NOT NULL,
    FOREIGN KEY (id_conducteur) REFERENCES Conducteurs(id_conducteur),
    FOREIGN KEY (id_moto) REFERENCES Motos(id_moto)
);

-- Courses temporaires
CREATE TABLE Courses_pending (
    id_course_pending INT AUTO_INCREMENT PRIMARY KEY,
    id_affectation INT NOT NULL,
    date_course DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    distance_km FLOAT NOT NULL,
    prix_course FLOAT NOT NULL,
    lieu_depart VARCHAR(255) NOT NULL,
    lieu_arrivee VARCHAR(255) NOT NULL,
    statut_course VARCHAR(50) DEFAULT 'pending',
    date_ok DATE NULL,
    date_refus DATE NULL,
    FOREIGN KEY (id_affectation) REFERENCES Affectation(id_affectation)
);

-- Courses définitives
CREATE TABLE Courses_done (
    id_course_done INT AUTO_INCREMENT PRIMARY KEY,
    id_affectation INT NOT NULL,
    date_course DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    distance_km FLOAT NOT NULL,
    prix_course FLOAT NOT NULL,
    lieu_depart VARCHAR(255) NOT NULL,
    lieu_arrivee VARCHAR(255) NOT NULL,
    statut_course VARCHAR(50) DEFAULT 'done',
    FOREIGN KEY (id_affectation) REFERENCES Affectation(id_affectation)
);

-- Données d'exemple pour les conducteurs
INSERT INTO Conducteurs (nom_conducteur, prenom_conducteur) VALUES
('Rakoto', 'Jean'),
('Randria', 'Paul'),
('Rasoanaivo', 'Luc');

-- Données d'exemple pour les motos
INSERT INTO Motos (marque, immatriculation, consommation_par_km) VALUES
('Bajaj', 'AB-1234', 0.035),
('TVS', 'CD-5678', 0.032),
('Boxer', 'EF-9012', 0.038);

-- Prix de l\'essence (Ariary par litre)
INSERT INTO Parametres (prix_essence) VALUES (5000);

-- Pourcentages de salaire pour les conducteurs (date d'effet = date actuelle)
INSERT INTO Historique_Pourcentage_Salaire (id_conducteur, pourcentage_salaire, date_effet) VALUES
(1, 30.00, CURRENT_DATE),
(2, 25.00, CURRENT_DATE),
(3, 28.00, CURRENT_DATE);

-- Pourcentages d'entretien pour les motos (date d'effet = date actuelle)
INSERT INTO Historique_Pourcentage_Entretien (id_moto, pourcentage_entretien, date_effet) VALUES
(1, 10.00, CURRENT_DATE),
(2, 8.00, CURRENT_DATE),
(3, 12.00, CURRENT_DATE);

