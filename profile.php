<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profile</title>

<link rel="stylesheet" href="assets/style.css">

<style>

.profile-box{

    width:400px;

    margin:auto;

    margin-top:60px;

    text-align:center;

}

.profile-icon{

    font-size:90px;

    margin-bottom:20px;

}

.profile-info{

    margin-top:20px;

}

.profile-info h2{

    margin-bottom:10px;

}

.profile-info p{

    color:white;

    font-size:18px;

}

</style>

</head>
<body>

<div class="profile-box">

    <div class="card">

        <div class="profile-icon">
            👤
        </div>

        <div class="profile-info">

            <h2>Profile User</h2>

            <p>
                Username :
                <b>
                    <?= $_SESSION['role']; ?>
                </b>
            </p>

            <p>
                Role :
                <b>
                    <?= $_SESSION['role']; ?>
                </b>
            </p>

        </div>

        <br>

        <a href="javascript:history.back()">

            <button>
                ⬅ Kembali
            </button>

        </a>

    </div>

</div>

</body>
</html>
