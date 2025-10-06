<?php
header('Content-Type: application/json');
require_once('../repository/user.php');

$dados = json_decode(file_get_contents('php://input'));

try {
    $usuario = getUserByEmail($dados->email);
    if (!$usuario) {
        throw new Exception('Email ou senha incorretos!');
    }

    $senhaValida = password_verify($dados->password, $usuario['password']);
    if (!$senhaValida) {
        throw new Exception('Email ou senha incorretos!');
    }

    echo json_encode([
        'mensagem' => 'Login com sucesso.',
        'usuario' => [
            'id' => $usuario['id'],
            'nome' => $usuario['name'],
            'email' => $usuario['email']
        ]
    ]);
} catch (\Throwable $th) {
    echo json_encode(['mensagem' => "Erro ao fazer login: " . $th->getMessage()]);
    exit;
}
