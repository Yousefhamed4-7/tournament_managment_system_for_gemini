<?php
include "views/login.view.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $teams = $_POST["teams"] ?? null;
    $individual =  $_POST["individual"] ?? null;
    $admin =  $_POST["admin"] ?? null;
    if ($individual) {
        $username = $_POST["username"] ?? null;
        Isempty("/login", $username);
        $name = $db->query("select * from contestants where name = '$username'");
        if ($name->num_rows > 0) {
            $_SESSION["loggedin"] = true;
            $_SESSION["user_id"] = $db->query("select * from contestants where name = '$username'")->fetch_assoc()["id"];
            header("location: /");
            ob_end_flush();
        } else {
            $error = ["type" => "warning", "message" => "No Username Matched."];
            $_SESSION["error"] = $error;
            header("location: /login");
            ob_end_flush();
        }
    }
    if ($teams) {
        $teamname = $_POST["teamname"] ?? null;
        Isempty("/login", $teamname);
        $name = $db->query("select * from teams where team_name = '$teamname'");
        if ($name->num_rows > 0) {
            $_SESSION["loggedin"] = true;
            $_SESSION["team_id"] = $db->query("select * from  teams  where team_name = '$teamname'")->fetch_assoc()["id"];
            header("location: /");
            ob_end_flush();
        } else {
            $error = ["type" => "warning", "message" => "No Team_Name Matched."];
            $_SESSION["error"] = $error;
            header("location: /login");
            ob_end_flush();
        }
    }
    if ($admin) {
        $username = $_POST["username"] ?? null;
        $password = $_POST["passowrd"] ?? null;
        Isempty("/login", $username, $password);
        $name = $db->query("select * from admin where name = '$username'");
        if ($name->num_rows > 0) {
            if (password_verify($password, $name->fetch_assoc()["password"])) {
                $_SESSION["loggedin"] = true;
                $_SESSION["admin_id"] = $db->query("select * from admin where name = '$username'")->fetch_assoc()["id"];
                header("location: /");
                ob_end_flush();
            }
        } else {
            $error = ["type" => "warning", "message" => "Sorry Wrong Information."];
            $_SESSION["error"] = $error;
            header("location: /login");
            ob_end_flush();
        }
    }
}
