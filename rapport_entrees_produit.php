<!DOCTYPE html>
<html>
<head>
    <title></title>
    <script src="assets/js/chart.js"></script>
    <script src="assets/js/chartjs-plugin-datalabels.min.js"></script>
    <style type="text/css">
        
    </style>
</head>
<body>
    <canvas id="myChart2"></canvas>

    <?php
    // Connexion à la base de données
    //include('connect.php');

    // Requête pour obtenir le nombre d'utilisateurs par catégorie
    $sql1 = "SELECT sum(Montant_tot) AS totalvente, nom FROM produit_sortie join produit on produit.id_produit=produit_sortie.id_produit where produit_sortie.date_insertion=date(now()) GROUP BY nom";
    $result1 = mysqli_query($con,$sql1);

    // Tableaux pour stocker les données du graphique
    $libelle = array();
    $totVent = array();

    // Récupération des données de la base de données
    if ($result1->num_rows > 0) {
        while ($row1 = mysqli_fetch_assoc($result1)) {
            $libelle[] = $row1["nom"];
            $totVent[] = $row1["totalvente"];
        }
    }

    // Formatage des données pour le graphique
    $chartData2 = array(
        'labels' => $libelle,
        'datasets' => array(
            array(
                'label' => 'FBU Entres',
                'data' => $totVent,
                'backgroundColor' => array('blue'),
            )
        )
    );

    // Conversion des données au format JSON
    $jsonData2 = json_encode($chartData2);
    ?>

    <script>
        // Récupération des données JSON depuis PHP
        var chartData2 = <?php echo $jsonData2; ?>;

        // Création du graphique en bâtons avec Chart.js
        var ctx = document.getElementById('myChart2').getContext('2d');
        var myChart2 = new Chart(ctx, {
            type: 'bar',
            data: chartData2,
            options: {
                plugins: {
                    datalabels: {
                        anchor: 'end',
                        align: 'end',
                        color: 'black',
                        font: {
                            weight: 'bold'
                        },
                        formatter: function(value) {
                            return value; // Affiche la valeur de la quantité
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>