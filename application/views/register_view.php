<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>

    <link href="<?= base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css'); ?>" rel="stylesheet">
</head>

<body style="background:#f0f0f0;">

<div class="container" style="margin-top:80px;">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">

            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title">Register Akun</h3>
                </div>

                <div class="panel-body">
                    <form action="<?= base_url('Auth/register'); ?>" method="post">

                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="form-group">
                             <label>Password</label>
                             <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Daftar</button>

                        <p class="text-center" style="margin-top:10px;">
                            Sudah punya akun? <a href="<?= base_url('Auth'); ?>">Login</a>
                        </p>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
