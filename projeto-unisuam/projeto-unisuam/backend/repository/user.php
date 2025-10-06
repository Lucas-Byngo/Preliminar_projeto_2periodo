<?php
require_once('../bd/conect-mysql.php');

function existsEmail(string $email): bool
{
    $query = query();
    $sql = "SELECT COUNT(*) FROM user WHERE email = :email";

    $stmt = $query->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    return $stmt->fetchColumn() > 0;
}

function create(string $name, string $email, string $password): void
{
    $query = query();
    $sql = "INSERT INTO user (name, email, password) VALUES (:name, :email, :password)";

    $stmt = $query->prepare($sql);

    $senha_hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $senha_hashed);
    $stmt->execute();
}

function getUserByEmail(string $email): bool|array
{
    $query = query();

    $sql = "SELECT id, name, email, password FROM user WHERE email = :email";

    $stmt = $query->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
