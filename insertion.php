<?php
  include 'connect.php' ;
  session_start();
  $action = $_GET['action'];
  //Enregistrer categorie
  if ($action === 'insertion') 
  {
    $descr_categorie = $_POST["descr_categorie"];
    $Statut = $_POST["Statut"];
    // Requête d'insertion
    $requete = "INSERT INTO categorie (descr_categorie,Statut) VALUES ('".$descr_categorie."', '".$Statut."')";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
        //echo "<script>window.location.assign('Gestion_categorie.php')</script>";
    }
  }
  //modifier categorie
  if ($action === 'modifiercategorie') 
  {
    $id_categorie=$_POST["id_categorie"];
    $descr_categorie = $_POST["descr_categorie"];
    $Statut = $_POST["Statut"];
    // Requête d'insertion
    $requete = "UPDATE categorie SET descr_categorie='".$descr_categorie."',Statut='".$Statut."' WHERE id_categorie=".$id_categorie."";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
        //echo "<script>window.location.assign('Gestion_categorie.php')</script>";
    }
  }
  //insertion utilisateur
  if($action ==='insertionuser')
  {
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $adresse = $_POST["adresse"];
    $categorie = $_POST["categorie"];
    $statut = $_POST["statut"];
    // Requête d'insertion
    $requete = "INSERT INTO utilisateur (nom, prenom, username ,password, adresse, statut, categorie) VALUES ('".$nom."', '".$prenom."', '".$username."', '".$password."', '".$adresse."', '".$statut."', '".$categorie."')";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
    }
  }
  //modifier l'utilisateur
  if($action ==='modifieruser')
  {
    $id_utilisateur = $_POST["id_utilisateur"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $adresse = $_POST["adresse"];
    $categorie = $_POST["categorie"];
    $statut = $_POST["statut"];
    // Requête d'insertion
    $requete = "UPDATE utilisateur SET nom='".$nom."', prenom='".$prenom."', username='".$username."' ,password='".$password."', adresse='".$adresse."', statut='".$statut."', categorie='".$categorie."' WHERE id_utilisateur=".$id_utilisateur."";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
    }
  }
  //insertion du client
  if($action ==='insertionclient')
  {
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $adresse = $_POST["adresse"];
    $telephone = $_POST["telephone"];
    // Requête d'insertion
    $requete = "INSERT INTO client (nom, prenom, adresse, telephone) VALUES ('".$nom."', '".$prenom."', '".$adresse."','".$telephone."')";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
    }
  }
  //modification du client
  if($action ==='modifierclient')
  {
    $id_client=$_POST["id_client"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $adresse = $_POST["adresse"];
    $telephone = $_POST["telephone"];
    // Requête d'insertion
    $requete = "UPDATE client SET nom='".$nom."', prenom='".$prenom."', adresse='".$adresse."', telephone='".$telephone."' WHERE id_client=".$id_client."";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
    }
  }
  //insertion produit
  if($action ==='insertionproduit')
  {
    $nom = $_POST["nom"];
    $qte = $_POST["qte"];
    $prix_achat = $_POST["prix_achat"];
    $prix_vente = $_POST["prix_vente"];
    $date_expiration = $_POST["date_expiration"];
    $date_insertion = date('Y-m-d');
    // Requête d'insertion
    $requete = "INSERT INTO produit (nom,qte,prix_achat,prix_vente,date_expiration,date_insertion) VALUES ('".$nom."', '".$qte."','".$prix_achat."', '".$prix_vente."','".$date_expiration."', '".$date_insertion."')";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
    }
  }
  //modification produit
  if($action ==='modifierproduit')
  {
    $id_produit = $_POST["id_produit"];
    $nom = $_POST["nom"];
    $qte = $_POST["qte"];
    $prix_achat = $_POST["prix_achat"];
    $prix_vente = $_POST["prix_vente"];
    $date_expiration = $_POST["date_expiration"];
    $date_insertion = date('Y-m-d');
    // Requête d'insertion
    $requete = "UPDATE produit SET nom='".$nom."',qte='".$qte."',prix_achat='".$prix_achat."',prix_vente='".$prix_vente."',date_expiration='".$date_expiration."',date_insertion='".$date_insertion."' WHERE id_produit=".$id_produit."";
    $bdd=mysqli_query($con,$requete);
    if ($bdd) {
      $output = array('status' =>true);
      echo json_encode($output);
    }
  }
  if ($action ==='insertionvente') 
  {
    $id_produit1=$_POST["medicament"];
    $id_produit2=$_POST["medicament1"];
    $id_produit3=$_POST["medicament2"];
    $id_produit4=$_POST["medicament3"];
    $id_produit5=$_POST["medicament4"];

    $qte1=$_POST["qte"];
    $qte2=$_POST["qte1"];
    $qte3=$_POST["qte2"];
    $qte4=$_POST["qte3"];
    $qte5=$_POST["qte4"];

    $id_client=$_POST["nom"];
    $id_user=$_SESSION['id_utilisateur'];

    $p11=mysqli_query($con,"SELECT * from produit where id_produit=".$id_produit1);
    //$p1=mysqli_fetch_array($p11);
    $p22=mysqli_query($con,"SELECT * from produit where id_produit=".$id_produit2);
    //$p2=mysqli_fetch_array($p22);
    $p33=mysqli_query($con,"SELECT * from produit where id_produit=".$id_produit3);
    //$p3=mysqli_fetch_array($p33);
    $p44=mysqli_query($con,"SELECT * from produit where id_produit=".$id_produit4);
    //$p4=mysqli_fetch_array($p44);
    $p55=mysqli_query($con,"SELECT * from produit where id_produit=".$id_produit5);
    //$p5=mysqli_fetch_array($p55);

    while (!empty($p11) and $p1=mysqli_fetch_array($p11)) {
      $pv_p1=$p1['prix_vente']; 
      $qte_restant1=$p1['qte']-$qte1;
    }
    // else
    // {}
    while (!empty($p22) and $p2=mysqli_fetch_array($p22)) {
      $pv_p2=$p2['prix_vente']; 
      $qte_restant2=$p2['qte']-$qte2;
    }
    // else
    // {}
    while (!empty($p33) and $p3=mysqli_fetch_array($p33)) {
      $pv_p1=$p3['prix_vente']; 
      $qte_restant3=$p3['qte']-$qte3;
    }
    // else
    // {}
    while (!empty($p44) and $p4=mysqli_fetch_array($p44)) {
      $pv_p4=$p4['prix_vente']; 
      $qte_restant4=$p4['qte']-$qte4;
    }
    // else
    // {}
    while (!empty($p55) and $p5=mysqli_fetch_array($p55)) {
      $pv_p5=$p5['prix_vente']; 
      $qte_restant5=$p5['qte']-$qte5;
    }
    // else{}

    $date_insertion=date('Y-m-d');  

    if (!empty($pv_p1)) {
      $montant_tot1=$qte1*$pv_p1;
      $insert1=mysqli_query($con,"insert into produit_sortie(id_produit,date_insertion,id_user,Qte,Montant_tot,id_client) values (".$id_produit1.",'".$date_insertion."',".$id_user.",".$qte1.",".$montant_tot1.",".$id_client.") ");

      $udate1=mysqli_query($con,"UPDATE produit SET Qte=".$qte_restant1." WHERE id_produit=".$id_produit1."");
    }
    if (!empty($pv_p2)) {
      $montant_tot2=$qte2*$pv_p2;
      $insert2=mysqli_query($con,"insert into produit_sortie(id_produit,date_insertion,id_user,Qte,Montant_tot,id_client) values (".$id_produit2.",'".$date_insertion."',".$id_user.",".$qte2.",".$montant_tot2.",".$id_client.") ");

      $udate2=mysqli_query($con,"UPDATE produit SET Qte=".$qte_restant2." WHERE id_produit=".$id_produit2."");
    }
    if (!empty($pv_p3)) {
      $montant_tot3=$qte3*$pv_p3;
      $insert3=mysqli_query($con,"insert into produit_sortie(id_produit,date_insertion,id_user,Qte,Montant_tot,id_client) values (".$id_produit3.",'".$date_insertion."',".$id_user.",".$qte3.",".$montant_tot3.",".$id_client.") ");

      $udate3=mysqli_query($con,"UPDATE produit SET Qte=".$qte_restant3." WHERE id_produit=".$id_produit3."");
    }
    if (!empty($pv_p4)) {
      $montant_tot4=$qte4*$pv_p4;
      $insert4=mysqli_query($con,"insert into produit_sortie(id_produit,date_insertion,id_user,Qte,Montant_tot,id_client) values (".$id_produit4.",'".$date_insertion."',".$id_user.",".$qte4.",".$montant_tot4.",".$id_client.") ");

      $udate4=mysqli_query($con,"UPDATE produit SET Qte=".$qte_restant4." WHERE id_produit=".$id_produit4."");
    }
    if (!empty($pv_p5)) {
      $montant_tot5=$qte5*$pv_p5;
      $insert5=mysqli_query($con,"insert into produit_sortie(id_produit,date_insertion,id_user,Qte,Montant_tot,id_client) values (".$id_produit4.",'".$date_insertion."',".$id_user.",".$qte4.",".$montant_tot4.",".$id_client.") ");

      $udate5=mysqli_query($con,"UPDATE produit SET Qte=".$qte_restant5." WHERE id_produit=".$id_produit5."");
    }
    $output = array('status' =>true);
    echo json_encode($output);    
  }
  //modifier le mot de passe
  if ($action ==='modifierpassword') 
  {
    $password3=$_POST["password3"];//confirmer nouveau password
    $password2=$_POST["password2"];//nouveau password
    $password1=$_POST["password1"];//ancien password
    $id=$_POST["id"];
    $password=$_POST["password"];
    if ($password==$password1 and $password2==$password3) 
    {
      $mod=mysqli_query($con,"UPDATE utilisateur set password='".$password3."' where id_utilisateur=".$id."");
    }
    $output = array('status' =>true);
    echo json_encode($output);  
  }
  //modification une vente
  if($action ==='modifiervente')
  {
    $id = $_POST["id"];
    $id_client = $_POST["nom"];
    $id_user=$_SESSION['id_utilisateur'];
    $id_produit = $_POST["medicament"];
    $qte = $_POST["qte"];
    // $qte_ancien=$_POST["qte_ancien"];
    $p=mysqli_query($con,"SELECT * from produit where id_produit=".$id_produit);
    while (!empty($p) and $p1=mysqli_fetch_array($p))
    {
      $pv_p1=$p1['prix_vente']; 
      $qte_restant1=$p1['qte']-$qte;
    }
    if (!empty($pv_p1)) 
    {
      $montant_tot1=$qte*$pv_p1;
      $insert1=mysqli_query($con,"UPDATE produit_sortie SET id_produit=".$id_produit.",id_user=".$id_user.",Qte=".$qte.",Montant_tot=".$montant_tot1.",id_client=".$id_client." where id_produit_sorti=".$id."");

      $udate1=mysqli_query($con,"UPDATE produit SET qte=".$qte_restant1." WHERE id_produit=".$id_produit."");
    }    
    $output = array('status' =>true);
    echo json_encode($output);    
  }

?>