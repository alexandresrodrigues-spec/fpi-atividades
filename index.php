<?php include 'includes/header.php';?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4 text-center">Gerador de Currículos</h1>
            <p class="text-center text-muted">Preencha os campos abaixo para criar seu currículo profissional.</p>

            <form action="gerar_curriculo.php" method="POST" class="needs-validation" novalidate>
                
                <fieldset class="border p-4 rounded mb-4">
                    <legend class="w-auto px-2 h5">Dados Pessoais</legend>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="nome" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: João da Silva" required>
                            <div class="invalid-feedback">Por favor, insira seu nome completo.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Ex: joao.silva@email.com" required>
                            <div class="invalid-feedback">Por favor, insira um e-mail válido.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="telefone" class="form-label">Telefone</label>
                            <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="Ex: (11) 99999-8888" required>
                            <div class="invalid-feedback">Por favor, insira seu telefone.</div>
                        </div>
                        <div class="col-12">
                            <label for="endereco" class="form-label">Endereço</label>
                            <input type="text" class="form-control" id="endereco" name="endereco" placeholder="Ex: Rua das Flores, 123, São Paulo - SP" required>
                        </div>
                        <div class="col-12">
                            <label for="linkedin" class="form-label">Link do LinkedIn (opcional)</label>
                            <input type="url" class="form-control" id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/joaodasilva">
                        </div>
                        <div class="col-md-6">
                            <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                            <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                        </div>
                        <div class="col-md-6">
                            <label for="idade" class="form-label">Idade</label>
                            <input type="number" class="form-control" id="idade" name="idade" placeholder="(Calculado automaticamente)" readonly>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border p-4 rounded mb-4">
                    <legend class="w-auto px-2 h5">Resumo Profissional</legend>
                    <div class="col-12">
                        <label for="resumo" class="form-label">Resumo</label>
                        <textarea class="form-control" id="resumo" name="resumo" rows="4" placeholder="Descreva seu perfil e objetivos profissionais..." required></textarea>
                        <div class="invalid-feedback">Por favor, insira um resumo profissional.</div>
                    </div>
                </fieldset>

                <fieldset class="border p-4 rounded mb-4">
                    <legend class="w-auto px-2 h5">Experiência Profissional</legend>
                    <div id="experiencia-wrapper">
                        </div>
                    <button type="button" id="add-experiencia" class="btn btn-outline-primary mt-2">+ Adicionar Experiência</button>
                </fieldset>
                
                <div class="d-grid">
                    <button class="btn btn-primary btn-lg" type="submit">Gerar Currículo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php';?>