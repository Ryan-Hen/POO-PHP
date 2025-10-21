<?php 

$host = 'db';
$dbname = 'bank';
$user = 'root';
$pass = 'root';

try {
  $conn = new PDO("mysql:host=$host;dbname=$dbname", "root","root");
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "✅ Conexão bem-sucedida com o banco de dados!";
} catch (PDOException $error) {
  echo "❌ Erro na conexão: " . $error->getMessage();
}