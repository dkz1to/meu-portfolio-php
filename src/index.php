<?php
$host = 'db'; // Nome do serviço no docker-compose
$user = 'root';
$pass = 'root';
$db   = 'portfolio_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

echo "<h1>Ambiente Docker Configurado! 🚀</h1>";
echo "PHP Versão: " . phpversion() . "<br>";
echo "Conexão com MySQL: " . ($conn->ping() ? 'Ok!' : 'Erro');