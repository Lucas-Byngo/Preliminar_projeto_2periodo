const urlBaseBackEnd = window.location.origin + '/projeto-unisuam/backend/service/'

// Cadastro
const cadastroForm = document.getElementById("cadastroForm");
if (cadastroForm) {
    cadastroForm.addEventListener("submit", (e) => {
        e.preventDefault();

        const nome = document.getElementById("nome").value;
        const email = document.getElementById("email").value;
        const senha = document.getElementById("senha").value;
        const confSenha = document.getElementById("confSenha").value;

        if (senha !== confSenha) {
            alert("As senhas não coincidem!");
            return;
        }

        let dadosParaEnviar = {
            name: nome,
            email: email,
            password: senha
        };

        fetch(urlBaseBackEnd + 'create-user.php', {
            method: 'POST',
            body: JSON.stringify(dadosParaEnviar),
        }).then(response => {
            if (!response.ok) {
                throw new Error('Erro na requisição: ' + response.status);
            }

            return response.json()
        }).then(data => {
            console.log(data.mensagem)
            if (data.mensagem) {
                alert(data.mensagem)
            }
        });

        cadastroForm.reset();
        window.location.href = "Login.html";
    });
}
