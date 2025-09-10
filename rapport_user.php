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
    <canvas id="myChart"></canvas>

    <?php
    // Connexion à la base de données
    include('connect.php');

    // Requête pour obtenir le nombre d'utilisateurs par catégorie
    $sql = "SELECT COUNT(*) AS users, descr_categorie FROM utilisateur JOIN categorie ON categorie.id_categorie = utilisateur.categorie GROUP BY descr_categorie";
    $result = mysqli_query($con,$sql);

    // Tableaux pour stocker les données du graphique
    $categories = array();
    $data = array();

    // Récupération des données de la base de données
    if ($result->num_rows > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row["descr_categorie"];
            $data[] = $row["users"];
        }
    }

    

    // Formatage des données pour le graphique
    $chartData = array(
        'labels' => $categories,
        'datasets' => array(
            array(
                'label' => 'Utilisateurs',
                'data' => $data,
                'backgroundColor' => array('rgba(0, 123, 255, 0.5)'),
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
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: chartData,
        });
    </script>
</body>
</html>