<?php
function route()
{
    $uri = parse_url($_SERVER["REQUEST_URI"])["path"];
    $routes_path = [
        "/" => "components/index.php",
        "/register" => "components/register.php",
        "/login" => "components/login.php",
        "/logout" => "components/logout.php",
        "/joinevent" => "components/joinevent.php",
        "/leaderboard" => "components/leaderboard.php",
        "/configevents" => "components/configevents.php",
        "/viewevent" => "components/viewevent.php",
    ];

    if (array_key_exists($uri, $routes_path)) {
        require $routes_path[$uri];
    } else {
        require "components/error.php";
    }
}
route();
