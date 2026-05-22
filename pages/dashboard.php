<?php
include(__DIR__ . "/../config/db.php");

if (!isset($_SESSION['user'])) {

    header("Location: ../stock.php");
    exit();
}

include(__DIR__ . "/../partials/header.php");

if(isset($_GET['editarObs'])){

    $id = (int)$_GET['editarObs'];

    $texto = mysqli_real_escape_string(
        $conn,
        $_GET['texto']
    );

    $conn->query("
        UPDATE produtos
        SET observacoes='$texto'
        WHERE id=$id
    ");

    header("Location: /stock_SMAS/stock.php?page=dashboard");
    exit();
}

$total = $conn->query("
    SELECT COUNT(*) as total
    FROM produtos
")->fetch_assoc()['total'];

$disponiveis = $conn->query("
    SELECT COUNT(*) as total
    FROM produtos
    WHERE status='Disponível'
")->fetch_assoc()['total'];

$emprestados = $conn->query("
    SELECT COUNT(*) as total
    FROM produtos
    WHERE status='Emprestado'
")->fetch_assoc()['total'];
?>

<div class="container">

<h2>Dashboard</h2>

<div class="card">

    <h3>Total Equipamentos</h3>

    <h1>
        <?= $total ?>
    </h1>

</div>

<div class="card">

    <h3>Disponíveis</h3>

    <h1 style="color:green;">
        <?= $disponiveis ?>
    </h1>

</div>

<div class="card">

    <h3>Emprestados</h3>

    <h1 style="color:red;">
        <?= $emprestados ?>
    </h1>

</div>

<div class="card">

    <h3>Equipamentos</h3>

    <div style="
        display:flex;
        gap:10px;
        margin-bottom:15px;
        align-items:center;
    ">

        <!-- PESQUISA -->

        <input
            type="text"
            id="pesquisaProduto"
            placeholder="Pesquisar..."
            onkeyup="filtrarTabela()"
            style="
                padding:10px;
                border-radius:8px;
                border:1px solid #ccc;
                width:180px;
            "
        >

        <!-- UTILIZADOR -->

        <select
            id="filtroUtilizador"
            onchange="filtrarTabela()"
            style="
                padding:10px;
                border-radius:8px;
                border:1px solid #ccc;
            "
        >

            <option value="">
                Todos Utilizadores
            </option>

            <?php

            $users = $conn->query("
                SELECT DISTINCT utilizador
                FROM produtos
                WHERE utilizador IS NOT NULL
                AND utilizador != ''
                ORDER BY utilizador ASC
            ");

            while($u = $users->fetch_assoc()){

                echo "
                <option value='{$u['utilizador']}'>
                    {$u['utilizador']}
                </option>
                ";
            }

            ?>

        </select>

        <!-- STATUS -->

        <select
            id="filtroStatus"
            onchange="filtrarTabela()"
            style="
                padding:10px;
                border-radius:8px;
                border:1px solid #ccc;
            "
        >

            <option value="">
                Todos Estados
            </option>

            <option value="Disponível">
                Disponível
            </option>

            <option value="Emprestado">
                Emprestado
            </option>

        </select>

    </div>

    <table>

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

            $obs = htmlspecialchars(
                $row['observacoes'] ?? '',
                ENT_QUOTES
            );

            echo "

            <tr class='linhaProduto'>

                <td class='produtoNome'>
                    {$row['nome']}
                </td>

                <td 
                    class='produtoStatus'
                    style='color:$cor;font-weight:bold;'
                >
                    {$row['status']}
                </td>

                <td class='produtoUtilizador'>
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
                        onclick='editarObservacoes(
                            {$row['id']},
                            `$obs`
                        )'
                        style='
                            background:#1B4E8D;
                            color:white;
                            border:none;
                            padding:8px 12px;
                            border-radius:8px;
                            cursor:pointer;
                        '
                    >
                        Editar
                    </button>

                </td>

            </tr>

            ";
        }

        ?>

    </table>

</div>

<div class="card">

    <h3>Últimos Movimentos</h3>

    <table>

        <tr>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Data</th>
        </tr>

        <?php

        $res = $conn->query("
            SELECT movimentos.*, produtos.nome
            FROM movimentos
            LEFT JOIN produtos
            ON movimentos.produto_id = produtos.id
            ORDER BY movimentos.data DESC
            LIMIT 5
        ");

        while ($row = $res->fetch_assoc()) {

            $produto = $row['nome'] ?? 'Produto eliminado';

            echo "

            <tr>

                <td>
                    $produto
                </td>

                <td>
                    {$row['tipo']}
                </td>

                <td>
                    {$row['data']}
                </td>

            </tr>

            ";
        }

        ?>

    </table>

</div>

</div>

<script>

function editarObservacoes(id, texto){

    let nova = prompt(
        "Editar observações:",
        texto
    );

    if(nova === null){
        return;
    }

    window.location.href =
        "/stock_SMAS/stock.php?page=dashboard"
        + "&editarObs=" + id
        + "&texto=" + encodeURIComponent(nova);
}

function filtrarTabela(){

    let pesquisa = document
        .getElementById("pesquisaProduto")
        .value
        .toLowerCase();

    let utilizador = document
        .getElementById("filtroUtilizador")
        .value
        .toLowerCase();

    let status = document
        .getElementById("filtroStatus")
        .value
        .toLowerCase();

    let linhas = document.querySelectorAll(".linhaProduto");

    linhas.forEach(linha => {

        let nome = linha
            .querySelector(".produtoNome")
            .innerText
            .toLowerCase();

        let user = linha
            .querySelector(".produtoUtilizador")
            .innerText
            .toLowerCase();

        let stat = linha
            .querySelector(".produtoStatus")
            .innerText
            .toLowerCase();

        let mostrar = true;

        if(
            pesquisa != "" &&
            !nome.includes(pesquisa)
        ){
            mostrar = false;
        }

        if(
            utilizador != "" &&
            !user.includes(utilizador)
        ){
            mostrar = false;
        }

        if(
            status != "" &&
            !stat.includes(status)
        ){
            mostrar = false;
        }

        linha.style.display =
            mostrar
            ? ""
            : "none";
    });
}

</script>