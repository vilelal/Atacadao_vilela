<?php 
    require_once 'funcoes.php';

    $categorias_string = LerCategoria();
    $produtos_string = LerProduto();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atacadão Vilela</title>
</head>
<body>
    <form method="post">

    <h2>Buscar por Categoria com Filtro</h2>
    <form method="post">
        
        <select name="categoria_id">
            
            <?php foreach ($categorias_string as $cat): ?>
                
                
                <option value="<?= $cat['id_cat'] ?>"><?= $cat['nome_cat'] ?></option>
            <?php endforeach; ?>

        </select>
        <button type="submit">Buscar</button>
        
    </form>
    <h3>Produtos Encontrados</h3>
        <table>
            <tr><th>Produto</th><th>Preço</th><th>Categoria</th></tr>
            <?php foreach ($produtos_string as $umprodutoporvez): ?>
                <tr>
                    <td><?= htmlspecialchars($umprodutoporvez['nome_produto']) ?></td>
                    <td>R$ <?= number_format($umprodutoporvez['preco'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($umprodutoporvez['nome_categoria']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>


</body>
</html>