<!doctype html>
<html lang="pt">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>SMAS - Menu Interno</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="convidadovisu.css">
	<link rel="icon" type="image/x-icon" href="logo.ico">
</head>

<body>

	<div id="wrapper">

		<div id="body">

			<div id="banner">

				<div id="telefonista">
					<h5>Página Inicial</h5>
				</div>

				<div id="imagemsmas">
					<img src="logosmas.png" alt="" width="300" height="150">
				</div>

				<ul id="topnav">

					<li>
						<a 
							href="#"
							class="active"
							onclick="mudarPagina('stock.php?page=dashboard', this); return false;"
						>
							Dashboard
						</a>
					</li>

					<li>
						<a 
							href="#"
							onclick="mudarPagina('stock.php?page=produtos', this); return false;"
						>
							Produtos
						</a>
					</li>

					<li>
						<a 
							href="#"
							onclick="mudarPagina('stock.php?page=movimento', this); return false;"
						>
							Movimentos
						</a>
					</li>

					<li>
						<a 
							href="#"
							onclick="mudarPagina('stock.php?page=historico', this); return false;"
						>
							Histórico
						</a>
					</li>

					<li>
						<a 
							href="#"
							onclick="return confirmarLogout();"
						>
							Logout
						</a>
					</li>

				</ul>

			</div>

			<div id="container">

				<div id="content">

					<iframe 
						id="stockFrame"
						name="stockFrame"
						src="stock.php"
						style="width:100%;height:700px;border:none;display:block;">
					</iframe>

				</div>

			</div>

			<div id="footer">

				<span class="left">
					© <script>document.write(new Date().getFullYear())</script>
					SMAS - Todos os direitos reservados
				</span>

			</div>

		</div>

	</div>

<script>

function mudarPagina(pagina, elemento){

	document
		.getElementById("stockFrame")
		.src = pagina;

	let links = document.querySelectorAll("#topnav a");

	links.forEach(link => {
		link.classList.remove("active");
	});

	elemento.classList.add("active");
}

function confirmarLogout(){

	if(confirm("Tens a certeza que queres terminar sessão?")){

		document
			.getElementById("stockFrame")
			.src = "auth/logout.php";
	}

	return false;
}

</script>

</body>
</html>