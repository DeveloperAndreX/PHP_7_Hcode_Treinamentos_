<?php

namespace App;

use PDO;
use PDOException;

class Postgres extends PDO
{
     private $conn;

    public function __construct()
    {
        try {
            // DSN ajustado para PostgreSQL (pgsql), porta 5432 e banco db_estoque
            $this->conn = new PDO(
                "pgsql:host=localhost;port=5432;dbname=db_estoque", 
                "postgres", 
                "PostgreeSQL"
            );
            
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch (PDOException $e) {
            die("Erro na conexão com o banco de Dados: " . $e->getMessage());
        }
    }

     // Seus outros métodos (execQuery, setParams, select) continuam iguais...
     // criando os meus metodos no padrão do PHP 8.2 e PHP 8+;
    
}

//ARQUIVO DE CONEXÃO COM O POSTGREE:



   



?>