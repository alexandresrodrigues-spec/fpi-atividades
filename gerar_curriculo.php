<?php
// A primeira e mais importante verificação de segurança:
// só processar se a requisição for do tipo POST.
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    // Redireciona para o formulário se o acesso for direto.
    header("Location: index.php");
    exit();
}

// Função de segurança para limpar os dados de entrada e prevenir XSS.
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Sanitizando todas as variáveis recebidas via POST
$nome = sanitize_input($_POST['nome'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$telefone = sanitize_input($_POST['telefone'] ?? '');
$endereco = sanitize_input($_POST['endereco'] ?? '');
$linkedin = sanitize_input($_POST['linkedin'] ?? '');
$data_nascimento = sanitize_input($_POST['data_nascimento'] ?? '');
$idade = sanitize_input($_POST['idade'] ?? '');
$resumo = sanitize_input($_POST['resumo'] ?? '');

// Experiências profissionais (são arrays)
$cargos = isset($_POST['cargo']) ? $_POST['cargo'] : [];
$empresas = isset($_POST['empresa']) ? $_POST['empresa'] : [];
$periodos_exp = isset($_POST['periodo_exp']) ? $_POST['periodo_exp'] : [];
$descricoes_exp = isset($_POST['descricao_exp']) ? $_POST['descricao_exp'] : [];

// Inclui o cabeçalho da página
include 'includes/header.php';
?>

<div class="container mt-5 mb-5 curriculo-container">
    <div class="card">
        <div class="card-header bg-dark text-white text-center">
            <h1><?php echo $nome; ?></h1>
            <p><?php echo "$email | $telefone | $endereco"; ?></p>
            <?php if (!empty($linkedin)): ?>
                <p>LinkedIn: <a href="<?php echo $linkedin; ?>" target="_blank" class="text-white"><?php echo $linkedin; ?></a></p>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <h4 class="border-bottom pb-2">Resumo Profissional</h4>
                <p><?php echo nl2br($resumo); // nl2br para preservar quebras de linha ?></p>
            </div>

            <?php if (!empty($cargos)): ?>
            <div class="mb-4">
                <h4 class="border-bottom pb-2">Experiência Profissional</h4>
                <?php for ($i = 0; $i < count($cargos); $i++): ?>
                    <div class="mb-3">
                        <h5><?php echo sanitize_input($cargos[$i]); ?></h5>
                        <p class="mb-1"><strong><?php echo sanitize_input($empresas[$i]); ?></strong> | <?php echo sanitize_input($periodos_exp[$i]); ?></p>
                        <p><?php echo nl2br(sanitize_input($descricoes_exp[$i])); ?></p>
                    </div>
                <?php endfor; ?>
            </div>
            <?php endif; ?>

        </div>
    </div>
    <div class="text-center mt-4 no-print">
        <button id="download-btn" class="btn btn-success btn-lg">Fazer Download (PDF/Imprimir)</button>
        <a href="index.php" class="btn btn-secondary btn-lg">Criar Novo Currículo</a>
    </div>
</div>

<script>
// Script para o botão de impressão
document.getElementById('download-btn').addEventListener('click', function() {
    window.print();
});
</script>

<?php
// Inclui o rodapé da página
include 'includes/footer.php';
?>
