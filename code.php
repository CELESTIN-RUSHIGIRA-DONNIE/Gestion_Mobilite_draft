<?php
error_reporting(E_ALL); 
ini_set("display_errors", 1);
session_start();
include("conf/dbcon.php");

if (isset($_POST['register'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $matricule = mysqli_real_escape_string($con, $_POST['matricule']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);

    if ($password == $confirm_password) {
        // Vérifier dans table_agent que le couple existe
        $stmt = $con->prepare("SELECT email, password FROM agents WHERE matricule = ?");
        $stmt->bind_param("s", $matricule);
        $stmt->execute();
        $stmt->bind_result($email_db, $password_db);
        if ($stmt->fetch()) {
            if (!empty($email_db) && !empty($password_db)) {
                $_SESSION['message'] = "Un compte existe déjà pour ce matricule ou mail.";
                header('Location: register.php');
                exit(0);
            }
        } else {
            $_SESSION['message'] = "Le matricule n'existe pas.";
            header('Location: register.php');
            exit(0);
        }
        $stmt->close();

        // Insertion
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $con->prepare("UPDATE agents SET email = ?, password = ? WHERE matricule = ?");
        $stmt->bind_param("sss", $email, $passwordHash, $matricule);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Inscription réussie";
            header('Location: login.php');
            exit(0);
        } else {
            $_SESSION['message'] = "Erreur lors de la création du compte";
            header('Location: register.php');
            exit(0);
        }
    } else {
        $_SESSION['message'] = "Les mots de passe ne correspondent pas";
        header('Location: register.php');
        exit(0);
    }
} 
else if (isset($_POST['login'])) {

    $matricule = mysqli_real_escape_string($con, $_POST['matricule']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    //on va juste vérifier le mot de passe après avoir récupéré le hash

    $login_query = "SELECT * FROM agents WHERE matricule = '$matricule' LIMIT 1";
    $login_query_run = mysqli_query($con, $login_query);

    if (mysqli_num_rows($login_query_run) > 0) {
        $userdata = mysqli_fetch_array($login_query_run);

        //Récupère le mot de passe haché depuis la base de données
        $hashed_password = $userdata['password'];

        //Vérifie si le mot de passe saisi correspond au hash
        if (password_verify($password, $hashed_password)) {

            $user_id = $userdata['id'];
            $nom = $userdata['nom'];
            $postnom = $userdata['postnom'];
            $prenom = $userdata['prenom'];
            $email = $userdata['email'];
            $role = $userdata['role'];
            $image = $userdata['photo'];

            $_SESSION['auth_user'] = [
                'id' => $user_id,
                'nom' => $nom,
                'postnom' => $postnom,
                'prenom' => $prenom,
                'email' => $email,
                'photo' => $image,
                'role' => $role
            ];

            // Vérification du profil
            // $profil_incomplet = empty($user['nom']) || empty($user['postnom']) || empty($user['prenom']) || empty($user['photo']);
            // $profil_incomplet = empty($nom) || empty($postnom) || empty($userdata['prenom']) || empty($image);



            //Redirection selon le rôle
            if ($role == 'sgr') {
                $_SESSION['message'] = "Bienvenue SGR";
                header("Location: index.php");
            }
            else if ($role == 'doyen') {
                $_SESSION['message'] = "Bienvenue DOYEN";
                header("Location: index.php");
            }
            else if ($role == 'sgac') {
                $_SESSION['message'] = "Bienvenue SGAC";
                header("Location: index.php");
            }
            else if ($role == 'rectorat') {
                $_SESSION['message'] = "Bienvenue RECTORAT";
                header("Location: index.php");
            }
            else {
                $_SESSION['message'] = "Bienvenue Utilisateur";
                header("Location: index.php");
            }
            exit(0);

        } else {
            $_SESSION['message'] = "Mot de passe incorrect";
            header("Location: login.php");
            exit(0);
        }

    } else {
        $_SESSION['message'] = "Matricule introuvable";
        header("Location: login.php");
        exit(0);
    }
} 
else if (isset($_POST["add_profile"])) {

    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté

    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $postnom = mysqli_real_escape_string($con, $_POST['postnom']);
    $prenom = mysqli_real_escape_string($con, $_POST['prenom']);
    $sexe = mysqli_real_escape_string($con, $_POST['sexe']);
    $date = mysqli_real_escape_string($con, $_POST['date']);
    $adress = mysqli_real_escape_string($con, $_POST['adress']);
    $id_faculte = mysqli_real_escape_string($con, $_POST['id_faculte']);
    $id_departement = mysqli_real_escape_string($con, $_POST['id_departement']);
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // Vérification de l'image
    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
    $file_extension = pathinfo($image, PATHINFO_EXTENSION);
    if (!in_array($file_extension, $allowed_extensions)) {
        $_SESSION['message'] = "Format d'image non valide";
        header("Location: profile.php");
        exit(0);
    }

    // Insertion dans la base de données
    $stmt = $con->prepare("UPDATE agents SET nom = ?, postnom = ?, prenom = ?, sexe = ?, date_nais = ?, adress = ?, id_faculte=?, id_departement=?, photo = ? WHERE id = ?");
    $stmt->bind_param("ssssssiisi", $nom, $postnom, $prenom, $sexe, $date, $adress, $id_faculte, $id_departement, $image, $user_id);
    if ($stmt->execute()) {
        move_uploaded_file($image_tmp, "uploads/" . $image);

        //Met à jour les infos dans la session pour affichage immédiat
        $_SESSION['auth_user']['nom'] = $nom;
        $_SESSION['auth_user']['postnom'] = $postnom;
        $_SESSION['auth_user']['prenom'] = $prenom;
        $_SESSION['auth_user']['email'] = $email;
        $_SESSION['auth_user']['photo'] = $image; //ici on remplace le photo par defaut a la nouvelle 

        $_SESSION['message'] = "Profil mis à jour avec succès";
        header("Location: profile.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Erreur lors de la mise à jour du profil";
        header("Location: profile.php");
        exit(0);
    }
} 

else if (isset($_POST["ver_doyen"])) {
    
    $id_ut = $_POST["ver_doyen"];
    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté

    $query = "UPDATE demande_bourse SET ver_doyen='verify', date_ver_doyen=NOW(), id_doyen=$user_id WHERE id_ut_bour_fk='$id_ut'";
    $query_run = mysqli_query($con, $query);
    if ($query_run) {
        $_SESSION['message'] = "Verification reussi";
        header('Location: view-demande-doyen.php');
        exit(0);
    } else {
        $_SESSION['message'] = "something is wrong";
        header('Location: view-demande.php');
        exit(0);
    }
}

else if (isset($_POST["ver_sgr"])) {
    $id_ut = $_POST["ver_sgr"];
    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté

    $query = "UPDATE demande_bourse SET ver_sgr='verify', date_ver_sgr=NOW(), id_sgr=$user_id  WHERE id_ut_bour_fk='$id_ut'";
    $query_run = mysqli_query($con, $query);
    if ($query_run) {
        $_SESSION['message'] = "Verify Successfully";
        header('Location: view-demande.php');
        exit(0);
    } else {
        $_SESSION['message'] = "something is wrong";
        header('Location: view-demande.php');
        exit(0);
    }
}

else if (isset($_POST["ver_sgac"])) {

    $id_ut = $_POST["ver_sgac"];
    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté

    $query = "UPDATE demande_bourse SET ver_sgac='verify', date_ver_sgac=NOW(), id_sgac=$user_id  WHERE id_ut_bour_fk='$id_ut'";
    $query_run = mysqli_query($con, $query);
    if ($query_run) {
        $_SESSION['message'] = "Verification reussi";
        header('Location: view-demande.php');
        exit(0);
    } else {
        $_SESSION['message'] = "something is wrong";
        header('Location: view-demande.php');
        exit(0);
    }
}

else if (isset($_POST["ver_rectorat"])) {
    $id_ut = $_POST["ver_rectorat"];
    $user_id = $_SESSION['auth_user']['id']; // ID de l'utilisateur connecté

    $query = "UPDATE demande_bourse SET ver_rect='verify', date_ver_rect=NOW(), id_rect=$user_id  WHERE id_ut_bour_fk='$id_ut'";
    $query_run = mysqli_query($con, $query);
    if ($query_run) {
        $_SESSION['message'] = "Verification reussi";
        header('Location: view-demande.php');
        exit(0);
    } else {
        $_SESSION['message'] = "something is wrong";
        header('Location: view-demande.php');
        exit(0);
    }
}




