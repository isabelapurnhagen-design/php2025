<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3</title>
</head>
<body>
    
</body>
</html>

<?php

// Verifica se o formulário foi submetido usando o método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pega o nome e a data de nascimento do formulário
    $nome = $_POST['nome'];
    $data_nascimento = $_POST['data_nascimento'];

    // Define a idade legal para a maioridade
    $idade_legal = 18;

    // Converte a data de nascimento e a data atual para objetos DateTime para calcular a diferença
    $data_nasc_obj = new DateTime($data_nascimento);
    $data_hoje = new DateTime();
    
    // Calcula a diferença entre as datas
    $diferenca = $data_hoje->diff($data_nasc_obj);
    $idade = $diferenca->y; // Obtém o número de anos

    // Determina se a pessoa é maior ou menor de idade
    $status = ($idade >= $idade_legal) ? "maior de idade" : "menor de idade";
    
    // Mostra o resultado na tela
    echo "<!DOCTYPE html>
    <html lang='pt-br'>
    <head>
        <meta charset='UTF-8'>
        <title>Resultado da Verificação</title>
        <style>
            body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #e6e6fa; color: #333; }
            .container { padding: 40px; border-radius: 10px; background-color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
            h1 { color: #5c6ac4; }
            p { font-size: 1.2em; line-height: 1.5; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>Resultado da Verificação</h1>
            <p>Olá, " . htmlspecialchars($nome) . "!</p>
            <p>Você tem " . htmlspecialchars($idade) . " anos de idade.</p>
            <p>Você é " . $status . ".</p>
        </div>
    </body>
    </html>";
} else {
    // Se o formulário ainda não foi submetido, mostra o formulário HTML
    echo "<!DOCTYPE html>
    <html lang='pt-br'>
    <head>
        <meta charset='UTF-8'>
        <title>Verificador de Idade</title>
        <style>
            body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #e6e6fa; color: #333; }
            .container { padding: 40px; border-radius: 10px; background-color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
            h1 { color: #5c6ac4; margin-bottom: 20px; }
            form { display: flex; flex-direction: column; gap: 15px; }
            label { text-align: left; font-weight: bold; }
            input[type='text'], input[type='date'] { padding: 10px; border: 1px solid #ccc; border-radius: 5px; width: 250px; }
            button { padding: 12px 20px; border: none; border-radius: 5px; background-color: #5c6ac4; color: white; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
            button:hover { background-color: #4b58a5; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>Verificador de Idade</h1>
            <form action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' method='post'>
                <label for='nome'>Nome:</label>
                <input type='text' id='nome' name='nome' required>

                <label for='data_nascimento'>Data de Nascimento:</label>
                <input type='date' id='data_nascimento' name='data_nascimento' required>

                <button type='submit'>Verificar</button>
            </form>
        </div>
    </body>
    </html>";
}

?>