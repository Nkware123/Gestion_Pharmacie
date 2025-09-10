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
    <canvas id="myChart1"></canvas>

    <?php
    // Connexion à la base de données
    include('connect.php');

    // Requête pour obtenir le nombre d'utilisateurs par catégorie
    $sql = "SELECT sum(qte) AS tot, nom FROM produit GROUP BY nom";
    $result = mysqli_query($con,$sql);

    // Tableaux pour stocker les données du graphique
    $categories = array();
    $data = array();

    // Récupération des données de la base de données
    if ($result->num_rows > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row["nom"];
            $data[] = $row["tot"];
        }
    }

    

    // Formatage des données pour le graphique
    $chartData = array(
        'labels' => $categories,
        'datasets' => array(
            array(
                'label' => 'Produits',
                'data' => $data,
                'backgroundColor' => array('rgba(123, 123, 123, 0.5)'),
            )
        )
    );

    // Conversion des données au format JSON
    $jsonData = json_encode($chartData);
    ?>

    <script>
        // Récupération des données JSON depuis PHP
        var chartData = <?php echo $jsonData; ?>;

        // Création du graphique en bâtons avec Chart.js
        var ctx = document.getElementById('myChart1').getContext('2d');
        var myChart1 = new Chart(ctx, {
            type: 'bar',
            data: chartData,
        });
    </script>
</body>
</html>