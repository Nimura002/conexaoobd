<?php
sesession_start(); // 1. Inicia a sessão
include('conexao.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST ['senha'];
    