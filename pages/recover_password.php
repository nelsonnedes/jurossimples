<?php
/**
 * Página de recuperação de senha
 */

// Processa o formulário de recuperação de senha
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    
    // Verifica se o email existe no banco de dados
    try {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Gera token de recuperação
            $token = bin2hex(random_bytes(32));
            $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Salva o token no banco de dados
            $stmt = $conn->prepare("UPDATE usuarios SET reset_token = :token, reset_expira = :expira WHERE email = :email");
            $stmt->bindParam(':token', $token);
            $stmt->bindParam(':expira', $expira);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            // Em um sistema real, enviaria um email com o link de recuperação
            // Aqui apenas mostramos uma mensagem de sucesso
            setFlashMessage('success', 'Instruções de recuperação enviadas para seu email.');
        } else {
            setFlashMessage('error', 'Email não encontrado no sistema.');
        }
    } catch (PDOException $e) {
        setFlashMessage('error', 'Erro ao processar solicitação.');
    }
    
    // Redireciona para evitar reenvio do formulário
    header('Location: index.php?page=recover_password');
    exit;
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 mt-5">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h3>Recuperar Senha</h3>
                        <p class="text-muted">Informe seu email para receber instruções</p>
                    </div>
                    
                    <?php displayFlashMessages(); ?>
                    
                    <form method="post" action="index.php?page=recover_password">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Enviar Instruções</button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="index.php?page=login" class="text-decoration-none">Voltar para o login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>