<?php
// Trata erros Fatais -> FATAL ERRORS

function exception_handler(Throwable $e){
     echo json_encode(array(
        "code" => $e->getCode(),
        "message" => $e->getMessage(),
        "line" => $e->getLine(),
        "file" => $e->getFile()
    ));
}

// Trata Warnnings e Erros mais basicos;
function error_handler(?string $code, ?string $message,?string $file,?string $line){

    echo json_encode(array(
        "code" => $code,
        "message" => $message,
        "line" => $line,
        "file" => $file
    ));
}

set_exception_handler("error_handler");
set_error_handler("error_handler");

echo $variavelInexistente; //erro Warnning e Notices;
echo (100 / 0); //fatal erros 

?>