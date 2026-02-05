<?php
$livres = [
    [
        "titre" => "Vingt mille lieues sous les mers",
        "auteur" => "Jules Verne",
        "categorie" => "Aventure",
        "annee" => 1870,
        "emprunts" => 42,
        "disponible" => true
    ],
    [
        "titre" => "L’Île mystérieuse",
        "auteur" => "Jules Verne",
        "categorie" => "Aventure",
        "annee" => 1874,
        "emprunts" => 31,
        "disponible" => false
    ],
    [
        "titre" => "Voyage au centre de la Terre",
        "auteur" => "Jules Verne",
        "categorie" => "Aventure",
        "annee" => 1864,
        "emprunts" => 28,
        "disponible" => true
    ],
    [
        "titre" => "Le Tour du monde en quatre-vingts jours",
        "auteur" => "Jules Verne",
        "categorie" => "Aventure",
        "annee" => 1873,
        "emprunts" => 35,
        "disponible" => true
    ],
    [
        "titre" => "Le Comte de Monte-Cristo",
        "auteur" => "Alexandre Dumas",
        "categorie" => "Roman",
        "annee" => 1844,
        "emprunts" => 37,
        "disponible" => true
    ],
    [
        "titre" => "Les Trois Mousquetaires",
        "auteur" => "Alexandre Dumas",
        "categorie" => "Roman",
        "annee" => 1844,
        "emprunts" => 29,
        "disponible" => false
    ],
    [
        "titre" => "Madame Bovary",
        "auteur" => "Gustave Flaubert",
        "categorie" => "Roman",
        "annee" => 1857,
        "emprunts" => 18,
        "disponible" => false
    ],
    [
        "titre" => "Germinal",
        "auteur" => "Émile Zola",
        "categorie" => "Roman",
        "annee" => 1885,
        "emprunts" => 22,
        "disponible" => true
    ],
    [
        "titre" => "Le Rouge et le Noir",
        "auteur" => "Stendhal",
        "categorie" => "Roman",
        "annee" => 1830,
        "emprunts" => 16,
        "disponible" => true
    ],
    [
        "titre" => "Bel-Ami",
        "auteur" => "Guy de Maupassant",
        "categorie" => "Roman",
        "annee" => 1885,
        "emprunts" => 20,
        "disponible" => true
    ],
    [
        "titre" => "Candide",
        "auteur" => "Voltaire",
        "categorie" => "Philosophie",
        "annee" => 1759,
        "emprunts" => 12,
        "disponible" => true
    ],
    [
        "titre" => "De l’esprit des lois",
        "auteur" => "Montesquieu",
        "categorie" => "Philosophie",
        "annee" => 1748,
        "emprunts" => 9,
        "disponible" => false
    ],
    [
        "titre" => "Discours de la méthode",
        "auteur" => "René Descartes",
        "categorie" => "Philosophie",
        "annee" => 1637,
        "emprunts" => 14,
        "disponible" => true
    ],
    [
        "titre" => "Les Misérables",
        "auteur" => "Victor Hugo",
        "categorie" => "Roman",
        "annee" => 1862,
        "emprunts" => 41,
        "disponible" => true
    ],
    [
        "titre" => "Notre-Dame de Paris",
        "auteur" => "Victor Hugo",
        "categorie" => "Roman",
        "annee" => 1831,
        "emprunts" => 26,
        "disponible" => false
    ],
    [
        "titre" => "La Chartreuse de Parme",
        "auteur" => "Stendhal",
        "categorie" => "Roman",
        "annee" => 1839,
        "emprunts" => 11,
        "disponible" => true
    ],
    [
        "titre" => "L’Étranger",
        "auteur" => "Albert Camus",
        "categorie" => "Philosophie",
        "annee" => 1942,
        "emprunts" => 33,
        "disponible" => true
    ],
    [
        "titre" => "La Peste",
        "auteur" => "Albert Camus",
        "categorie" => "Philosophie",
        "annee" => 1947,
        "emprunts" => 27,
        "disponible" => false
    ],
    [
        "titre" => "À la recherche du temps perdu",
        "auteur" => "Marcel Proust",
        "categorie" => "Roman",
        "annee" => 1913,
        "emprunts" => 19,
        "disponible" => true
    ],
    [
        "titre" => "Le Petit Prince",
        "auteur" => "Antoine de Saint-Exupéry",
        "categorie" => "Aventure",
        "annee" => 1943,
        "emprunts" => 45,
        "disponible" => true
    ]
];
function totalEmprunts(array $livres) : int {
        $total = 0;
        foreach($livres as $livre) {
            $total += $livre["emprunts"];
        }
        return $total;
}
function livresParCategorie(array $livres) : array {
    $total = [];
    foreach($livres as $livre) {
        if (array_key_exists($livre["categorie"], $total)) {
            $total[$livre["categorie"]] += 1;
        } else {
            $total[$livre["categorie"]] = 1;
        }
    }
    return $total;
}
function showLivres(array $livres) {
    foreach($livres as $livre) {
        if (!$livre["disponible"]) {
            echo <tr class="indispo">;
            echo "TEST</tr>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord – Bibliothèque</title>
    <link rel="stylesheet" href="./styles/style.css"/>
</head>
<body>
<h1>Tableau de bord de la bibliothèque</h1>

<h2>Catalogue des livres</h2>
<table>
    <tr>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Catégorie</th>
        <th>Année</th>
        <th>Emprunts</th>
        <th>Disponibilité</th>
    </tr>

    <tr class="indispo">
        <td>La Peste</td>
        <td>Albert Camus</td>
        <td>Philosophie</td>
        <td>1947</td>
        <td>27</td>
        <td>Indisponible</td>
    </tr>
    <?php showLivres($livres); ?>
</table>
<?php livresParCategorie($livres); ?>
</body>
</html>

