<?php
   session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login com seção</title>
</head>
<body>
    <?php 
       require_once("../estrutura/header.php");
       if (isset($_SESSION["usuario"])) {
        // usuário informado
       } else {
    ?>
    <div style="width: 50%;border: 1px red;margin: auto 10px">
    <form action="login.php" method="POST">
        <label for="iusuario">Usuário: </label>
        <input type="text" name="iusuario" id="iusuario">
        <br>
        <label for="isenha">Senha: </label>
        <input type="password" name="isenha" id="isenha">
        <br>
        <button type="submit">Conectar</button>
        <br>
    </form>
    <?php
       } //if testa usuário na seção
       require_once("../estrutura/footer.php");
    ?>
    </div>
</body>
</html>