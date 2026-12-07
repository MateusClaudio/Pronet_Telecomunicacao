/*
-------------------------------------------------
        /[^\d]/g - EXPRESSÃO REGULAR REGEX
-------------------------------------------------
\d = número
^ = negação
g = substitui no texto todo

*/
let input = document.getElementById('valor');
if(input) {
    input.addEventListener('input', function() {

        // Remove letras e símbolos, mantendo apenas números (0-9)
        let inputValue = this.value.replace(/[^\d]/g, ''); 

        // Adiciona separador de milhares
        var formatterValue = (inputValue.slice(0, -2).replace(/\B(?=(\d{3})+(?!\d))/g, '.')) + '' + inputValue.slice(-2);

        // Adiciona a vírgula se houver centavos
        formatterValue = formatterValue.slice(0, -2) + ',' + formatterValue.slice(-2);

        // Atualiza o html com valor formatado
        this.value = formatterValue;
    });
}

// Percorre todos os botões de exclusão
document.querySelectorAll('.btnDelete').forEach(button => {
    // Adiciona evento de clique ao botão
       button.addEventListener('click', function(event) {
        event.preventDefault();
        // Obtém o ID do registro a ser excluído
        var deleteId = this.getAttribute('data-delete-id');
        
        Swal.fire({
            title: 'Você deseja apagar?',
            text: "Essa ação não poderar ser desfeita!",
            icon: 'info',
            showCancelButton: true,
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#0d6efd',
            confirmButtonText: 'Confirmar',
            confirmButtonColor: '#dc3545',
        }).then((result) => {
            if (result.isConfirmed) {
                // Submete o formulário de exclusão
                document.getElementById(`formExcluir${deleteId}`).submit();
            }
        });
    })
})

// Percorre apenas a opção de enviar e-mail do dropdown de compartilhar
const opcaoEnviarEmail = document.querySelector('.dropdown-item[href*="send-email"]');
if (opcaoEnviarEmail) {
    opcaoEnviarEmail.addEventListener('click', function() {
        // Altera o texto do botão de enviar email para "Enviando..."
        document.querySelectorAll('.btnSendEmail').forEach(btn => {
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status"> Enviando...</span>';
        });
    });
}

// Percorre as opções de download do dropdown baixar
const opcoesDownload = document.querySelectorAll('.dropdown-item[href*="gerar-"]');
if (opcoesDownload.length) {
    // Guarda o texto original do botão baixar para restaurar depois
    const btnBaixar = document.querySelector('.btnBaixar');
    const btnBaixarTextoOriginal = btnBaixar ? btnBaixar.innerHTML : '';

    opcoesDownload.forEach(item => {
        item.addEventListener('click', function() {
            // Altera o texto do botão baixar para "Baixando..."
            document.querySelectorAll('.btnBaixar').forEach(btn => {
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status"> Baixando...</span>';
            });

            // Restaura o texto original após o download
            setTimeout(() => {
                document.querySelectorAll('.btnBaixar').forEach(btn => {
                    btn.innerHTML = btnBaixarTextoOriginal;
                });
            }, 2000);
        });
    });
}

// Quando carregar a pagina execute select2, com tema do bootstrap-5
$(function() {
    $('.select2').select2({
        theme: 'bootstrap-5'
    });
});