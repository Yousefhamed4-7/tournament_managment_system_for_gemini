<?php if ($_SESSION["error"] ?? null) : ?>
    <div class="container-fluid text-center">
        <div class="alert alert-<?= $_SESSION["error"]["type"] ?? "" ?>">
            <strong><?= $_SESSION["error"]["message"] ?></strong>
        </div>
    </div>
<?php endif ?>