<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Mencari user di database
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username' AND password = '$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        header("Location: index.php");
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTH SYSTEM | BANG MAUL RENTAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@600;800&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --cyan: #00f7ff; --dark: #0b0c10; --grey: #1f2833; }
        
        body {
            background: radial-gradient(circle at center, #1f2833 0%, #0b0c10 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Rajdhani', sans-serif;
            overflow: hidden;
            color: white;
        }

        /* Background Grid Effect */
        body::before {
            content: "";
            position: absolute;
            width: 200%;
            height: 200%;
            background-image: linear-gradient(rgba(0, 247, 255, 0.05) 1px, transparent 1px), 
                              linear-gradient(90deg, rgba(0, 247, 255, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            transform: perspective(500px) rotateX(60deg) translateY(-20%);
            z-index: -1;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            from { transform: perspective(500px) rotateX(60deg) translateY(0); }
            to { transform: perspective(500px) rotateX(60deg) translateY(50px); }
        }

        .login-card {
            background: rgba(31, 40, 51, 0.6);
            backdrop-filter: blur(10px);
            border: 2px solid var(--cyan);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 30px rgba(0, 247, 255, 0.2), inset 0 0 15px rgba(0, 247, 255, 0.1);
            text-align: center;
            position: relative;
        }

        .login-card::after {
            content: "";
            position: absolute;
            top: -5px; left: -5px; right: -5px; bottom: -5px;
            border-radius: 22px;
            background: var(--cyan);
            z-index: -1;
            opacity: 0.1;
            filter: blur(10px);
        }

        .brand-icon {
            font-size: 50px;
            color: var(--cyan);
            filter: drop-shadow(0 0 10px var(--cyan));
            margin-bottom: 10px;
        }

        h2 {
            font-family: 'Oxanium', cursive;
            font-weight: 800;
            letter-spacing: 4px;
            color: white;
            margin-bottom: 30px;
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cyan);
            font-size: 1.2rem;
        }

        .form-control {
            background: rgba(11, 12, 16, 0.8);
            border: 1px solid var(--grey);
            border-radius: 10px;
            color: white;
            padding: 12px 12px 12px 45px;
            transition: 0.4s;
        }

        .form-control:focus {
            background: #0b0c10;
            border-color: var(--cyan);
            box-shadow: 0 0 15px rgba(0, 247, 255, 0.3);
            color: white;
        }

        .btn-decrypt {
            background: transparent;
            border: 2px solid var(--cyan);
            color: var(--cyan);
            font-family: 'Oxanium';
            font-weight: 700;
            letter-spacing: 2px;
            padding: 12px;
            width: 100%;
            border-radius: 10px;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }

        .btn-decrypt:hover {
            background: var(--cyan);
            color: #000;
            box-shadow: 0 0 25px var(--cyan);
        }

        .alert-cyber {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid red;
            color: #ff4d4d;
            font-size: 0.85rem;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="login-card shadow-lg">
        <i class='bx bxs-shield-quarter brand-icon'></i>
        <h2>SYSTEM AUTH</h2>

        <?php if(isset($error)): ?>
            <div class="alert-cyber">
                <i class='bx bx-error-alt'></i> ACCESS DENIED: Invalid Credentials.
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <i class='bx bx-user'></i>
                <input type="text" name="username" class="form-control" placeholder="IDENTIFICATION ID" required autocomplete="off">
            </div>
            
            <div class="form-group">
                <i class='bx bx-lock-open-alt'></i>
                <input type="password" name="password" class="form-control" placeholder="ACCESS KEYCODE" required>
            </div>

            <button type="submit" name="login" class="btn btn-decrypt">
                <i class='bx bx-key'></i> DECRYPT & LOGIN
            </button>
        </form>

        <p class="mt-4 mb-0 text-secondary small" style="letter-spacing: 1px;">
            <i class='bx bx-fingerprint'></i> CREATE BY M.MAULANA IKHLAS
        </p>
    </div>

</body>
</html>