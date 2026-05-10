<?php
$id = $_GET["id"];
$db = new Database();
$event = $db->query("select * from events where id = " . $id)->fetch_assoc();
$participant = ($event["type_id"] == "2") ? $db->query("select * from teams join entries on teams.id = entries.team_id where event_id = " . $id)->fetch_all(MYSQLI_ASSOC) : $db->query("select * from contestants join entries on contestants.id = entries.contestant_id where event_id = " . $id)->fetch_all(MYSQLI_ASSOC);
require "views/viewevent.view.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"];
    $type = $_POST["type"];
    if (empty($action) or empty($type)) {
        $error = ["type" => "info", "message" => "Please Don't Leave Out Blank Data"];
        $_SESSION["error"] = $error;
        header("Refresh:0");
        ob_end_flush();
        die();
    }
    if ($action == "delete") {
        $participantid = $_POST["id"];
        if ($type == "teams") {
            $error = ["type" => "info", "message" => "Succefully Removed Team From the Event"];
            $_SESSION["error"] = $error;
            $db->query("delete from entries where team_id = " . $participantid . " and event_id = " . $id);
            header("Refresh:0");
            ob_end_flush();
            die();
        } elseif ($type == "individual") {
            $error = ["type" => "info", "message" => "Succefully Removed Contestant From the Event"];
            $_SESSION["error"] = $error;
            $db->query("delete from entries where contestant_id = " . $participantid . " and event_id = " . $id);
            header("Refresh:0");
            ob_end_flush();
            die();
        } else {
            $error = ["type" => "danger", "message" => "Something Went Wrong"];
            $_SESSION["error"] = $error;
            header("Refresh:0");
            ob_end_flush();
            die();
        }
    } elseif ($action == "assign") {
        $participantid = $_POST["id"];
        $points = $_POST["points"];
        if (empty($points) or empty($participantid)) {
            $error = ["type" => "info", "message" => "Please Don't Leave Out Blank Data"];
            $_SESSION["error"] = $error;
            header("Refresh:0");
            ob_end_flush();
            die();
        }
        if ($type == "teams") {
            $score = $db->query("select team_points from teams where id = $participantid")->fetch_assoc()["team_points"];
            $points += $score;
            $error = ["type" => "info", "message" => "Succefully Changed teams points to $points"];
            $_SESSION["error"] = $error;
            $db->query("update teams set team_points = $points where id = $participantid");
            header("Refresh:0");
            ob_end_flush();
            die();
        } elseif ($type == "individual") {
            $score = $db->query("select points from contestants where id = $participantid")->fetch_assoc()["points"];
            $points += $score;
            $error = ["type" => "info", "message" => "Succefully Changed Contestant points to $points"];
            $_SESSION["error"] = $error;
            $db->query("update contestants  set points = $points where id =$participantid");
            header("Refresh:0");
            ob_end_flush();
            die();
        } else {
            $error = ["type" => "danger", "message" => "Something Went Wrong"];
            $_SESSION["error"] = $error;
            header("Refresh:0");
            ob_end_flush();
            die();
        }
    }
}
