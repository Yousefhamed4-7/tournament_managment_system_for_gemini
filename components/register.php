<?php

require "views/register.view.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $individual = $_POST["individual"]  ??  null;
    $teams = $_POST["teams"]  ??  null;
    if ($individual) {
        $username = htmlspecialchars($_POST["username"]);
        if (empty(trim($username))) {
            $error = ["type" => "warning", "message" => "Please Input A Username"];
            $_SESSION["error"] = $error;
            header("location: /register");
            ob_end_flush();
            die();
        }
        $name = $db->query("select * from contestants where name = '$username'");
        if ($name->num_rows > 0) {
            $error = ["type" => "warning", "message" => "Username Already Taken"];
            $_SESSION["error"] = $error;
            header("Location: /register");
            ob_end_flush();
        } elseif ($db->exceeded_contestants()) {
            $error = ["type" => "warning", "message" => "Sorry No More Entriess."];
            $_SESSION["error"] = $error;
            header("Location: /register");
            ob_end_flush();
        } else {
            $db->query("INSERT INTO `contestants` (`id`, `name`, `points`) VALUES (NULL, '$username', '0');");
            $_SESSION["loggedin"] = true;
            $_SESSION["user_id"] = $db->query("select id from contestants where name = '$username'")->fetch_assoc()["id"];
            header("Location: /");
            ob_end_flush();
        }
    }

    if ($teams) {
        $teamname = htmlspecialchars($_POST["teamname"]);
        $member1 = htmlspecialchars($_POST["member1"]);
        $member2 = htmlspecialchars($_POST["member2"]);
        $member3 = htmlspecialchars($_POST["member3"]);
        $member4 = htmlspecialchars($_POST["member4"]);
        $member5 = htmlspecialchars($_POST["member5"]);
        Isempty("/register", $teamname, $member1, $member2, $member3, $member4, $member5);
        $team = $db->query("select * from teams where team_name = '$teamname'");
        if ($team->num_rows > 0) {
            $error = ["type" => "danger", "message" => "Team Already Created"];
            $_SESSION["error"] = $error;
            header("Location: /register");
            ob_end_flush();
        } elseif ($db->exceeded_teams()) {
            $error = ["type" => "danger", "message" => "Sorry No More Entries."];
            $_SESSION["error"] = $error;
            header("Location: /register");
            ob_end_flush();
        } else {
            $db->query("INSERT INTO teams (`id`, `team_name`, `team_points`, `member1`, `member2`, `member3`, `member4`, `member5`) VALUES (null, '$teamname', '0', '$member1','$member2','$member3','$member4','$member5')");
            $_SESSION["team_id"] = $db->query("select id from teams where team_name = '$teamname'")->fetch_assoc()["id"];
            $_SESSION["loggedin"] = true;
            header("Location: /");
            ob_end_flush();
        }
    }
}
