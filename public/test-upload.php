<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Informações do PHP:</h3>";
    echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
    echo "post_max_size: " . ini_get('post_max_size') . "<br><br>";

    echo "<h3>Arquivo enviado:</h3>";
    if (isset($_FILES['test_file'])) {
        echo "Nome: " . $_FILES['test_file']['name'] . "<br>";
        echo "Tamanho: " . $_FILES['test_file']['size'] . " bytes<br>";
        echo "Erro: " . $_FILES['test_file']['error'] . "<br>";
        echo "Tipo: " . $_FILES['test_file']['type'] . "<br>";

        switch($_FILES['test_file']['error']) {
            case UPLOAD_ERR_OK:
                echo "<strong style='color:green'>Upload OK!</strong>";
                break;
            case UPLOAD_ERR_INI_SIZE:
                echo "<strong style='color:red'>Erro: Arquivo excede upload_max_filesize (" . ini_get('upload_max_filesize') . ")</strong>";
                break;
            case UPLOAD_ERR_FORM_SIZE:
                echo "<strong style='color:red'>Erro: Arquivo excede MAX_FILE_SIZE do formulário</strong>";
                break;
            case UPLOAD_ERR_PARTIAL:
                echo "<strong style='color:red'>Erro: Upload parcial</strong>";
                break;
            case UPLOAD_ERR_NO_FILE:
                echo "<strong style='color:red'>Erro: Nenhum arquivo enviado</strong>";
                break;
            default:
                echo "<strong style='color:red'>Erro desconhecido: " . $_FILES['test_file']['error'] . "</strong>";
        }
    } else {
        echo "Nenhum arquivo recebido";
    }
    echo "<br><br><a href='test-upload.php'>Tentar novamente</a>";
} else {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teste de Upload</title>
</head>
<body>
    <h2>Teste de Upload PHP</h2>
    <p>Limite atual: <?php echo ini_get('upload_max_filesize'); ?></p>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="test_file" required>
        <br><br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
<?php
}
?>
