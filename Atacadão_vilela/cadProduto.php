<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar produtos</title>
</head>

<body>

    <h1>Cadastro de produto</h1>
    <form action="index.php" method="post">
        <input type="text" id="nome_prod" name="nomeProduto" placeholder="Digite o produto que deseja adicionar"
            required>
        <input type="number" id="TB_preco_produto" name="valorProduto" placeholder="Digite o valor do produto" required>

    
        <select name="categoria_id">
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= $cat['nome'] ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Cadastrar</button>


    </form>
</body>

</html>