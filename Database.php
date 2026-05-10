<?php

ob_start();
class Database
{
    /*
    @param tesstasdads

    */
    public  $conn;
    public function __construct()
    {
        $this->conn = mysqli_connect("localhost", "root", "", "tournament");
    }

    public function exceeded_teams()
    {
        return $this->conn->query("select count(*) as number from teams;")->fetch_assoc()["number"] == 4;
    }

    public function exceeded_contestants()
    {
        return $this->conn->query("select count(*)  as number from contestants;")->fetch_assoc()["number"] == 20;
    }

    public function get_contestants()
    {
        return $this->conn->query("select * from contestant");
    }

    public function get_events()
    {
        return $this->conn->query("select* from events")->fetch_all(MYSQLI_ASSOC);
    }

    public function query($query)
    {
        return $this->conn->query($query);
    }
    public function contestantwinner()
    {
        return $this->conn->query("select * from contestants where points >= 90")->num_rows > 0;
    }

    public function teamwinner()
    {
        return $this->conn->query("select * from teams where team_points >= 90")->num_rows > 0;
    }
}
