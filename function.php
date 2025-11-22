<?php
error_reporting(E_ALL); 
ini_set("display_errors", 1);
session_start();
include("conf/dbcon.php");

//$id = 1;
if (isset($_POST["add_agents"])) {

    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté
    
    $matricule = mysqli_real_escape_string($con, $_POST['matricule']);
    $role = mysqli_real_escape_string($con, $_POST['role']);

    do {
        $code_agent = 'AG' . date('YmdHis') . rand(10,99);
        $check_code_query = "SELECT code_agent FROM agents WHERE code_agent = '$code_agent'";
        $check_code_run = mysqli_query($con, $check_code_query);
    } while (mysqli_num_rows($check_code_run) > 0);

    $check_matricule_query = "SELECT matricule FROM agents WHERE matricule = '$matricule'";
    $check_matricule_query_run = mysqli_query($con, $check_matricule_query);

    if (mysqli_num_rows($check_matricule_query_run) > 0) {
        $_SESSION['message'] = "Ce matricule existe déjà.";
        header('location: add-Tagent.php');
    } else {
        $sql_insert = "INSERT INTO agents (code_agent,matricule,role,id_ut_fk) VALUES (?,?,?,?)";
        if ($stmt = $con->prepare($sql_insert)) {
            $stmt->bind_param("sssi", $code_agent, $matricule, $role, $user_id);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Enregistrement réussi.";
                $stmt->close();
                header("Location: add-Tagent.php");
                exit;
            }
        }
    }
}

else if (isset($_POST["send_demande"])) {

    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté
    
    do {
        $code_bourse = 'BOU' . date('YmdHis') . rand(10,99);
        $check_code_query = "SELECT code_bourse FROM demande_bourse WHERE code_bourse = '$code_bourse'";
        $check_code_run = mysqli_query($con, $check_code_query);
    } while (mysqli_num_rows($check_code_run) > 0);
    $type_mobilite = mysqli_real_escape_string($con, $_POST['type_mobilite']);
    $objectif_mobilite = mysqli_real_escape_string($con, $_POST['objectif_mobilite']);
    $dure_sejour = mysqli_real_escape_string($con, $_POST['dure_sejour']);
    $organisation_accueil = mysqli_real_escape_string($con, $_POST['organisation_accueil']);
    $programme_intervention = mysqli_real_escape_string($con, $_POST['programme_intervention']);
    $date_depart = mysqli_real_escape_string($con, $_POST['date_depart']);
    $date_retour = mysqli_real_escape_string($con, $_POST['date_retour']);
    $finance_mobilite = mysqli_real_escape_string($con, $_POST['finance_mobilite']);
    $soutient_uea = mysqli_real_escape_string($con, $_POST['soutient_uea']);
    $status = 'en attente';

    
    $sql_insert = "INSERT INTO demande_bourse (code_bourse,type_mobilite,objectif_mobilite,dure_sejour,organisation_accueil,programme_intervention,date_depart,date_retour,finance_mobilite,soutient_uea,status, id_ut_bour_fk) 
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
    if ($stmt = $con->prepare($sql_insert)) {
        $stmt->bind_param("ssssssssssss", $code_bourse,$type_mobilite,
        $objectif_mobilite,$dure_sejour,$organisation_accueil,$programme_intervention,$date_depart,$date_retour,$finance_mobilite,$soutient_uea,$status,$user_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Demande envoyée avec succès.";
            $stmt->close();
            header("Location: Demande-Bourse.php");
            exit;
        } else {
            $_SESSION['message'] = "Erreur lors de l'envoi de la demande.";
            header("Location: Demande-Bourse.php");
            exit;
        }
    }
}

else if (isset($_POST["add_departement"])) {

    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté
    
    $faculte_id = $_POST['id_faculte'];
    $departement = mysqli_real_escape_string($con, $_POST['departement']);
    $designation = mysqli_real_escape_string($con, $_POST['designation']);

    
    $sql_insert = "INSERT INTO departement (id_faculte,nom,designation,id_user) 
    VALUES (?,?,?,?)";
    if ($stmt = $con->prepare($sql_insert)) {
        $stmt->bind_param("issi", $faculte_id,$departement,
        $designation, $user_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Departement ajouté avec succès.";
            $stmt->close();
            header("Location: departement.php");
            exit;
        } else {
            $_SESSION['message'] = "Erreur lors de l'ajout du departement.";
            header("Location: departement.php");
            exit;
        }
    }
}

else if (isset($_POST["add_fac"])) {

    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté
    
    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $designation = mysqli_real_escape_string($con, $_POST['designation']);

    
    $sql_insert = "INSERT INTO faculte (nom,designation,id_user) 
    VALUES (?,?,?)";
    if ($stmt = $con->prepare($sql_insert)) {
        $stmt->bind_param("ssi", $nom,
        $designation, $user_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Faculté ajoutée avec succès.";
            $stmt->close();
            header("Location: faculte.php");
            exit;
        } else {
            $_SESSION['message'] = "Erreur lors de l'ajout de la faculté.";
            header("Location: faculte.php");
            exit;
        }
    }
}