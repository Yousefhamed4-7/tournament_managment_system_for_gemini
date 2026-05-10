<?php $title = "Login";
include "compo/header.php"; ?>
<h1>Login</h1>
<div class="container">

    <select class="form-select" name="choice" id="choice">
        <option selected value="individual">Individual</option>
        <option value="teams">Teams</option>
        <option value="admin">Admin</option>
    </select>
    <div class="teams mt-5">
        <form action="/login" method="post">
            <label class="form-label" for="teamname">Team Name: </label>
            <input class="form-control" type="text" required name="teamname" id="teamname">
            <input type="hidden" name="teams" value="teams">
            <input class="btn btn-primary mt-3" type="submit" value="Login">
        </form>
    </div>

    <div class="individual mt-5">
        <form action="/login" method="post">
            <label class="form-label" for="name">Username</label>
            <input class="form-control" type="text" required name="username" id="name">
            <input type="hidden" name="individual" value="individual">
            <input class="btn btn-primary mt-3" type="submit" value="Login">
        </form>
    </div>

    <div class="admin mt-5">
        <form action="/login" method="post">
            <label class="form-label" for="name">Username</label>
            <input class="form-control" type="text" required name="username" id="name">
            <label class="form-label" for="passowrd">Password: </label>
            <input class="form-control" type="text" required name="passowrd" id="passowrd">
            <input type="hidden" name="admin" value="admin">
            <input class="btn btn-primary mt-3" type="submit" value="Login">
        </form>
    </div>
</div>
<script>
    selectelement = document.querySelector("select");
    individualelement = document.querySelector(".individual");
    teamselement = document.querySelector(".teams");
    adminelement = document.querySelector(".admin");
    teamselement.style.display = "none";
    adminelement.style.display = "none";
    selectelement.onchange = (element) => {
        if (selectelement.value == "teams") {
            individualelement.style.display = "none";
            adminelement.style.display = "none";
            teamselement.style.display = "block";
        } else if (selectelement.value == "admin") {
            teamselement.style.display = "none";
            individualelement.style.display = "none";
            adminelement.style.display = "block";
        } else {
            teamselement.style.display = "none";
            adminelement.style.display = "none";
            individualelement.style.display = "block";
        }
    }
</script>
<?php include "compo/footer.php" ?>