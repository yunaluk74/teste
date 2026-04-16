<?php 
include 'config.php'; 

// 1. Inicializamos o array com chaves vazias para evitar os "Warnings"
$usuario_edit = [
    'id' => '', 
    'nome' => '', 
    'email' => ''
];
$modo_edicao = false;


// 2. Só preenchemos o array se o parâmetro 'editar' existir na URL
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM cad_usuarios WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    $dados = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Se o ID existir no banco, atualizamos o array e o modo
    if ($dados) {
        $usuario_edit = $dados;
        $modo_edicao = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador Completo db_usuario</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 800px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; color: white; }
        .btn-save { background: #28a745; }
        .btn-edit { background: #007bff; text-decoration: none; padding: 5px 10px; font-size: 12px; }
        .btn-delete { background: #dc3545; text-decoration: none; padding: 5px 10px; font-size: 12px; }
        .btn-cancel { background: #6c757d; text-decoration: none; display: inline-block; margin-top: 10px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border-bottom: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>

<div class="card">
    <h2><?php echo $modo_edicao ? "Editar Usuário ID: " . $usuario_edit['id'] : "Novo Cadastro"; ?></h2>
    
    <form action="processar.php" method="POST">
        <input type="hidden" name="id" value="<?= $usuario_edit['id'] ?>">

        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($usuario_edit['nome']) ?>" required>
        </div
        <div class="form-group">
            <label>E-mail:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($usuario_edit['email']) ?>" required>
        </div>
        
        <?php if (!$modo_edicao): ?>
        <div class="form-group">
            <label>Senha:</label>
            <input type="password" name="senha" required>
        </div>
        <?php endif; ?>

        <button type="submit" name="<?= $modo_edicao ? 'btn_atualizar' : 'btn_salvar' ?>" class="btn btn-save">
            <?= $modo_edicao ? 'Salvar Alterações' : 'Cadastrar' ?>
        </button>
        
        <?php if ($modo_edicao): ?>
            <a href="index.php" class="btn btn-cancel">Cancelar Edição</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h2>Usuários Cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM cad_usuarios ORDER BY id DESC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nome']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <a href="index.php?editar=<?= $row['id'] ?>" class="btn btn-edit">Alterar</a>
                    <a href="processar.php?excluir=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Tem certeza?')">Excluir</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>