<?php
include(__DIR__ . "/../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../stock.php");
    exit();
}

include(__DIR__ . "/../partials/header.php");
//include("../partials/navbar.php");

$res = $conn->query("
    SELECT movimentos.*, produtos.nome 
    FROM movimentos 
    LEFT JOIN produtos 
    ON movimentos.produto_id = produtos.id
    ORDER BY movimentos.data DESC
");

if (!$res) {
    die("Erro SQL: " . $conn->error);
}
?>

<div class="container">

<h2>Histórico</h2>

<table>
<tr>
    <th>Produto</th>
    <th>Ação</th>
    <th>Data</th>
</tr>

<?php while ($row = $res->fetch_assoc()): 

    switch($row['tipo']) {
        case "entrada":
            $tipo = "Entrada";
            break;
        case "emprestado":
            $tipo = "Emprestado";
            break;
        case "devolvido":
            $tipo = "Devolvido";
            break;
        case "criado":
            $tipo = "Produto criado";
            break;
        case "ajuste":
            $tipo = "Ajuste de Stock";
            break;
        case "eliminado":
            $tipo = "Produto eliminado";
            break;

        default:
            $tipo = $row['tipo'];
    }

    $produto = $row['nome'] ?? 'Produto eliminado';
?>

<tr>
    <td><?= $produto ?></td>
    <td><?= $tipo ?></td>
    <td><?= $row['data'] ?></td>
</tr>

<?php endwhile; ?>

</table>

</div>