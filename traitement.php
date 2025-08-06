<?php
    include_once 'connexion.php';
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $nom=htmlspecialchars(trim($_POST['nom']));
        $email=htmlspecialchars(trim($_POST['email']));
          $id=htmlspecialchars(trim($_POST['id']));

        $sql="INSERT INTO utilisateur (id,Nom,Email) VALUES(:id,:nom,:email)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ':id'=>$id,
            ':nom'=>$nom ,
            ':email'=>$email
        ]);
        echo"Donnees enregistrees avec succes.";
    }else{
        echo"Aucune donnee recue.";
    }


?>







































