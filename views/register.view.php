<?php $title = "Register";
require "compo/header.php"; ?>
<h1>WELCOME TO REGISTER</h1>
<div class="container">

    <select class="form-select" name="choice" id="choice">
        <option value="teams">Teams</option>
        <option selected value="individual">Individual</option>
    </select>
    <div class="teams mt-5">
        <form class="form" action="/register" method="post">
            <label class="form-label" for="teamname">Team Name: </label>
            <input class="form-control" type="text" required name="teamname" id="teamname">

            <label class="form-label" for="member1">Member1: </label>
            <input class="form-control" required type="text" name="member1" id="member1">

            <label class="form-label" for="member2">Member2: </label>
            <input class="form-control" required type="text" name="member2" id="member2">

            <label class="form-label" for="member3">Member3: </label>
            <input class="form-control" required type="text" name="member3" id="member3">

            <label class="form-label" for="member4">Member4: </label>
            <input class="form-control" required type="text" name="member4" id="member4">

            <label class="form-label" for="member5">Member5: </label>
            <input class="form-control" required type="text" name="member5" id="member5">

            <input type="hidden" name="teams" value="teams">

            <input class="btn btn-primary mt-2" type="submit" value="Register">
        </form>
    </div>

    <div class="individual mt-5">
        <form class="form" action="/register" method="post">
            <label class="form-label" for="name">Username</label>
            <input class="form-control" required type="text" name="username" id="name">

            <input type="hidden" name="individual" value="individual">

            <input class="btn btn-primary mt-3" type="submit" value="Register">
        </form>
    </div>
</div>
<script>
    selectelement = document.querySelector("select");
    individualelement = document.querySelector(".individual");
    teamselement = document.querySelector(".teams");
    teamselement.style.display = "none";
    selectelement.onchange = (element) => {
        console.log(selectelement.value);
        if (selectelement.value == "teams") {
            individualelement.style.display = "none";
            teamselement.style.display = "block";
        } else {
            teamselement.style.display = "none";
            individualelement.style.display = "block";
        }
    }
</script>
<?php require "compo/footer.php"; ?>