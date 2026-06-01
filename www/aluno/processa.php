<?php
	// arquivo processa.php
	// Este arquivo é responsável por receber e processar os dados enviados pelo formulário

	// Verifica se o formulário foi enviado (se o botão "enviar" existe no $_POST)
	// Caso não exista, significa que o usuário acessou a página diretamente,
	// então ele é redirecionado para o formulário (cad_aluno.php)
	if (!isset($_POST["enviar"]))
		header("location: cad_aluno.php");

	// Recebendo os dados enviados pelo formulário
	$nome = $_POST["nome"];
	$nascimento = $_POST["nascimento"];
	$email = $_POST["email"];
	$curso = $_POST["curso"];
	$turno = $_POST["turno"];


	// Array que armazenará possíveis mensagens de erro
	$erros = [];

	// Validação dos campos obrigatórios
	// empty() verifica se o campo está vazio ("", null, etc.)
	if (empty($nome))
		$erros[] = "Preencha o nome";

	if (empty($nascimento))
		$erros[] = "Preencha a data de nascimento";

	if (empty($email))
		$erros[] = "Preencha o email";

	// Validação da senha
	if (empty($curso)){
		$erros[] = "Preencha o curso";
	} 

	if (empty($turno)){
		$erros[] = "Preencha o turno";
	}

	// Se houver erros, exibe todos na tela
	if (count($erros) > 0){
		// Percorre o array de erros e imprime cada mensagem
		foreach ($erros AS $erro){
			echo ("$erro<br>");
		}
	} else {
		// Caso não haja erros, o registro será inserido no banco de dados
        

        //Abre conexão com o db
        //Parâmetro de mysqli_connect
        //1° - IP do db ou nome do serviço do container - mysql é o serviço do container
        //2° - Usuário que se conecta ao db
        //3° - Senha do usuário
        //4° - Nome da database
        try{
           $connect = mysqli_connect("mysql", "root", "1234", "prog_internet");

        }catch (mysqli_sql_exception $e){
            die("erro ao conectar");
        }
        echo $sql = "INSERT INTO alunos(nome,nascimento,email,turno,curso,prog,banco,redes,engenharia) VALUES('$nome','$nascimento','$email','$turno','$curso',0,0,0,0) ";
        
       if (mysqli_query($connect, $sql)){
            echo "DEU CERTO";
       }else{
            echo "DEU ERRO";
       }
        //As áreas de interesse serão implementadas na próxima aula.


	}
?>