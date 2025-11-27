<?php
require_once "includes/proteger_admin.php";
include "includes/header.php";
?>

<h1>Dashboard do Administrador</h1>

<nav class="menu-admin">
    <ul>
        <li><a href="usuarios.php">Gerenciar Usuários</a></li>
        <li><a href="logs.php">Ver Logs</a></li>
        <li><a href="../logout.php">Sair</a></li>
    </ul>
</nav>

<p>Selecione uma opção no menu acima.</p>

<?php include "includes/footer.php"; ?>
