<?php


include('dbConnect.php');

session_start();
if (!isset($_SESSION['aid'])) {
    header('location:admin_login.php');
    exit;
}

if(isset($_REQUEST['status'])){
    $status = $_REQUEST['status'];
    $id = $_REQUEST['id'];

    $sql = "update candidates set approve_status=:status where id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':status',$status);
    $stmt->bindParam(":id",$id);
    $stmt->execute();
    header("location:user_cand.php");
}

?>