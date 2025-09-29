<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados Recebidos</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="result-container">
        <?php
        // Captura o nome enviado pelo formulário
        // htmkspecialchars -> evita interpretar tags html e usár comandos para derrubar um site. 
            $nome = htmlspecialchars($_POST['nome']);

            // Exibe o nome
            echo "<h1>Dados Recebidos</h1>";
            echo "<p><strong>Nome:</strong> $nome</p>";
        
        ?>
        <a href="formulario.html" class="back-link">Voltar ao Formulário</a>
    </div>
</body>
</html>