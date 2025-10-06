<?php

function query()
{
    try {
        return new PDO("mysql:host=localhost;dbname=develop", "root", "");
    } catch (PDOException $e) {
        echo "Erro na conexão: " . $e->getMessage();
    }
}
