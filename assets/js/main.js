$(document).ready(function() {

    // --- PARTE 1: CÁLCULO AUTOMÁTICO DE IDADE ---
    const dataNascimentoInput = document.getElementById('data_nascimento');
    if (dataNascimentoInput) {
        dataNascimentoInput.addEventListener('change', function() {
            const dataNascimento = new Date(this.value);
            const hoje = new Date();
            let idade = hoje.getFullYear() - dataNascimento.getFullYear();
            const mes = hoje.getMonth() - dataNascimento.getMonth();
            
            // CORREÇÃO DEFINITIVA APLICADA AQUI: A linha foi unificada para evitar o erro de sintaxe.
            if (mes < 0 || (mes === 0 && hoje.getDate() < dataNascimento.getDate())) {
                idade--;
            }

            const idadeInput = document.getElementById('idade');
            if (idade >= 0) {
                idadeInput.value = idade;
            } else {
                idadeInput.value = '';
            }
        });
    }

    // --- PARTE 2: CAMPOS DINÂMICOS DE EXPERIÊNCIA PROFISSIONAL ---
    let experienciaCount = 0;
    $('#add-experiencia').click(function() {
        experienciaCount++;
        const experienciaHtml = `
            <div class="experiencia-item mb-3 p-3 border rounded" id="exp-item-${experienciaCount}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Nova Experiência</h6>
                    <button type="button" class="btn btn-danger btn-sm remove-experiencia">Remover</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Cargo</label>
                        <input type="text" class="form-control" name="cargo" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Empresa</label>
                        <input type="text" class="form-control" name="empresa" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Período</label>
                        <input type="text" class="form-control" name="periodo_exp" placeholder="Ex: Jan 2020 - Dez 2023" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descrição</label>
                        <textarea class="form-control" name="descricao_exp" rows="3" required></textarea>
                    </div>
                </div>
            </div>
        `;
        $('#experiencia-wrapper').append(experienciaHtml);
    });

    // Função para remover o bloco de experiência
    $('#experiencia-wrapper').on('click', '.remove-experiencia', function() {
        $(this).closest('.experiencia-item').remove();
    });

    // --- PARTE 3: SCRIPT DE VALIDAÇÃO DO BOOTSTRAP ---
    (function() {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
       .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()

});