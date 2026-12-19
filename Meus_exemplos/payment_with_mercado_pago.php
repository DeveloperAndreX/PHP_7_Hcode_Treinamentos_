<?php
// entendendo a logica e o jogo orientado a Objetos
/**
 * Esse e um metodo de pagamento usando PHP. 
 * exemplo criado com IA para fins academicos, conectando a API do Mercado Pago
 * documentação do API do mercado Pago;
 */
$documentation_API = fopen("","");
// The MercadoPago API has detailed documentation available.

declare(strict_types=1); // declare strict types para garantir a tipagem rigorosa.  

class PagamentoPix 
{
    private string $accessToken;
    private string $url = 'https://mercadopago.com'; // conexão com a API do Mercado Pago
    private float $valor = 0.0;  // valor inicial
    private string $descricao = ''; 
    private string $emailComprador = '';
    private string $idJogador = '';

    private ?int $paymentId = null;
    private ?string $status = null;
    private ?string $qrCode = null;
    private ?string $qrCodeBase64 = null;
    private string $ultimoErro = '';

    // getters and setters; 

    public function __construct(string $accessToken)
    {
        $this->accessToken = $accessToken;
    }

    public function setValor(float $valor): void
    {
        $this->valor = $valor;
    }

    public function setDescricao(string $descricao): void
    {
        $this->descricao = $descricao;
    }

    public function setEmailComprador(string $emailComprador): void
    {
        $this->emailComprador = $emailComprador;
    }

    public function setIdJogador(string $idJogador): void
    {
        $this->idJogador = $idJogador;
    }

    public function getPaymentId(): ?int
    {
        return $this->paymentId;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getQrCode(): ?string
    {
        return $this->qrCode;
    }

    public function getQrCodeBase64(): ?string
    {
        return $this->qrCodeBase64;
    }

    public function getUltimoErro(): string
    {
        return $this->ultimoErro;
    }

        
    public function gerar(): bool
    {
        $payload = [
            'transaction_amount' => $this->valor,
            'description' => $this->descricao,
            'payment_method_id' => 'pix',
            'external_reference' => $this->idJogador,
            'payer' => [
                'email' => $this->emailComprador,
            ],
        ];

        $jsonPayload = json_encode($payload);

        if ($jsonPayload === false) {
            $this->ultimoErro = 'Erro ao montar o JSON do pedido.';
            return false;
        }

        $ch = curl_init($this->url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->accessToken,
                'Content-Type: application/json',
                'X-Idempotency-Key: ' . bin2hex(random_bytes(16)),
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
        ]);

        $resposta = curl_exec($ch);
        $erroCurl = curl_error($ch);
        $statusHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($resposta === false) {
            $this->ultimoErro = 'Erro no cURL: ' . $erroCurl;
            return false;
        }

        $dados = json_decode($resposta, true);

        if (!is_array($dados)) {
            $this->ultimoErro = 'Resposta invalida da API.';
            return false;
        }

        if ($statusHttp < 200 || $statusHttp >= 300) {
            $this->ultimoErro = 'Falha na API (' . $statusHttp . '): ' . ($dados['message'] ?? 'erro desconhecido');
            return false;
        }

        $this->paymentId = isset($dados['id']) ? (int) $dados['id'] : null;
        $this->status = $dados['status'] ?? null;
        $this->qrCode = $dados['point_of_interaction']['transaction_data']['qr_code'] ?? null;
        $this->qrCodeBase64 = $dados['point_of_interaction']['transaction_data']['qr_code_base64'] ?? null;

        return true;
    }
}

$pagamento = new PagamentoPix('SEU_ACCESS_TOKEN_AQUI');
$pagamento->setValor(29.90);
$pagamento->setDescricao('Pacote Ouro World War Heroes');
$pagamento->setEmailComprador('comprador@exemplo.com');
$pagamento->setIdJogador('ID_DO_JOGADOR_123');

if ($pagamento->gerar()) {
    echo 'ID do pagamento: ' . $pagamento->getPaymentId() . PHP_EOL;
    echo 'Status: ' . $pagamento->getStatus() . PHP_EOL;
    echo 'Pix copia e cola: ' . $pagamento->getQrCode() . PHP_EOL;
} else {
    echo $pagamento->getUltimoErro() . PHP_EOL;
}



?>