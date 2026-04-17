<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manesu</title>

    <link href="<?= base_url('assets/sbadmin2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/sbadmin2/css/sb-admin-2.min.css') ?>" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #224abe);
        }

        .login-card {
            border-radius: 15px;
            overflow: hidden;
        }

        .login-header {
            background: #4e73df;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .login-header h4 {
            margin: 0;
            font-weight: bold;
            font-size: 18px;
        }

        .login-header small {
            font-size: 12px;
        }

        .form-control {
            border-radius: 10px;
            padding-left: 40px;
            height: 45px;
            font-size: 14px;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            top: 12px;
            left: 12px;
            color: #aaa;
        }

        .toggle-password {
            position: absolute;
            right: 40px;
            top: 5px;
            cursor: pointer;
            color: #160e0e;
        }

        .btn-login {
            border-radius: 10px;
            font-weight: bold;
            height: 45px;
            font-size: 14px;
        }

        /* MOBILE OPTIMIZATION */
        @media (max-width: 576px) {
            .login-header {
                padding: 15px;
            }

            .login-header h4 {
                font-size: 16px;
            }

            .card-body {
                padding: 20px 15px;
            }

            .form-control {
                font-size: 13px;
                height: 42px;
            }

            .btn-login {
                height: 42px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-lg-5 col-md-7 col-12">

            <div class="card shadow-lg login-card">

                <!-- HEADER -->
                <div class="login-header">
                    <h4>📄 Manajemen Persuratan</h4>
                    <small>Silakan login untuk melanjutkan</small>
                </div>

                <div class="card-body">

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('auth/proses') ?>">

                        <!-- USERNAME -->
                        <div class="form-group input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="username" class="form-control"
                                   placeholder="Username" required>
                        </div>

                        <!-- PASSWORD -->
                        <div class="form-group input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" id="password"
                                   class="form-control" placeholder="Password" required>

                            <span class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </span>
                        </div>

                        <!-- BUTTON -->
                        <button class="btn btn-primary btn-block btn-login">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>