<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users 
    WHERE username='$username' 
    AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['role'] = $data['role'];
        $_SESSION['username'] = $data['username'];

        if($data['role'] == 'fleet_manager'){
            header("Location: fleet_manager/dashboard.php");
            exit;
        }

        elseif($data['role'] == 'teknisi'){
            header("Location: teknisi/dashboard.php");
            exit;
        }

        else{
            header("Location: driver/dashboard.php");
            exit;
        }

    }else{
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Fleet Maintenance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    background:linear-gradient(135deg,#ff4fa3,#ff7ac6,#7ee8a3,#34d399);
background-size:400% 400%;
animation:bggradient 10s ease infinite;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    width:400px;
    background:rgba(255,255,255,0.15);
backdrop-filter:blur(14px);
border:1px solid rgba(255,255,255,0.3);
    padding:40px;
    border-radius:20px;
    box-shadow:0 8px 35px rgba(0,0,0,0.25);
    animation:fade 0.7s ease;
}

@keyframes fade{
    @keyframes bggradient{

    0%{
        background-position:0% 50%;
    }

    50%{
        background-position:100% 50%;
    }

    100%{
        background-position:0% 50%;
    }

}
    from{
        opacity:0;
        transform:translateY(20px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

.logo{
    text-align:center;
    margin-bottom:25px;
}

.logo i{
    font-size:55px;
    color:#ff4fa3;
}

.logo h2{
    margin-top:10px;
    color:#1e293b;
    font-weight:bold;
}

.form-label{
    font-weight:bold;
    color:#334155;
}

.form-control{
    height:50px;
    border-radius:14px;
    border:none;
    background:rgba(255,255,255,0.85);
}

.form-control:focus{
    box-shadow:none;
    border:1px solid #2563eb;
}

.btn-login{
    width:100%;
    height:50px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#ff4fa3,#34d399);
    color:white;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

.btn-login:hover{
    background:linear-gradient(135deg,#ff2f92,#10b981);
}

.error{
    background:#fee2e2;
    color:#dc2626;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    text-align:center;
}

.footer{
    text-align:center;
    margin-top:20px;
    color:#64748b;
    font-size:14px;
}

.title-login{

    margin-top:15px;

    font-size:32px;

    font-weight:bold;

    color:white;

    letter-spacing:1px;

}

.subtitle-login{

    color:rgba(255,255,255,0.85);

    font-size:14px;

    margin-top:5px;

}

/* ICON GRADIENT */
.logo i{

    font-size:60px;

    background:linear-gradient(
    135deg,
    #ff4fa3,
    #34d399
    );

    -webkit-background-clip:text;

    -webkit-text-fill-color:transparent;

}

</style>

</head>
<body>

<div class="login-box">

    <div class="logo">
        <i class="fa-solid fa-truck"></i>
        <h2 class="title-login">
    Sistem Transportasi
</h2>

<p class="subtitle-login">
    Tracking & Maintenance Kendaraan Operasional
</p>
    </div>

    <?php if(isset($error)){ ?>
        <div class="error">
            <?= $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">
                Username
            </label>

            <input type="text"
            name="username"
            class="form-control"
            placeholder="Masukkan username"
            required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                Password
            </label>

            <input type="password"
            name="password"
            class="form-control"
            placeholder="Masukkan password"
            required>
        </div>

        <button type="submit"
        name="login"
        class="btn-login">

            <i class="fa-solid fa-right-to-bracket"></i>
            Login

        </button>

    </form>

    <div class="footer">
        Sistem Tracking Maintenance Kendaraan
    </div>

</div>

</body>
</html>
```
