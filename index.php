<?php
// login.php

// 1) Conexão
$mysqli = new mysqli("localhost", "root", "root", "login_db");
if ($mysqli->connect_errno) {
    die("Erro de conexão: " . $mysqli->connect_error);
}

session_start();

// 2) Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// 3) Login
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["username"] ?? "";
    $pass = $_POST["password"] ?? "";

    $stmt = $mysqli->prepare("SELECT pk, username, senha FROM usuarios WHERE username=? AND senha=?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    $dados = $result->fetch_assoc();
    $stmt->close();

    if ($dados) {
        $_SESSION["user_pk"] = $dados['pk'];
        $_SESSION["username"] = $dados["username"];
        header("Location: index.php");
        exit;
    } else {
        $msg = "Usuário ou senha incorretos!";
    }
}
?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Login Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php if (!empty($_SESSION["user_pk"])): ?>
        <div class="dentro">
            <h3>Bem-vindo, <?= $_SESSION["username"] ?>!</h3>
            <h2>Sessão ativa.</h2>

            <h4>Aulas da semana:</h4>
            <div class="aulas">

                <ul>
                    <p>Segunda-Feira:</p>
                    <li>Matemática - 07:30</li>
                    <li>Matemática - 08:15</li>
                    <li>Português - 09:00</li>
                    <li>Intervalo - 09:45</li>
                    <li>Química - 10:15</li>
                    <li>Física - 10:20</li>
                </ul>

                <ul>
                    <p>Terça-Feira:</p>
                    <li>Português - 07:30</li>
                    <li>Geografia - 08:15</li>
                    <li>Português - 09:00</li>
                    <li>Intervalo - 09:45</li>
                    <li>Geografia - 10:15</li>
                    <li>Filosofia - 10:20</li>
                </ul>

                <ul>
                    <p>Quarta-Feira:</p>
                    <li>Filosofia - 07:30</li>
                    <li>Matemática - 08:15</li>
                    <li>Matemática - 09:00</li>
                    <li>Intervalo - 09:45</li>
                    <li>História - 10:15</li>
                    <li>História - 10:20</li>
                </ul>

                <ul>
                    <p>Quinta-Feira:</p>
                    <li>Biologia - 07:30</li>
                    <li>Física - 08:15</li>
                    <li>Português - 09:00</li>
                    <li>Intervalo - 09:45</li>
                    <li>Física - 10:15</li>
                    <li>Biologia - 10:20</li>
                </ul>

                <ul>
                    <p>Sexta-Feira:</p>
                    <li>Inglês - 07:30</li>
                    <li>Português - 08:15</li>
                    <li>Redação - 09:00</li>
                    <li>Intervalo - 09:45</li>
                    <li>Química - 10:15</li>
                    <li>Matemática - 10:20</li>
                </ul>
            </div>
        </div>

        <div class="sair">
            <p><a href="?logout=1">Sair</a></p>
        </div>

    <?php else: ?>
        <div class="card">
            <h3>Login</h3>
            <?php if ($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>
            <form method="post">
                <input type="text" name="username" placeholder="Usuário" required>
                <input type="password" name="password" placeholder="Senha" required>
                <p><small>Dica: cesar / 123</small></p>
                <button type="submit">Entrar</button>
            </form>
        </div>
    <?php endif; ?>

</body>

</html>