<?php
header('Content-Type: application/json');
require_once('../repository/user.php');

$dados = json_decode(file_get_contents('php://input'));

try {
    $isEmail = existsEmail($dados->email);
    if ($isEmail === true) {
        echo json_encode(['mensagem' => 'Esse e-mail já existe.']);
        exit;
    }

    create(
        name: $dados->name,
        email: $dados->email,
        password: $dados->password
    );
} catch (\Throwable $th) {
    echo json_encode(["Erro ao cadastrar: " . $th->getMessage()]);
    exit;
}

echo json_encode(['mensagem' => 'Cadastrado com sucesso.']);
