const urlBaseBackEnd = window.location.origin + '/projeto-unisuam/backend/service/'

$usuarioLogado = localStorage.getItem('usuario-logado');
if ($usuarioLogado) {
    window.location.href = "index.html";
}

const loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
        e.preventDefault();

        const email = document.getElementById("loginEmail").value;
        const senha = document.getElementById("loginSenha").value;

        let dadosParaEnviar = {
            email: email,
            password: senha
        };

        fetch(urlBaseBackEnd + 'login.php', {
            method: 'POST',
            body: JSON.stringify(dadosParaEnviar),
        }).then(response => {
            if (!response.ok) {
                throw new Error('Erro na requisição: ' + response.status);
                return
            }

            return response.json()
        }).then(data => {
            if (data.usuario) {
                alert(`Bem-vindo, ${data.usuario.nome}!`);
                localStorage.setItem('usuario-logado', data.usuario);
                loginForm.reset();
                window.location.href = "index.html"; // Redireciona para home
                return
            }

            alert(data.mensagem)
        });
    });
}
