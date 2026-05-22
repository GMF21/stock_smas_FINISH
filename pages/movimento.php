<?php
include(__DIR__ . "/../config/db.php");

if (!isset($_SESSION['user'])) {

    header("Location: ../stock.php");
    exit();
}

include(__DIR__ . "/../partials/header.php");

$erro = "";
$sucesso = "";

if (isset($_POST['add'])) {

    $produto_id = (int)$_POST['produto_id'];
    $tipo = $_POST['tipo'];
    $observacoes = trim($_POST['observacoes']);

    $observacoes = mysqli_real_escape_string(
        $conn,
        $observacoes
    );

    if($tipo == "devolvido"){

        $utilizador = $_POST['utilizador_devolver'];

    }else{

        $utilizador = trim($_POST['utilizador']);
    }

    $produto = $conn->query("
        SELECT *
        FROM produtos
        WHERE id=$produto_id
    ")->fetch_assoc();

    if (!$produto) {

        $erro = "Produto inválido!";
    }

    if (!$erro) {

        $user = $_SESSION['user'];

        $user_id = $conn->query("
            SELECT id
            FROM users
            WHERE username='$user'
        ")->fetch_assoc()['id'];

        if ($tipo == "emprestado") {

            if ($produto['status'] == "Emprestado") {

                $erro = "Este produto já está emprestado!";

            } else {

                $conn->query("
                    UPDATE produtos

                    SET
                        status='Emprestado',
                        utilizador='$utilizador',
                        observacoes='$observacoes'

                    WHERE id=$produto_id
                ");
            }
        }

        if ($tipo == "devolvido") {

            $conn->query("
                UPDATE produtos

                SET
                    status='Disponível',
                    utilizador=NULL,
                    observacoes='$observacoes'

                WHERE id=$produto_id
            ");
        }

        if (!$erro) {

            $conn->query("
                INSERT INTO movimentos
                (
                    produto_id,
                    tipo,
                    user_id,
                    observacoes
                )

                VALUES

                (
                    $produto_id,
                    '$tipo',
                    $user_id,
                    '$observacoes'
                )
            ");

            $sucesso = "Movimento registado com sucesso!";
        }
    }
}
?>

<div class="container">

<h2>Movimentos</h2>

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

<form method="POST" onsubmit="return confirmar()">

    Movimento:

    <select 
        name="tipo"
        id="tipo"
        onchange="mudarUtilizador()"
    >

        <option value="emprestado">
            Emprestar
        </option>

        <option value="devolvido">
            Devolver
        </option>

    </select>

    <div id="utilizadorEmprestar">

        Utilizador:

        <input 
            type="text"
            name="utilizador"
            placeholder="Nome do utilizador"
        >

    </div>

    <div 
        id="utilizadorDevolver"
        style="display:none;"
    >

        Utilizador:

        <select name="utilizador_devolver">

            <?php

            $users = $conn->query("
                SELECT DISTINCT utilizador
                FROM produtos
                WHERE status='Emprestado'
                AND utilizador IS NOT NULL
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

    </div>

    Produto:

    <select 
        name="produto_id"
        id="produtoSelect"
        required
    >

        <?php

        $res = $conn->query("
            SELECT *
            FROM produtos
            ORDER BY nome ASC
        ");

        while($row = $res->fetch_assoc()){

            echo "
            <option 
                value='{$row['id']}'
                data-status='{$row['status']}'
            >

                {$row['nome']}
                ({$row['status']})

            </option>
            ";
        }

        ?>

    </select>

    Observações:

    <textarea
        name="observacoes"
        rows="5"
        style="
            width:100%;
            resize:vertical;
            padding:10px;
            border-radius:10px;
        "
        placeholder="Observações do movimento..."
    ></textarea>

    <button type="submit" name="add">
        Confirmar
    </button>

</form>

</div>

<script>

function mudarUtilizador(){

    let tipo = document
        .getElementById("tipo")
        .value;

    let emprestar = document
        .getElementById("utilizadorEmprestar");

    let devolver = document
        .getElementById("utilizadorDevolver");

    if(tipo == "devolvido"){

        emprestar.style.display = "none";
        devolver.style.display = "block";

    }else{

        emprestar.style.display = "block";
        devolver.style.display = "none";
    }

    filtrarProdutos();
}

function filtrarProdutos(){

    let tipo = document
        .getElementById("tipo")
        .value;

    let select = document
        .getElementById("produtoSelect");

    let options = select.options;

    for(let i = 0; i < options.length; i++){

        let status = options[i]
            .getAttribute("data-status");

        if(tipo == "emprestado"){

            options[i].style.display =
                status == "Disponível"
                ? "block"
                : "none";

        }else{

            options[i].style.display =
                status == "Emprestado"
                ? "block"
                : "none";
        }
    }
}

function confirmar(){

    let tipo = document
        .getElementById("tipo")
        .value;

    return confirm(
        "Confirmar movimento de " + tipo + "?"
    );
}

mudarUtilizador();
filtrarProdutos();

</script>