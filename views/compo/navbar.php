<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">
            <?php
            $db = new Database();
            if (array_key_exists("user_id", $_SESSION)) {
                echo $db->query("select name from contestants where id = " . $_SESSION["user_id"])->fetch_assoc()["name"];
            } elseif (array_key_exists("team_id", $_SESSION)) {
                echo $db->query("select team_name from teams where id = " . $_SESSION["team_id"])->fetch_assoc()["team_name"];
            } else if (array_key_exists("admin_id", $_SESSION)) {
                echo $db->query("select name from admin where id = " . $_SESSION["admin_id"])->fetch_assoc()["name"];
            } else {
                echo "Guest";
            }
            ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <?php if ($_SESSION["loggedin"] ?? null) : ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/leaderboard">LeaderBoard</a>
                    </li>
                    <?php if (array_key_exists("admin_id", $_SESSION)): ?>
                        <li class="nav-item"><a href="/configevents" class="nav-link">Config Events</a></li>
                    <?php endif ?>
                    <li class="nav-item d-block ms-lg-auto">
                        <a class="nav-link" href="/logout">Logout</a>
                    </li>
                </ul>
            <?php else : ?>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/register">Sign up</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Login</a>
                    </li>
                </ul>
            <?php endif ?>
        </div>
    </div>
</nav>