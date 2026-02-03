<?php

function ConectarBanco()
{
    static $conn = null;
    if ($conn instanceof PDO) {
        return $conn;
    }

    $host = getenv('DB_HOST') ?: 'localhost';
    $banco = getenv('DB_NAME') ?: '';
    $usuario = getenv('DB_USER') ?: '';
    $senha = getenv('DB_PASS') ?: '';
    $porta = getenv('DB_PORT') ?: '3306';

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $porta, $banco);

    try {
        $conn = new PDO($dsn, $usuario, $senha, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $conn;
    } catch (PDOException $e) {
        error_log('DB connect error: ' . $e->getMessage());
        throw $e;
    }
}

function ExecutaSQL($sql, array $params = [])
{
    $conn = ConectarBanco();
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log('SQL error: ' . $e->getMessage() . ' -- SQL: ' . $sql);
        throw $e;
    }
}

function SelecionaDiversosDados($sql, array $params = [])
{
    return ExecutaSQL($sql, $params);
}

function SelecionaUmDado($sql, array $params = [])
{
    $stmt = ExecutaSQL($sql, $params);
    return $stmt->fetch();
}

function gravalog($acao)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $idusuario = isset($_SESSION['id']) ? $_SESSION['id'] : null;
    $sql = "INSERT INTO logs (idusuario, acao, data) VALUES (:idusuario, :acao, NOW())";
    ExecutaSQL($sql, [':idusuario' => $idusuario, ':acao' => $acao]);
}

if (isset($_GET['deslogar'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
}

?>
