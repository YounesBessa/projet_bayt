<?php
/**
 * Efface la base, recrée le schéma (database.sql) et charge les données de démonstration :
 * professionnels géolocalisés autour de Rouen, familles, enfants et réservations (dates relatives
 * à aujourd'hui, pour que le planning et les factures restent réalistes après chaque reset).
 *
 * Usage : php bin/reset.php            schéma + données de démo
 *         php bin/reset.php --no-seed  schéma seul
 *         php bin/reset.php --if-empty ne fait rien si la base contient déjà le schéma
 *
 * Toutes les données sont fictives : e-mails en @example.com, numéros dans les plages réservées
 * à la fiction par l'ARCEP (06 39 98 xx xx, 02 61 91 xx xx).
 */

require __DIR__ . '/bootstrap.php';

$pdo = wait_for_database();

if (in_array('--if-empty', $argv, true)) {
    $exists = $pdo->query("SHOW TABLES LIKE 'user_pro'")->fetchColumn();
    if ($exists) {
        echo "Database already initialised, nothing to do.\n";
        exit(0);
    }
}

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
foreach (['reservations', 'enfants', 'rate_limits', 'schema_migrations', 'user_part', 'user_pro'] as $table) {
    $pdo->exec("DROP TABLE IF EXISTS `$table`");
}
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
run_sql_file($pdo, ROOT . 'database.sql');
echo "Schema created.\n";

if (in_array('--no-seed', $argv, true)) {
    exit(0);
}

$password = password_hash('demo-password', PASSWORD_DEFAULT);
$mobile = static fn (int $n): string => sprintf('063998%04d', $n);
$landline = static fn (int $n): string => sprintf('026191%04d', $n);

