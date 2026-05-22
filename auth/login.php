<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . "/../config/db.php");

if (isset($_SESSION['user'])) {

    echo "
    <script>
        window.location.href='../stock.php?page=dashboard';
    </script>
    ";

    exit();
}

if (isset($_POST['login'])) {

    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $sql = "
        SELECT * 
        FROM users 
        WHERE username='$user' 
        AND password='$pass'
    ";

    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {

        $_SESSION['user'] = $user;

        echo "
        <script>
            window.location.href='../stock.php?page=dashboard';
        </script>
        ";

        exit();

    } else {

        $erro = "Login inválido!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#f1f5f9;
            font-family:Arial,sans-serif;
            color:#0f172a;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box{
            width:350px;
            background:white;
            padding:35px;
            border-radius:15px;
            border:1px solid #dbeafe;
            box-shadow:0 0 20px rgba(0,0,0,0.08);
            animation:aparecer 0.4s ease;
        }

        @keyframes aparecer{

            from{
                opacity:0;
                transform:translateY(-15px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        h1{
            text-align:center;
            margin-bottom:5px;
            color:#1B4E8D;
        }

        .subtitle{
            text-align:center;
            margin-bottom:25px;
            color:#64748b;
            font-size:14px;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:10px;
            margin-bottom:15px;
            border-radius:10px;
            border:1px solid #cbd5e1;
            background:white;
            color:#0f172a;
            outline:none;
            transition:0.2s;
        }

        input:focus{
            border-color:#1B4E8D;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:10px;
            background:#1B4E8D;
            color:white;
            border:none;
            border-radius:10px;
            cursor:pointer;
            font-weight:bold;
            transition:0.2s;
        }

        button:hover{
            background:#163E70;
            transform:scale(1.02);
        }

        .erro{
            background:#fee2e2;
            color:#991b1b;
            padding:10px;
            border-radius:10px;
            margin-bottom:15px;
            text-align:center;
            border:1px solid #fecaca;
        }

    </style>

</head>

<body>

<div class="box">

    <h1>Stock System</h1>

    <p class="subtitle">
        Inicia sessão para continuar
    </p>

    <?php if (isset($erro)): ?>

        <div class="erro">
            <?= $erro ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input 
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input 
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button name="login">
            Entrar
        </button>

    </form>

</div>

</body>
</html>