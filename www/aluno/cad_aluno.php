<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Adicionando novo aluno</title>

	<style>
	@import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap');

	*{
		margin:0;
		padding:0;
		box-sizing:border-box;
	}

	body{
		background:#121212;
		min-height:100vh;
		display:flex;
		justify-content:center;
		align-items:center;
		padding:20px;
		font-family:'Press Start 2P', cursive;
		color:#f5f5f5;
	}

	form{
		width:100%;
		max-width:700px;
	}

	fieldset{
		background:#1b1b1b;
		border:3px solid #00bcd4;
		border-radius:12px;
		padding:30px;
	}

	legend{
		color:#ffca28;
		padding:0 10px;
		font-size:13px;
	}

	input[type="text"],
	input[type="date"],
	input[type="email"],
	select{
		width:100%;
		margin:10px 0 20px;
		padding:12px;
		background:#2a2a2a;
		color:#fff;
		border:2px solid #444;
		border-radius:8px;
		font-size:14px;
		font-family:Arial, sans-serif;
	}

	input[type="text"]:focus,
	input[type="date"]:focus,
	input[type="email"]:focus,
	select:focus{
		outline:none;
		border-color:#00bcd4;
	}

	input[type="radio"],
	input[type="checkbox"]{
		accent-color:#00bcd4;
		margin-right:6px;
	}

	input[type="submit"]{
		width:100%;
		padding:14px;
		margin-top:20px;
		border:none;
		border-radius:8px;
		background:#00bcd4;
		color:#121212;
		font-family:'Press Start 2P', cursive;
		font-size:11px;
		cursor:pointer;
		transition:0.3s;
	}

	input[type="submit"]:hover{
		background:#ffca28;
	}

	br{
		line-height:2;
	}
</style>docker compose up -d --build

</head>
<body>
	<form method="POST" action="processa.php">
		<fieldset>
			<legend>Adicionando novo estudante</legend>
			Nome: <input type="text" name="nome"> <br>
			Nascimento: <input type="date" name="nascimento"> <br>
			E-mail: <input type="email" name="email"> <br>
			Curso: <select name="curso"> 
					<option value="1">Técnico em administração</option>
					<option value="2">Técnico em agropecuária</option>
					<option value="3">Técnico em informática</option>
				</select> 
			<br>
			Turno: <input type="radio" name="turno" value="m"> Manhã <input type="radio" name="turno" value="t"> Tarde <input type="radio" name="turno" value="n"> Noite <br>
			Áreas de interesse: <br>
			<input type="checkbox" name="interesses[]" value="programacao"> Programação <br> 
			<input type="checkbox" name="interesses[]" value="banco_de_dados"> Banco de dados <br>
			<input type="checkbox" name="interesses[]" value="redes"> Redes de computadores <br>
			<input type="checkbox" name="interesses[]" value="engenharia_de_software"> Engenharia de software <br>
			<input type="submit" name="enviar" value="Cadastrar aluno"><br>
		</fieldset>
	</form>
</body>
</html> 