/* ---------- Professionnels ---------- */
// key => [role, prénom, nom, enseigne, tarif, adresse, CP, ville, lat, lon, description]
$pros = [
    'camille' => ['babysitter', 'Camille', 'Lefèvre', null, 13.50, '27 rue Beauvoisine', '76000', 'Rouen', 49.44655, 1.09455,
        "Étudiante en master de psychologie, 5 ans d'expérience de baby-sitting (0-10 ans). Sorties d'école, aide aux devoirs, soirées. Brevet de secourisme PSC1."],
    'lucas' => ['babysitter', 'Lucas', 'Mercier', null, 12.00, '64 rue Jeanne-d\'Arc', '76000', 'Rouen', 49.44470, 1.09120,
        "Étudiant en STAPS, animateur BAFA. Idéal pour les enfants qui ont de l'énergie à revendre : parc, vélo, jeux de société."],
    'ines' => ['babysitter', 'Inès', 'Belkacem', null, 12.50, '112 avenue de Bretagne', '76100', 'Rouen', 49.42905, 1.08270,
        "Infirmière puéricultrice en reconversion, disponible le soir et le week-end. Habituée aux tout-petits et aux traitements (PAI)."],
    'manon' => ['babysitter', 'Manon', 'Leroy', null, 11.50, '9 rue Louis-Pasteur', '76130', 'Mont-Saint-Aignan', 49.46280, 1.08710,
        "Étudiante à l'université, aînée de quatre enfants. Disponible les mercredis après-midi et pendant les vacances scolaires."],
    'hugo' => ['babysitter', 'Hugo', 'Faure', null, 12.00, '15 route de Paris', '76240', 'Bonsecours', 49.42910, 1.12880,
        "Baby-sitter depuis 3 ans, bilingue français-anglais. Peut faire la conversation en anglais avec vos enfants."],
    'sarah' => ['babysitter', 'Sarah', 'Cohen', null, 14.00, '41 rue du Gros-Horloge', '76000', 'Rouen', 49.44085, 1.09060,
        "Éducatrice de jeunes enfants diplômée, gardes ponctuelles en soirée et urgences du matin."],
    'emma' => ['babysitter', 'Emma', 'Chevalier', null, 13.00, '3 rue de la Mare-des-Champs', '76230', 'Bois-Guillaume', 49.47080, 1.11650,
        "Titulaire du CAP Accompagnant éducatif petite enfance. Repas, bain, coucher : je m'adapte à vos habitudes."],

    'aurelie' => ['assistantemater', 'Aurélie', 'Fontaine', null, 5.20, '22 rue du Jardin-des-Plantes', '76100', 'Rouen', 49.42520, 1.07460,
        "Assistante maternelle agréée (3 places), maison avec jardin à deux pas du Jardin des Plantes. Accueil de 7h30 à 18h30."],
    'fatima' => ['assistantemater', 'Fatima', 'Haddad', null, 4.90, '18 rue Saint-Gervais', '76000', 'Rouen', 49.44860, 1.08150,
        "15 ans d'expérience, agrément pour 4 enfants. Activités d'éveil, sorties à la bibliothèque et au parc chaque semaine."],
    'martine' => ['assistantemater', 'Martine', 'Lemoine', null, 5.00, '7 rue de Bihorel', '76420', 'Bihorel', 49.45570, 1.11760,
        "Assistante maternelle agréée, repas maison et bio. Une place disponible pour un bébé à la rentrée."],
    'sandrine' => ['assistantemater', 'Sandrine', 'Duval', null, 4.80, '30 rue Jean-Macé', '76140', 'Le Petit-Quevilly', 49.42430, 1.06000,
        "Accueil en horaires atypiques (tôt le matin, samedi). Formée à la langue des signes pour bébés."],
    'patricia' => ['assistantemater', 'Patricia', 'Lebrun', null, 5.10, '52 route de Dieppe', '76250', 'Déville-lès-Rouen', 49.46450, 1.05150,
        "Maman de trois grands enfants, agréée depuis 2012. Accueil périscolaire possible (école à 200 m)."],
    'nadia' => ['assistantemater', 'Nadia', 'Mansouri', null, 5.30, '95 rue d\'Amiens', '76000', 'Rouen', 49.44230, 1.10560,
        "Accueil chaleureux en appartement lumineux, proche du métro. Comptines, motricité et beaucoup de câlins."],

    'arcenciel' => ['creche', 'Valérie', 'Marchand', 'Crèche Arc-en-Ciel', 3.80, '8 place Saint-Sever', '76100', 'Rouen', 49.43260, 1.08560,
        "Multi-accueil de 40 places, de 10 semaines à 4 ans. Jardin, salle de motricité et repas préparés sur place."],
    'mousses' => ['creche', 'Nathalie', 'Roussel', 'Crèche Les Petits Mousses', 4.20, '14 rue Saint-Romain', '76000', 'Rouen', 49.44020, 1.09560,
        "Crèche associative en plein centre historique, 25 places. Projet pédagogique autour de la nature et des arts."],
    'lucioles' => ['creche', 'Hélène', 'Garnier', 'Micro-crèche Les Lucioles', 5.50, '120 rue du Général-Leclerc', '76130', 'Mont-Saint-Aignan', 49.45920, 1.08190,
        "Micro-crèche de 10 places, ouverte de 7h30 à 19h. Accueil occasionnel possible à l'heure."],
    'coccinelles' => ['creche', 'Isabelle', 'Perrin', 'Crèche Les Coccinelles', 3.90, '45 rue de Paris', '76300', 'Sotteville-lès-Rouen', 49.41090, 1.09300,
        "Établissement municipal de 30 places. Inscriptions toute l'année pour l'accueil occasionnel."],
    'graines' => ['creche', 'Céline', 'Rivière', "Micro-crèche Graines d'Éveil", 5.80, '2 rue Herbeuse', '76230', 'Bois-Guillaume', 49.46520, 1.10610,
        "Pédagogie inspirée de Montessori, ateliers d'anglais et de musique. Petits groupes de 5 enfants."],
    'ptitsloups' => ['creche', 'Karine', 'Leclerc', "Crèche parentale Les P'tits Loups", 3.50, '11 rue de Longpaon', '76160', 'Darnétal', 49.44540, 1.14930,
        "Crèche gérée par les parents, 16 places, ambiance familiale. Participation des familles une demi-journée par mois."],
];

