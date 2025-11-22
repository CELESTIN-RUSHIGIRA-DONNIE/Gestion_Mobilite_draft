<?php
include("conf/dbcon.php");

if (isset($_POST["forgot"])) {
    
    $email = $_POST["email"];
    $token = bin2hex(random_bytes(16));
    $token_hash = hash("sha256", $token);

    $expiry = date("Y-m-d H:i:s", time() +60 * 30);

    $sql = "UPDATE agents SET reset_token_hash = ?, reset_token_expires_at = ? WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $token_hash, $expiry, $email);
    $stmt->execute();
    
    if($con->affected_rows) {         
    }

}
