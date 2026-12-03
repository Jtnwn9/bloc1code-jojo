<?php
$equipements = [
    [
        "nom" => "srv-web-01",
        "type" => "serveur",
        "memoireGo" => 16,
        "actif" => true
    ],
    [
        "nom" => "pc-sio-12",
        "type" => "poste",
        "memoireGo" => 8,
        "actif" => true
    ],
    [
        "nom" => "sw-etage-02",
        "type" => "commutateur",
        "memoireGo" => 2,
        "actif" => false
    ]
];

echo $equipements[1]["nom"];

echo "<table border='1'>";
echo "<tr><th>Nom</th><th>Type</th><th>Mémoire</th><th>État</th></tr>";
foreach ($equipements as $equipement) {
    if ($equipement["actif"]) {
        $etat = "ACTIF";
    } else {
        $etat = "INACTIF";
    }
    echo "<tr>";
    echo "<td>" . $equipement["nom"] . "</td>";
    echo "<td>" . $equipement["type"] . "</td>";
    echo "<td>" . $equipement["memoireGo"] . " Go</td>";
    echo "<td>" . $etat . "</td>";
    echo "</tr>";
}
echo "</table>";