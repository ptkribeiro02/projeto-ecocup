<?php
require "../db_connect.php";
include "includes/header.php";

$stmt = $conn->prepare("SELECT * FROM clientes ORDER BY nome_completo ASC");
$stmt->execute();

$result = $stmt->get_result();
$usuarios = $result->fetch_all(MYSQLI_ASSOC);
?>

<h1>Usuários</h1>

<table>
    <tr>
        <th>ID</th><th>Nome</th><th>Email</th><th>Tipo</th><th>Ações</th>
    </tr>

    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= $u['id_clientes'] ?></td>
            <td><?= $u['nome_completo'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['tipo_usuario'] ?></td>
            <td>
                <a class="button editar" href="editar_usuario.php?id=<?= $u['id_clientes'] ?>">Editar</a>

                <a class="button excluir"
                   href="excluir_usuario.php?id=<?= $u['id_clientes'] ?>"
                   onclick="return confirm('Tem certeza que deseja excluir?')">
                    Excluir
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include "includes/footer.php"; ?>
