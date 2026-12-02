<?php
// como fazer uma conexão com PDO, exemplo pratico, exemplo utilizando Data Acess Object:

class Usuario {

    private ?int $id = null;
    private string $nome;
    private string $email;

    public function seId(?int $id): void{
        
        $this->id = $id;

    }

    public function setNome(string $nome):void{
       
        $this->nome = $nome;
    }

    public function setEmail(string $email):void{

        $this->email = $email;

    }

    public function getId():int{

        return $this->id;
    }

    public function getNome():string{

        return $this->nome;
    }

    public function getEmail():string{

        return $this->email;

    }

    
}

// Classe usuarioDAO com conexão PDO e exemplo do Insert: 

class UsuarioPDO extends Usuario{

    private PDO $pdo;

    // esse Construtor do DAO estabelece ou recebe a conexão do PDO:

    public function __construct()
    {
        // atributos de conexão mysql:
        $host = 'localhost';
        $dbname = 'dbphp7';
        $usuario = 'root';
        $senha = '';

        // O atributo $pdo e Instanciado: 
        $this->pdo = new PDO(
            "mysql:host=host;dbname=$dbname;charset=utf8mb4",$usuario, $senha, 
            [
                // Dentro desses colchetes vou lançar algumas exceções caso ocorra algunm erro de SQL:
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // vamos retornar os dados sempre como um array associativo por padrão com FETCH_ASSOC
                PDO::ATTR_DEFAULT_FETCH_MODE => pdo::FETCH_ASSOC
            ]

        );
       
    }

    // vamos criar um CREATE (Insert) para usar de base nos outros metodos:
    public function create(usuario $usuario){
        // criaremos a variavel SQL:
        $sql = "INSERT INTO tb_usuarios (nome, email) VALUES (:nome, :email)";

        // prepara a query utilizando o objeto $this->pdo; 
        $stmt = $this->pdo->prepare($sql);
        // inves de eu fazer o Bind_Param()
        //substituindo os parametros 
        $stmt->bindValue(':nome', $usuario->getNome());
        $stmt->bindValue(':email', $usuario->getEmail());

        // retorna true or False: 
        if(isset($stmt)):
             return $stmt->execute();
        endif;
    }
}      
    // vamos criar aqui abaixo: 
    // public function read(): array {....};
    // public function update(usuario $usuario);
    // public function delet(int  $id): bool {....}









?>