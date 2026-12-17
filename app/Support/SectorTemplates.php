<?php

namespace App\Support;

/**
 * Détermine, pour un secteur d'activité donné, quels champs supplémentaires
 * afficher dans le formulaire de publication de service.
 *
 * Chaque secteur dispose de son propre jeu de champs, adapté à la nature
 * réelle de son activité.
 *
 * Définition d'un champ : clé => [label, type, placeholder?, options?]
 * Types possibles : text, number, select.
 */
class SectorTemplates
{
    /**
     * Définition des champs par secteur exact.
     */
    protected static array $templates = [

        // ===================== INTERVENTION / ARTISANAT DU BÂTIMENT =====================

        'Plomberie' => [
            'type_intervention' => ['label' => "Type d'intervention", 'type' => 'select', 'options' => ['Dépannage d’urgence', 'Installation sanitaire', 'Rénovation tuyauterie', 'Débouchage & Curage', 'Entretien']],
            'materiaux' => ['label' => 'Matériaux utilisés', 'type' => 'text', 'placeholder' => 'Ex: Cuivre, PVC, PER, Multicouche...'],
            'delai' => ['label' => "Délai d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Sous 2h ou 24h'],
            'urgence' => ['label' => 'Intervention en urgence 24/7', 'type' => 'select', 'options' => ['Oui', 'Non']],
            'garantie' => ['label' => 'Garantie proposée', 'type' => 'text', 'placeholder' => 'Ex: 6 mois à 1 an'],
            'zone_intervention' => ['label' => "Zone d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Dakar et banlieue'],
        ],

        'Électricité' => [
            'type_installation' => ['label' => "Type d'installation", 'type' => 'select', 'options' => ['Domestique / Résidentiel', 'Tertiaire & Commercial', 'Industrielle', 'Solaire / Photovoltaïque']],
            'puissance' => ['label' => 'Puissance / Capacité', 'type' => 'text', 'placeholder' => 'Ex: 220V monophasé, 380V triphasé, 5kWc...'],
            'delai' => ['label' => "Délai d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Sous 24h'],
            'garantie' => ['label' => 'Garantie proposée', 'type' => 'text', 'placeholder' => 'Ex: 1 an'],
            'intervention_domicile' => ['label' => 'Déplacement sur site', 'type' => 'select', 'options' => ['Oui', 'Non']],
            'zone_intervention' => ['label' => "Zone d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Région de Dakar, Thiès'],
        ],

        'Menuiserie' => [
            'type_realisation' => ['label' => 'Type de réalisation', 'type' => 'select', 'options' => ['Mobilier sur-mesure', 'Portes & Fenêtres', 'Cuisine & Placards', 'Agencement magasin', 'Réparation']],
            'materiau' => ['label' => 'Matériau principal', 'type' => 'select', 'options' => ['Bois massif', 'Aluminium', 'PVC', 'Métal / Fer forgé', 'Mélaminé / MDF']],
            'dimensions' => ['label' => 'Dimensions indicatives', 'type' => 'text', 'placeholder' => 'Ex: Selon plan ou 2m x 1,5m'],
            'finition' => ['label' => 'Finition & Traitement', 'type' => 'text', 'placeholder' => 'Ex: Vernis, laque, peinture thermo-laquée...'],
            'delai' => ['label' => 'Délai de fabrication', 'type' => 'text', 'placeholder' => 'Ex: 1 à 2 semaines'],
        ],

        'Peinture' => [
            'type_surface' => ['label' => 'Type de surface', 'type' => 'select', 'options' => ['Intérieur', 'Extérieur / Façade', 'Intérieur & Extérieur', 'Toiture']],
            'surface' => ['label' => 'Surface approximative (m²)', 'type' => 'number', 'placeholder' => 'Ex: 100'],
            'type_peinture' => ['label' => 'Type de peinture', 'type' => 'text', 'placeholder' => 'Ex: Acrylique, glycéro, satinée, crépis décoratif...'],
            'delai' => ['label' => 'Délai estimé de réalisation', 'type' => 'text', 'placeholder' => 'Ex: 3 à 5 jours'],
            'garantie' => ['label' => 'Garantie proposée', 'type' => 'text', 'placeholder' => 'Ex: 1 an'],
        ],

        'Maçonnerie' => [
            'type_travaux' => ['label' => 'Type de travaux', 'type' => 'select', 'options' => ['Construction neuve', 'Gros œuvre', 'Rénovation & Agrandissement', 'Clôture & Mur', 'Dallage']],
            'surface' => ['label' => 'Surface de plancher (m²)', 'type' => 'number', 'placeholder' => 'Ex: 150'],
            'materiaux' => ['label' => 'Matériaux prévus', 'type' => 'text', 'placeholder' => 'Ex: Briques de ciment, béton armé, hourdis...'],
            'duree_estimee' => ['label' => 'Durée estimée des travaux', 'type' => 'text', 'placeholder' => 'Ex: 1 à 3 mois'],
            'devis_demande' => ['label' => 'Devis gratuit sur site', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        'Carrelage' => [
            'type_pose' => ['label' => 'Type de pose', 'type' => 'select', 'options' => ['Sol intérieur', 'Faïence murale / Cuisine / SDB', 'Terrasse extérieure', 'Piscine']],
            'surface' => ['label' => 'Surface totale (m²)', 'type' => 'number', 'placeholder' => 'Ex: 75'],
            'type_materiau' => ['label' => 'Type de revêtement', 'type' => 'text', 'placeholder' => 'Ex: Grès cérame, marbre, travertin, mosaïque...'],
            'delai' => ['label' => 'Délai prévisionnel', 'type' => 'text', 'placeholder' => 'Ex: 4 à 6 jours'],
        ],

        'Serrurerie' => [
            'type_intervention' => ['label' => "Type d'intervention", 'type' => 'select', 'options' => ['Ouverture de porte bloquée', 'Remplacement de serrure / cylindre', 'Blindage & Sécurisation', 'Installation coffre-fort']],
            'urgence' => ['label' => 'Intervention d’urgence 24/7', 'type' => 'select', 'options' => ['Oui', 'Non']],
            'delai' => ['label' => "Délai moyen d'arrivée", 'type' => 'text', 'placeholder' => 'Ex: 30 minutes'],
            'zone_intervention' => ['label' => "Zone d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Dakar et environs'],
        ],

        'Vitrerie' => [
            'type_intervention' => ['label' => "Type d'intervention", 'type' => 'select', 'options' => ['Remplacement vitre cassée', 'Pose double vitrage', 'Cloison vitrée & Miroir', 'Vitrine de magasin']],
            'type_vitrage' => ['label' => 'Type de verre', 'type' => 'text', 'placeholder' => 'Ex: Verre trempé, feuilleté sécurit, miroir...'],
            'delai' => ['label' => "Délai d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Sous 24 à 48h'],
            'garantie' => ['label' => 'Garantie casse/pose', 'type' => 'text', 'placeholder' => 'Ex: 1 an'],
        ],

        'Climatisation' => [
            'type_installation' => ['label' => "Type d'appareil", 'type' => 'select', 'options' => ['Split mural', 'Cassette encastrée', 'Armoire de climatisation', 'Système centralisé']],
            'puissance' => ['label' => 'Puissance frigorifique (BTU / CV)', 'type' => 'text', 'placeholder' => 'Ex: 9000, 12000, 18000, 24000 BTU'],
            'maintenance_incluse' => ['label' => 'Entretien / Nettoyage inclus', 'type' => 'select', 'options' => ['Oui', 'Non']],
            'garantie' => ['label' => 'Garantie matériel & pose', 'type' => 'text', 'placeholder' => 'Ex: 1 an compresseur'],
            'delai' => ['label' => "Délai d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Sous 24h'],
        ],

        'Chauffage' => [
            'type_installation' => ['label' => "Type d'installation", 'type' => 'select', 'options' => ['Chauffe-eau solaire', 'Chauffe-eau électrique', 'Chaudière / Radiateur']],
            'capacite' => ['label' => 'Capacité (Litres)', 'type' => 'text', 'placeholder' => 'Ex: 100L, 200L, 300L'],
            'delai' => ['label' => "Délai d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Sous 48h'],
            'garantie' => ['label' => 'Garantie', 'type' => 'text', 'placeholder' => 'Ex: 2 ans'],
        ],

        'Bâtiment et Travaux Publics (BTP)' => [
            'type_travaux' => ['label' => 'Type de travaux', 'type' => 'select', 'options' => ['Gros œuvre & Génie civil', 'Second œuvre', 'Voirie & Réseaux Divers (VRD)', 'Terrassement & Démolition']],
            'surface' => ['label' => 'Surface du chantier (m²)', 'type' => 'number', 'placeholder' => 'Ex: 500'],
            'duree_estimee' => ['label' => 'Durée estimée', 'type' => 'text', 'placeholder' => 'Ex: 6 mois'],
            'devis_demande' => ['label' => 'Étude de faisabilité & Devis', 'type' => 'select', 'options' => ['Oui', 'Non']],
            'zone_intervention' => ['label' => "Zone géographique couverte", 'type' => 'text', 'placeholder' => 'Ex: Tout le Sénégal'],
        ],

        'Maintenance et Réparation' => [
            'type_equipement' => ['label' => "Type d'équipements pris en charge", 'type' => 'text', 'placeholder' => 'Ex: Électroménager, groupes électrogènes, matériel pro...'],
            'delai' => ['label' => "Délai d'intervention", 'type' => 'text', 'placeholder' => 'Ex: 24h à 48h'],
            'garantie' => ['label' => 'Garantie pièces & main d’œuvre', 'type' => 'text', 'placeholder' => 'Ex: 3 mois'],
            'intervention_domicile' => ['label' => 'Intervention sur place / à domicile', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        // ===================== AUTOMOBILE / LOGISTIQUE =====================

        'Automobile (Vente et Location)' => [
            'type_vehicule' => ['label' => 'Type de véhicule', 'type' => 'select', 'options' => ['Berline', 'SUV / 4x4', 'Utilitaire / Pick-up', 'Bus / Minibus', 'Moto / Scooter']],
            'marque' => ['label' => 'Marques / Modèles concernés', 'type' => 'text', 'placeholder' => 'Ex: Toyota, Peugeot, Renault, Hyundai...'],
            'transmission' => ['label' => 'Transmission', 'type' => 'select', 'options' => ['Automatique', 'Manuelle', 'Les deux']],
            'avec_chauffeur' => ['label' => 'Option avec chauffeur disponible', 'type' => 'select', 'options' => ['Oui', 'Non', 'Sur demande']],
            'delai' => ['label' => 'Disponibilité', 'type' => 'text', 'placeholder' => 'Ex: Immédiate ou réservation 24h avant'],
        ],

        'Logistique et Transport' => [
            'type_transport' => ['label' => 'Type de transport', 'type' => 'select', 'options' => ['Fret & Marchandises', 'Déménagement particulier/pro', 'Transport de personnes', 'Messagerie express']],
            'capacite' => ['label' => 'Capacité de chargement / places', 'type' => 'text', 'placeholder' => 'Ex: 3,5 tonnes, conteneur 20/40 pieds, 15 places...'],
            'zone_desservie' => ['label' => 'Zone desservie', 'type' => 'text', 'placeholder' => 'Ex: Dakar, National (régions), Sous-région'],
            'delai_livraison' => ['label' => 'Délai moyen de livraison', 'type' => 'text', 'placeholder' => 'Ex: Même jour ou 24-48h'],
            'assurance_incluse' => ['label' => 'Assurance marchandise incluse', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        // ===================== TECH / INFORMATIQUE =====================

        'Informatique' => [
            'type_prestation' => ['label' => 'Type de prestation', 'type' => 'select', 'options' => ['Développement web & mobile', 'Maintenance & Dépannage PC', 'Installation réseaux & câblage', 'Sécurité informatique & Sauvegarde', 'Vente de matériel']],
            'technologies' => ['label' => 'Technologies / Outils utilisés', 'type' => 'text', 'placeholder' => 'Ex: Laravel, React, Windows Server, Cisco...'],
            'nombre_postes' => ['label' => 'Nombre de postes / serveurs', 'type' => 'number', 'placeholder' => 'Ex: 10'],
            'delai' => ['label' => 'Délai d’exécution estimé', 'type' => 'text', 'placeholder' => 'Ex: 3 jours à 2 semaines'],
            'support_inclus' => ['label' => 'Support / Maintenance après-vente', 'type' => 'select', 'options' => ['Oui (30 jours)', 'Oui (3 mois)', 'Sur contrat', 'Non']],
        ],

        'Services informatiques' => [
            'type_prestation' => ['label' => 'Type de prestation', 'type' => 'select', 'options' => ['Développement web & mobile', 'Maintenance & Dépannage PC', 'Installation réseaux & câblage', 'Sécurité informatique & Sauvegarde', 'Vente de matériel']],
            'technologies' => ['label' => 'Technologies / Outils utilisés', 'type' => 'text', 'placeholder' => 'Ex: Laravel, React, Windows Server, Cisco...'],
            'nombre_postes' => ['label' => 'Nombre de postes / serveurs', 'type' => 'number', 'placeholder' => 'Ex: 10'],
            'delai' => ['label' => 'Délai d’exécution estimé', 'type' => 'text', 'placeholder' => 'Ex: 3 jours à 2 semaines'],
            'support_inclus' => ['label' => 'Support / Maintenance après-vente', 'type' => 'select', 'options' => ['Oui (30 jours)', 'Oui (3 mois)', 'Sur contrat', 'Non']],
        ],

        // ===================== IMMOBILIER =====================

        'Immobilier' => [
            'type_bien' => ['label' => 'Type de bien', 'type' => 'select', 'options' => ['Appartement', 'Villa / Maison', 'Terrain à bâtir', 'Bureau / Local commercial', 'Immeuble']],
            'type_transaction' => ['label' => 'Type d’opération', 'type' => 'select', 'options' => ['Vente', 'Location longue durée', 'Location saisonnière', 'Gestion locative & Syndic']],
            'localisation' => ['label' => 'Emplacement / Quartier', 'type' => 'text', 'placeholder' => 'Ex: Almadies, Mermoz, Plateau...'],
            'superficie' => ['label' => 'Superficie (m²)', 'type' => 'number', 'placeholder' => 'Ex: 150'],
            'nombre_pieces' => ['label' => 'Nombre de pièces / chambres', 'type' => 'number', 'placeholder' => 'Ex: 4'],
        ],

        // ===================== AGRICULTURE / ÉLEVAGE / PÊCHE =====================

        'Agro-pastoral' => [
            'type_produit' => ['label' => 'Type de production', 'type' => 'text', 'placeholder' => 'Ex: Maraîchage, céréales, fruits, semences...'],
            'quantite_disponible' => ['label' => 'Quantité disponible / Capacité', 'type' => 'text', 'placeholder' => 'Ex: 500 kg, 2 tonnes, sur récolte...'],
            'zone_livraison' => ['label' => 'Zone de distribution', 'type' => 'text', 'placeholder' => 'Ex: Dakar, Thiès, Marché national'],
            'saisonnalite' => ['label' => 'Période de disponibilité', 'type' => 'text', 'placeholder' => 'Ex: Toute l’année, Saison des pluies...'],
        ],

        'Élevage' => [
            'type_animaux' => ['label' => 'Type d’animaux / Produits', 'type' => 'text', 'placeholder' => 'Ex: Moutons Ladoum/Touabir, bœufs, volailles, œufs, lait...'],
            'quantite_disponible' => ['label' => 'Quantité disponible', 'type' => 'text', 'placeholder' => 'Ex: 50 têtes, 200 plateaux/semaine...'],
            'zone_livraison' => ['label' => 'Zone de livraison', 'type' => 'text', 'placeholder' => 'Ex: Dakar et régions'],
            'suivi_veterinaire' => ['label' => 'Suivi vétérinaire & Vaccins à jour', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        'Pêche et Aquaculture' => [
            'type_produit' => ['label' => 'Type de produits marins / d’élevage', 'type' => 'text', 'placeholder' => 'Ex: Thiof, dorade, crevettes, tilapias, huîtres...'],
            'quantite_disponible' => ['label' => 'Capacité d’approvisionnement', 'type' => 'text', 'placeholder' => 'Ex: 50 à 200 kg/jour'],
            'conservation' => ['label' => 'Conditionnement', 'type' => 'select', 'options' => ['Frais du jour sous glace', 'Congelé', 'Séché / Fumé / Salé']],
            'zone_livraison' => ['label' => 'Zone de livraison', 'type' => 'text', 'placeholder' => 'Ex: Dakar, restaurants, export...'],
        ],

        // ===================== COMMERCE & ARTISANAT =====================

        'Artisanat' => [
            'type_produit' => ['label' => 'Type d’artisanat', 'type' => 'text', 'placeholder' => 'Ex: Maroquinerie, poterie, bijoux artisanaux, tissage...'],
            'materiaux' => ['label' => 'Matières premières utilisées', 'type' => 'text', 'placeholder' => 'Ex: Cuir véritable, bois d’ébène, perles, bronze...'],
            'delai_fabrication' => ['label' => 'Délai de fabrication', 'type' => 'text', 'placeholder' => 'Ex: 3 à 7 jours'],
            'sur_mesure' => ['label' => 'Personnalisation / Sur-mesure', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        'Commerce Général' => [
            'type_produit' => ['label' => 'Catégorie d’articles', 'type' => 'text', 'placeholder' => 'Ex: Produits alimentaires, bazar, fournitures...'],
            'stock_disponible' => ['label' => 'Niveau de stock disponible', 'type' => 'text', 'placeholder' => 'Ex: En stock, sur commande'],
            'livraison' => ['label' => 'Livraison à domicile possible', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        'Import-Export' => [
            'type_produit' => ['label' => 'Nature des marchandises', 'type' => 'text', 'placeholder' => 'Ex: Matériel industriel, produits cosmétiques, agroalimentaire...'],
            'origine_destination' => ['label' => 'Pays d’origine / Destination', 'type' => 'text', 'placeholder' => 'Ex: Chine, France, Dubaï ➔ Sénégal'],
            'delai_livraison' => ['label' => 'Délai d’acheminement moyen', 'type' => 'text', 'placeholder' => 'Ex: Aérien (7-10j), Maritime (3-4 semaines)'],
            'quantite_minimum' => ['label' => 'Quantité minimum (MOQ)', 'type' => 'text', 'placeholder' => 'Ex: 50 pièces ou 1 conteneur'],
        ],

        'Vente au détail' => [
            'type_produit' => ['label' => 'Type de produit', 'type' => 'text', 'placeholder' => 'Ex: Prêt-à-porter, cosmétiques, électronique...'],
            'etat' => ['label' => 'État des articles', 'type' => 'select', 'options' => ['Neuf sous emballage', 'Reconditionné garanti', 'Occasion certifiée']],
            'livraison' => ['label' => 'Livraison disponible', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        'Vente en gros' => [
            'type_produit' => ['label' => 'Type de produits en gros', 'type' => 'text', 'placeholder' => 'Ex: Sacs de riz, cartons d’huile, tissus, pièces détachées...'],
            'quantite_minimum' => ['label' => 'Conditionnement minimal', 'type' => 'text', 'placeholder' => 'Ex: Minimum 10 cartons ou 1 palette'],
            'livraison_camion' => ['label' => 'Livraison par camion incluse', 'type' => 'select', 'options' => ['Oui', 'Non', 'Selon volume']],
        ],

        'Commerce en ligne' => [
            'type_produit' => ['label' => 'Type d’articles en ligne', 'type' => 'text', 'placeholder' => 'Ex: Téléphonie, mode, beauté, accessoires...'],
            'zone_livraison' => ['label' => 'Couverture géographique', 'type' => 'text', 'placeholder' => 'Ex: Dakar express (2h) & Envois régions (24h)'],
            'paiement_livraison' => ['label' => 'Paiement à la livraison accepté (Wave/Orange Money/Espèces)', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        // ===================== RESTAURATION & ÉVÉNEMENTIEL =====================

        'Hôtellerie et Restauration' => [
            'type_etablissement' => ['label' => 'Type d’établissement / Service', 'type' => 'select', 'options' => ['Restaurant & Grill', 'Service Traiteur & Buffet', 'Hôtel & Auberge', 'Salon de thé / Pâtisserie', 'Livraison de plats cuisinés']],
            'capacite_accueil' => ['label' => 'Capacité / Nombre de couverts', 'type' => 'text', 'placeholder' => 'Ex: 80 couverts, 25 chambres, buffets jusqu’à 500 pers...'],
            'specialite' => ['label' => 'Spécialité culinaire', 'type' => 'text', 'placeholder' => 'Ex: Cuisine sénégalaise, africaine, internationale, fruits de mer...'],
            'reservation_necessaire' => ['label' => 'Réservation conseillée / obligatoire', 'type' => 'select', 'options' => ['Oui', 'Non']],
            'services_inclus' => ['label' => 'Commodités incluses', 'type' => 'text', 'placeholder' => 'Ex: Wifi gratuit, climatisation, parking surveillé...'],
        ],

        // ===================== SANTÉ / ÉDUCATION / SERVICES =====================

        'Soins de santé' => [
            'type_consultation' => ['label' => 'Type de soins / spécialité', 'type' => 'select', 'options' => ['Médecine générale', 'Cabinet dentaire', 'Kinésithérapie & Rééducation', 'Soins infirmiers à domicile', 'Analyses médicales', 'Optique & Lunetterie']],
            'duree' => ['label' => 'Durée moyenne de la consultation', 'type' => 'text', 'placeholder' => 'Ex: 30 à 45 minutes'],
            'sur_rdv' => ['label' => 'Sur rendez-vous uniquement', 'type' => 'select', 'options' => ['Oui', 'Non (Urgence sans RDV possible)']],
            'deplacement_domicile' => ['label' => 'Déplacement à domicile possible', 'type' => 'select', 'options' => ['Oui', 'Non']],
            'zone_intervention' => ['label' => "Zone d'intervention", 'type' => 'text', 'placeholder' => 'Ex: Dakar et environs'],
        ],

        'Éducation et Formation' => [
            'type_formation' => ['label' => 'Type d’enseignement / formation', 'type' => 'select', 'options' => ['Soutien scolaire & Cours particuliers', 'Formation professionnelle certifiante', 'Apprentissage des langues', 'Bureautique & Informatique', 'Coaching & Développement personnel']],
            'niveau' => ['label' => 'Public cible / Niveau requis', 'type' => 'text', 'placeholder' => 'Ex: Collège/Lycée, Étudiants, Professionnels, Tout public...'],
            'mode' => ['label' => 'Modalité des cours', 'type' => 'select', 'options' => ['En présentiel', 'En ligne (E-learning)', 'Hybride (Présentiel & En ligne)']],
            'duree' => ['label' => 'Volume horaire / Durée', 'type' => 'text', 'placeholder' => 'Ex: 30 heures, 3 mois, sessions de 2h...'],
            'certification' => ['label' => 'Attestation / Certificat remis en fin de formation', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

        'Services aux entreprises' => [
            'type_service' => ['label' => 'Type de prestation', 'type' => 'select', 'options' => ['Comptabilité & Fiscalité', 'Assistance juridique & Statuts', 'Gestion des Ressources Humaines', 'Secrétariat & Domiciliation', 'Nettoyage & Sécurité locaux']],
            'duree' => ['label' => 'Formule proposée', 'type' => 'select', 'options' => ['Prestation ponctuelle', 'Abonnement mensuel', 'Contrat annuel']],
            'mode' => ['label' => 'Mode d’intervention', 'type' => 'select', 'options' => ['Sur site dans vos locaux', 'À distance / Télétravail', 'Les deux']],
        ],

        'Consulting' => [
            'domaine_expertise' => ['label' => 'Domaine d’expertise', 'type' => 'text', 'placeholder' => 'Ex: Stratégie d’entreprise, Finance & Levée de fonds, Audit, RSE...'],
            'duree' => ['label' => 'Durée prévisionnelle de la mission', 'type' => 'text', 'placeholder' => 'Ex: 2 semaines à 3 mois'],
            'livrables' => ['label' => 'Livrables fournis', 'type' => 'text', 'placeholder' => 'Ex: Rapport d’audit, plan stratégique, modèles financiers...'],
            'mode_consultation' => ['label' => 'Modalité de consultation', 'type' => 'select', 'options' => ['Présentiel & Ateliers', 'Visio-conférence', 'Les deux']],
        ],

        'Marketing et Communication' => [
            'type_campagne' => ['label' => 'Type de service', 'type' => 'select', 'options' => ['Gestion réseaux sociaux (Community Management)', 'Publicité digitale (Meta Ads, Google Ads)', 'Relations presse & Événementiel', 'Création d’identité de marque (Branding)', 'Campagnes SMS / Emailing']],
            'plateforme' => ['label' => 'Canaux privilégiés', 'type' => 'text', 'placeholder' => 'Ex: Facebook, Instagram, TikTok, LinkedIn, Panneaux urbains...'],
            'duree' => ['label' => 'Durée de la prestation', 'type' => 'text', 'placeholder' => 'Ex: 1 mois renouvelable, campagne ponctuelle...'],
            'budget_indicatif' => ['label' => 'Budget média indicatif', 'type' => 'text', 'placeholder' => 'Ex: À partir de 75 000 FCFA'],
        ],

        'Design et Créativité' => [
            'type_prestation' => ['label' => 'Type de création', 'type' => 'select', 'options' => ['Design de logo & Charte graphique', 'Shooting photo produits / portraits', 'Production & Montage vidéo', 'Design UI/UX d’applications', 'Décoration d’intérieur & 3D']],
            'nombre_livrables' => ['label' => 'Nombre de propositions / livrables', 'type' => 'text', 'placeholder' => 'Ex: 3 propositions de logos, 20 photos HD retouchées...'],
            'delai_prestation' => ['label' => 'Délai moyen de livraison', 'type' => 'text', 'placeholder' => 'Ex: 3 à 5 jours ouvrés'],
            'retouche_incluse' => ['label' => 'Modifications / Retouches incluses', 'type' => 'select', 'options' => ['Oui (jusqu’à 3 allers-retours)', 'Oui illimitées', 'Non']],
            'fichiers_sources' => ['label' => 'Fichiers sources fournis (AI, PSD, 4K)', 'type' => 'select', 'options' => ['Oui', 'Non']],
        ],

    ];

    /**
     * Modèle par défaut pour les secteurs non listés ou "Autre".
     */
    protected static array $defaultTemplate = [
        'delai' => ['label' => 'Délai d’exécution estimé', 'type' => 'text', 'placeholder' => 'Ex: 24h, 3 jours...'],
        'zone_intervention' => ['label' => "Zone d'intervention / Livraison", 'type' => 'text', 'placeholder' => 'Ex: Dakar et régions'],
        'details_specifiques' => ['label' => 'Spécificité de la prestation', 'type' => 'text', 'placeholder' => 'Précisez une caractéristique importante de votre offre...'],
    ];

    /**
     * Retourne la liste des champs supplémentaires à afficher pour ce secteur.
     */
    public static function fieldsForSector(?string $sector): array
    {
        if (!$sector) {
            return self::$defaultTemplate;
        }

        $cleanSector = trim($sector);

        // Alias & mapping souple
        if (isset(self::$templates[$cleanSector])) {
            return self::$templates[$cleanSector];
        }

        foreach (self::$templates as $key => $fields) {
            if (mb_stripos($cleanSector, $key) !== false || mb_stripos($key, $cleanSector) !== false) {
                return $fields;
            }
        }

        return self::$defaultTemplate;
    }
}
