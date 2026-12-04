<?php
// Desativa exceções automáticas do mysqli para usar o tratamento procedural
mysqli_report(MYSQLI_REPORT_OFF);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lulu";
$porta = "3307";

// Cria a conexão com o banco de dados MySQL (padrão XAMPP)
$conexao = mysqli_connect($servername, $username, $password, $dbname, $porta);

// Verifica se houve erro na conexão
if (!$conexao) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

// Define o conjunto de caracteres para suportar acentos
mysqli_set_charset($conexao, "utf8mb4");
?>
