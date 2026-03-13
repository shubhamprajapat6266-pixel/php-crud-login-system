<?php
session_start();

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<style>
body{ background:#f4f6f9; }
.card{ margin-top:60px; border-radius:15px; }

</style>
  </head>
  <body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow p-4">
                <div class="card-body">
                <h3 class="text-center">Create Account</h3>
                <?php if(isset($_SESSION['success'])) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong><?=$_SESSION['success'] ?? '' ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <form action="register_process.php" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name"  name="name" value="<?= $_SESSION['old']['name'] ?? ''?>">
                        <small class="text-danger"><?= $_SESSION['error']['nameErr'] ?? ''?></small>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email"  name="email" value="<?= $_SESSION['old']['email'] ?? ''?>" aria-describedby="emailHelp">
                        <small class="text-danger"><?= $_SESSION['error']['emailErr'] ?? ''?></small>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" value="">
                        <small class="text-danger"><?= $_SESSION['error']['passwordErr'] ?? ''?></small>
                    </div>
                    <div class="mb-3">
                        <label for="cpassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="cpassword" name="cpassword" value="">
                        <small class="text-danger"><?= $_SESSION['error']['cpasswordErr'] ?? ''?></small>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Register</button>
                </form>
                <?php 
                unset($_SESSION['error']);
                unset($_SESSION['old']);
                unset($_SESSION['success']);
                ?>
                </div>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>