$insertPro = $pdo->prepare("INSERT INTO user_pro
    (nom, prenom, nom_entreprise, role, tel_portable, tel_fixe, email, mot_de_passe, description, tarif_horaire, adresse, code_postal, ville, lat, lon)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$proIds = [];
$n = 100;
foreach ($pros as $key => [$role, $first, $last, $company, $rate, $address, $zip, $city, $lat, $lon, $description]) {
    $n++;
    $email = $key === 'camille' ? 'sitter.demo@example.com' : ascii_slug($company ?? "$first.$last") . '@example.com';
    $insertPro->execute([
        $last, $first, $company, $role, $mobile($n), $role === 'babysitter' ? null : $landline($n), $email, $password,
        $description, $rate, $address, $zip, $city, $lat, $lon,
    ]);
    $proIds[$key] = (int) $pdo->lastInsertId();
}

/* ---------- Familles et enfants ---------- */
// key => [prénom, nom, [enfants: prénom, âge en mois, problèmes médicaux, allergies]]
$families = [
    'sophie' => ['Sophie', 'Martin', 'Marc Martin', [
        ['Léa', 74, null, 'Arachides'],
        ['Hugo', 27, 'Asthme léger (Ventoline dans le sac)', null],
    ]],
    'thomas' => ['Thomas', 'Dubois', 'Anne Dubois', [['Inès', 50, null, null], ['Noah', 18, null, null]]],
    'julie' => ['Julie', 'Bernard', 'Paul Bernard', [['Chloé', 37, null, 'Kiwi']]],
    'karim' => ['Karim', 'Benali', 'Leïla Benali', [['Adam', 86, null, null], ['Yasmine', 61, null, 'Lait de vache']]],
    'emilie' => ['Émilie', 'Petit', 'Jean Petit', [['Louise', 10, null, null]]],
    'nicolas' => ['Nicolas', 'Moreau', 'Laura Moreau', [['Gabriel', 110, null, null], ['Jade', 73, 'Diabète de type 1 (voir PAI)', null], ['Arthur', 38, null, null]]],
    'claire' => ['Claire', 'Laurent', 'Hugo Laurent', [['Manon', 25, null, 'Œuf']]],
    'antoine' => ['Antoine', 'Girard', 'Marie Girard', [['Lucas', 62, null, null]]],
];

$insertParent = $pdo->prepare("INSERT INTO user_part (nom, prenom, tel_portable, tel_fixe, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?, ?, 'parent')");
$insertKid = $pdo->prepare("INSERT INTO enfants (user_id, nom, prenom, date_naissance, prob_medicaux, allergies, personne_1, tel_1, personne_2, tel_2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$parentIds = [];
$kidIds = [];
$n = 200;
foreach ($families as $key => [$first, $last, $partner, $kids]) {
    $n++;
    $email = $key === 'sophie' ? 'parent.demo@example.com' : ascii_slug("$first.$last") . '@example.com';
    $insertParent->execute([$last, $first, $mobile($n), $key === 'sophie' ? $landline($n) : null, $email, $password]);
    $parentIds[$key] = (int) $pdo->lastInsertId();
    foreach ($kids as $index => [$kidFirst, $months, $medical, $allergies]) {
        $birth = (new DateTimeImmutable('today'))->modify("-$months months")->modify('-' . (3 + 5 * $index) . ' days');
        $insertKid->execute([
            $parentIds[$key], $last, $kidFirst, $birth->format('Y-m-d'), $medical, $allergies,
            "$first $last", $mobile($n), $partner, $mobile($n + 50),
        ]);
        $kidIds[$key][$index] = (int) $pdo->lastInsertId();
    }
}

/* ---------- Réservations ---------- */
// [famille, index enfant, pro, jour (relatif à aujourd'hui), début, fin, statut, payée ?, message]
$bookings = [
    // Camille (compte démo baby-sitter) : historique, gardes à venir et demandes en attente
    ['sophie', 0, 'camille', -33, '18:30', '22:30', 'confirmee', true, 'Dîner à 19h, coucher vers 20h30.'],
    ['thomas', 0, 'camille', -30, '17:00', '20:00', 'confirmee', true, null],
    ['karim', 1, 'camille', -26, '19:00', '23:30', 'confirmee', true, null],
    ['sophie', 0, 'camille', -21, '08:30', '12:30', 'confirmee', true, 'Journée pédagogique à l\'école.'],
    ['nicolas', 1, 'camille', -19, '16:30', '19:30', 'confirmee', true, 'Contrôle de glycémie avant le goûter.'],
    ['julie', 0, 'camille', -14, '18:00', '23:00', 'confirmee', true, null],
    ['claire', 0, 'camille', -12, '13:00', '17:00', 'confirmee', false, null],
    ['thomas', 1, 'camille', -10, '19:00', '22:00', 'refusee', false, null],
    ['sophie', 0, 'camille', -9, '19:00', '23:00', 'confirmee', false, null],
    ['antoine', 0, 'camille', -6, '16:30', '19:00', 'confirmee', false, null],
    ['emilie', 0, 'camille', -5, '20:00', '23:00', 'annulee', false, null],
    ['karim', 0, 'camille', -3, '18:00', '21:30', 'confirmee', false, null],
    ['sophie', 1, 'camille', 2, '18:00', '21:00', 'confirmee', false, null],
    ['nicolas', 2, 'camille', 4, '16:30', '19:30', 'confirmee', false, null],
    ['julie', 0, 'camille', 6, '19:00', '23:30', 'confirmee', false, 'Anniversaire de mariage, merci !'],
    ['thomas', 0, 'camille', 9, '17:00', '20:00', 'confirmee', false, null],
    ['claire', 0, 'camille', 3, '09:00', '12:00', 'en_attente', false, 'Manon fait la sieste vers 13h, merci !'],
    ['antoine', 0, 'camille', 5, '16:30', '19:00', 'en_attente', false, "Sortie d'école à 16h30."],
    ['emilie', 0, 'camille', 8, '20:00', '23:30', 'en_attente', false, 'Première garde pour Louise :)'],

    // Sophie (compte démo parent) avec d'autres professionnels
    ['sophie', 1, 'aurelie', -29, '08:00', '17:30', 'confirmee', true, null],
    ['sophie', 1, 'aurelie', -22, '08:00', '17:30', 'confirmee', true, null],
    ['sophie', 1, 'aurelie', -15, '08:00', '17:30', 'confirmee', true, null],
    ['sophie', 1, 'aurelie', -8, '08:00', '17:30', 'confirmee', false, null],
    ['sophie', 0, 'sarah', -17, '19:30', '23:30', 'refusee', false, null],
    ['sophie', 1, 'aurelie', 1, '08:00', '17:30', 'confirmee', false, null],
    ['sophie', 1, 'aurelie', 7, '08:00', '17:30', 'en_attente', false, 'Même horaires que d\'habitude.'],
    ['sophie', 0, 'lucas', 12, '14:00', '18:00', 'en_attente', false, 'Après-midi au parc si possible.'],

    // Quelques autres familles, pour des plannings crédibles
    ['nicolas', 2, 'arcenciel', -4, '08:30', '17:00', 'confirmee', true, null],
    ['emilie', 0, 'lucioles', -2, '09:00', '12:00', 'confirmee', false, null],
    ['karim', 1, 'fatima', 3, '08:00', '18:00', 'confirmee', false, null],
    ['julie', 0, 'mousses', 2, '08:30', '16:30', 'confirmee', false, null],
    ['antoine', 0, 'ines', 10, '19:00', '23:00', 'en_attente', false, null],
];

$insertBooking = $pdo->prepare("INSERT INTO reservations
    (parent_id, pro_id, enfant_id, debut, fin, tarif_horaire, message, statut, payee_le, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$today = new DateTimeImmutable('today');
foreach ($bookings as [$family, $kidIndex, $proKey, $day, $from, $to, $status, $paid, $message]) {
    $date = $today->modify(sprintf('%+d days', $day));
    $start = new DateTimeImmutable($date->format('Y-m-d') . " $from");
    $end = new DateTimeImmutable($date->format('Y-m-d') . " $to");
    $created = $start->modify('-' . (3 + abs($day) % 5) . ' days')->setTime(10, 15);
    if ($created > new DateTimeImmutable()) {
        $created = new DateTimeImmutable('-2 hours');
    }
    $insertBooking->execute([
        $parentIds[$family], $proIds[$proKey], $kidIds[$family][$kidIndex],
        $start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s'), $pros[$proKey][4], $message, $status,
        $paid ? $end->modify('+2 days')->setTime(18, 0)->format('Y-m-d H:i:s') : null,
        $created->format('Y-m-d H:i:s'),
    ]);
}

// Le journal des e-mails simulés repart à zéro avec les données
@unlink(ROOT . 'storage/logs/mail.log'); // recréé par Apache (www-data) au prochain e-mail

printf("Demo data loaded: %d professionals, %d families, %d bookings.\n", count($pros), count($families), count($bookings));
echo "Demo accounts: parent.demo@example.com / sitter.demo@example.com (password: demo-password)\n";

function ascii_slug(string $text): string
{
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    return trim(preg_replace('/[^a-z0-9.]+/', '-', strtolower($ascii)), '-.');
}
