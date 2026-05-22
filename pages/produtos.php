<?php
include(__DIR__ . "/../config/db.php");

if (!isset($_SESSION['user'])) {

    header("Location: /stock_SMAS/stock.php");
    exit();
}

include(__DIR__ . "/../partials/header.php");

$erro = "";
$sucesso = "";

if (isset($_POST['add'])) {

    $nome = trim($_POST['nome']);
    $qtd = (int)$_POST['quantidade'];

    if (empty($nome)) {

        $erro = "Nome inválido!";

    } elseif ($qtd <= 0) {

        $erro = "Quantidade inválida!";

    } else {

        $nome = mysqli_real_escape_string($conn, $nome);

        $user = $_SESSION['user'];

        $user_id = $conn->query("
            SELECT id
            FROM users
            WHERE username='$user'
        ")->fetch_assoc()['id'];

        for($i = 0; $i < $qtd; $i++){

            $sql = "
                INSERT INTO produtos
                (
                    nome,
                    status,
                    utilizador,
                    observacoes
                )

                VALUES

                (
                    '$nome',
                    'Disponível',
                    NULL,
                    ''
                )
            ";

            if(!$conn->query($sql)){

                die('Erro SQL: ' . $conn->error);
            }

            $produto_id = $conn->insert_id;

            $conn->query("
                INSERT INTO movimentos
                (
                    produto_id,
                    tipo,
                    user_id
                )

                VALUES

                (
                    $produto_id,
                    'criado',
                    $user_id
                )
            ");
        }

        $sucesso = "$qtd produto(s) adicionado(s) com sucesso!";
    }
}

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $conn->query("
        DELETE FROM produtos
        WHERE id=$id
    ");

    header("Location: /stock_SMAS/stock.php?page=produtos");
    exit();
}
?>

<div class="container">

<h2>Produtos</h2>

<?php if ($erro): ?>

<div style="
    background:red;
    padding:10px;
    margin-bottom:10px;
    border-radius:5px;
    color:white;
">
    <?= $erro ?>
</div>

<?php endif; ?>

<?php if ($sucesso): ?>

<div style="
    background:green;
    padding:10px;
    margin-bottom:10px;
    border-radius:5px;
    color:white;
">
    <?= $sucesso ?>
</div>

<?php endif; ?>

<form method="POST" style="margin-bottom:20px;">

    Produto:

    <input 
        type="text"
        name="nome"
        required
    >

    Quantidade:

    <input 
        type="number"
        name="quantidade"
        min="1"
        value="1"
        required
    >

    <button name="add">
        Adicionar
    </button>

</form>

<input 
    type="text"
    id="search"
    placeholder="Pesquisar produto..."
    onkeyup="pesquisar()"
    style="
        margin-bottom:20px;
        padding:10px;
        width:300px;
        border-radius:8px;
        border:1px solid #ccc;
    "
>

<div class="card">

    <h3>Equipamentos</h3>

    <table width="100%" cellspacing="0" cellpadding="10">

        <tr>
            <th>Produto</th>
            <th>Status</th>
            <th>Utilizador</th>
            <th>Observações</th>
            <th>Ações</th>
        </tr>

        <?php

        $res = $conn->query("
            SELECT *
            FROM produtos
            ORDER BY id DESC
        ");

        while ($row = $res->fetch_assoc()) {

            $cor = $row['status'] == "Disponível"
                ? "green"
                : "red";

            echo "

            <tr class='produto'>

                <td class='nomeProduto'>
                    {$row['nome']}
                </td>

                <td style='
                    color:$cor;
                    font-weight:bold;
                '>
                    {$row['status']}
                </td>

                <td>
                    {$row['utilizador']}
                </td>

                <td style='
                    min-width:350px;
                    max-width:500px;
                    white-space:normal;
                    word-wrap:break-word;
                    overflow-wrap:break-word;
                    padding:10px;
                    line-height:1.5;
                '>
                    {$row['observacoes']}
                </td>

                <td>

                    <button
                        onclick=\"
                            if(confirm('Tens a certeza que queres eliminar este produto?')){
                                window.location.href='/stock_SMAS/stock.php?page=produtos&delete={$row['id']}';
                            }
                        \"
                        style='
                            background:#dc2626;
                            color:white;
                            border:none;
                            padding:8px 14px;
                            border-radius:8px;
                            cursor:pointer;
                            font-weight:bold;
                        '
                    >
                        Eliminar
                    </button>

                </td>

            </tr>

            ";
        }

        ?>

    </table>

</div>

</div>

<script>

function pesquisar(){

    let input = document
        .getElementById("search")
        .value
        .toLowerCase();

    let produtos = document.querySelectorAll(".produto");

    produtos.forEach(produto => {

        let nome = produto
            .querySelector(".nomeProduto")
            .innerText
            .toLowerCase();

        produto.style.display =
            nome.includes(input)
            ? ""
            : "none";
    });
}

</script>