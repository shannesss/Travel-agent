<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AMOURES Tour Operator</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: linear-gradient(rgba(0, 0, 0, .6),
                rgba(0, 0, 0, .6)),
            url('assets/img/travel-bg.jpg');
        background-size: cover;
        background-position: center;
        min-height: 100vh;
    }

    .login-card {
        border-radius: 15px;
        overflow: hidden;
    }

    .company-side {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        padding: 40px;
        backdrop-filter: blur(10px);
    }

    .login-side {
        background: white;
        padding: 40px;
    }

    .logo {
        width: 90px;
        margin-bottom: 20px;
    }

    .btn-login {
        background: #f9c400;
        border: none;
        color: black;
        font-weight: bold;
    }

    .btn-login:hover {
        background: #e6b400;
    }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-lg-10">

                <div class="card shadow-lg login-card">

                    <div class="row g-0">

                        <!-- Company Profile -->
                        <div class="col-md-6 company-side d-flex flex-column justify-content-center">

                            <img src="assets/img/logos/logoamouris.jpg" class="logo" alt="Logo">

                            <h2 class="fw-bold text-dark">
                                AMOURES TOUR OPERATOR
                            </h2>

                            <p class="text-secondary">
                                Temukan pengalaman perjalanan terbaik bersama kami.
                            </p>

                            <ul class="text-secondary">
                                <li>✈️ Paket Wisata Domestik & Internasional</li>
                                <li>🏝️ Destinasi Terbaik</li>
                                <li>🧑‍💼 Tour Guide Profesional</li>
                                <li>💰 Harga Kompetitif</li>
                                <li>🕒 Layanan 24 Jam</li>
                            </ul>
                        </div>

                        <!-- Form Login -->
                        <div class="col-md-6 login-side">

                            <div class="text-center mb-4">
                                <h3>Login Sistem</h3>
                                <p class="text-muted">
                                    Silakan masuk ke akun Anda
                                </p>
                            </div>

                            <form>

                                <div class="mb-3">
                                    <label>Username</label>
                                    <input type="text" class="form-control" placeholder="Masukkan username">
                                </div>

                                <div class="mb-3">
                                    <label>Password</label>
                                    <input type="password" class="form-control" placeholder="Masukkan password">
                                </div>

                                <a href="index.php" class="btn btn-login w-100">
                                    Login
                                </a>

                            </form>


                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>