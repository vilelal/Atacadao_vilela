<?php
require_once 'conexao.php';

    function LerProduto($id){
        //abrindo a conexao banco
        $conn = conectarBanco();

        //if($_SERVER['REQUEST_METHOD']=== 'POST' && !empty($_POST['id_cat'])){
            $sql = "SELECT 
            produtos.nome_prod AS nome_produto, 
            produtos.TB_preco_produto AS preco, 
            categorias.nome_cat AS nome_categoria 
        FROM 
            produtos 
        INNER JOIN 
            categorias ON produtos.id_cat = categorias.id_cat;
         WHERE 
            categorias.id_cat = ?";

     
        $result = $conn->query($sql);
        //arrumar isso
         $result -> bindParam('i', $id);
        $produtos = [];


         while ($row = $result->fetch_assoc()) {
         $produtos[] = $row;
        }
        $conn->close();
        return $produtos;

        }

        function LerCategoria(){
            $conn = conectarBanco();
            $sql = "SELECT * FROM categorias";
            $categorias = $conn->query($sql);
        
            $categoria = [];
           
                while ($row = $categorias->fetch_assoc()) {
                    $categoria[] = $row;
                }
            
            $conn->close();
            return $categoria;
    }

    function CadProduto(){
        $conn = conectarBanco();

        $sql = "INSERT INTO Produtos (nome_prod, TB_preco_produto) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $stmt->close();
        $conn->close();
    }

    function mostrarProtudo(){

        $produtos = LerProduto();

    }
?>