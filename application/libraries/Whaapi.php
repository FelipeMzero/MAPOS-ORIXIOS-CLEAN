<?php

if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Whaapi
{
    protected $CI;
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->CI =& get_instance();
        // Carrega as configuracoes do banco se o model estiver disponivel
        if (class_exists('CI_Model')) {
            try {
                $this->CI->load->model('whatsapp_model');
                $config = $this->CI->whatsapp_model->getLatestConfig();
                if ($config) {
                    $this->apiKey = $config->apikey;
                    $this->baseUrl = rtrim($config->base_url, '/');
                }
            } catch (Exception $e) {
                // Ignore se o model nao puder ser carregado (ex: durante instalacao)
            }
        }
    }

    public function setCredentials($apiKey, $baseUrl)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function criarInstancia($nome, $tipo = 'BAILEYS')
    {
        return $this->request('POST', '/instance/create', [
            'instanceName' => $nome,
            'integration'  => $tipo
        ]);
    }

    public function conectarInstancia($nome)
    {
        return $this->request('GET', '/instance/connect/' . $nome);
    }

    public function listarInstancias()
    {
        return $this->request('GET', '/instance');
    }

    public function removerInstancia($nome)
    {
        return $this->request('DELETE', '/instance/' . $nome);
    }

    public function enviarTexto($instancia, $numero, $mensagem, $tipo = 'WhatsApp')
    {
        $numeroOrig = $numero;
        $numero = preg_replace('/\D/', '', $numero);
        if (strlen($numero) == 11 && substr($numero, 0, 2) != '55') {
            $numero = '55' . $numero;
        } elseif (strlen($numero) == 10 && substr($numero, 0, 2) != '55') {
            $numero = '55' . $numero;
        }

        // Format Brazilian mobile numbers (remove the legacy 9th digit if 13 digits)
        if (substr($numero, 0, 2) === '55' && strlen($numero) === 13) {
            $numero = substr($numero, 0, 4) . substr($numero, 5);
        }

        $res = $this->request('POST', '/message/sendText/' . $instancia, [
            'number' => $numero,
            'to' => $numero,
            'message' => $mensagem,
            'text' => $mensagem,
            'body' => $mensagem
        ]);

        try {
            $this->CI->load->model('whatsapp_model');
            $status = $res['success'] ? 'enviado' : 'falhou';
            $erro = $res['success'] ? null : ($res['message'] ?? 'Erro desconhecido');
            $this->CI->whatsapp_model->logMensagem($numeroOrig, $mensagem, $tipo, $status, $erro);
        } catch (Exception $e) {
            // Ignore errors in logging
        }

        return $res;
    }

    public function enviarMidia($instancia, $dados)
    {
        if (isset($dados['number'])) {
            $dados['number'] = preg_replace('/\D/', '', $dados['number']);
            if (strlen($dados['number']) == 11 && substr($dados['number'], 0, 2) != '55') {
                $dados['number'] = '55' . $dados['number'];
            }
        }
        return $this->request('POST', '/message/sendMedia/' . $instancia, $dados);
    }

    public function enviarAudio($instancia, $dados)
    {
        if (isset($dados['number'])) {
            $dados['number'] = preg_replace('/\D/', '', $dados['number']);
            if (strlen($dados['number']) == 11 && substr($dados['number'], 0, 2) != '55') {
                $dados['number'] = '55' . $dados['number'];
            }
        }
        return $this->request('POST', '/message/sendAudio/' . $instancia, $dados);
    }

    public function configurarWebhook($instancia, $url)
    {
        return $this->request('POST', '/webhook/set/' . $instancia, [
            'url' => $url
        ]);
    }

    public function verificarSaude()
    {
        return $this->request('GET', '/health');
    }

    protected function request($method, $endpoint, $data = null)
    {
        if (empty($this->baseUrl) || empty($this->apiKey)) {
            return ['success' => false, 'message' => 'Configurações da API do WhatsApp não definidas.'];
        }

        $url = $this->baseUrl . $endpoint;
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $headers = [
            'apikey: ' . $this->apiKey,
            'Content-Type: application/json'
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);

        curl_close($ch);

        if ($err) {
            return ['success' => false, 'message' => 'Erro de conexão: ' . $err];
        }

        $json = json_decode($response, true);
        if ($http_code >= 200 && $http_code < 300) {
            return ['success' => true, 'data' => $json];
        } else {
            return [
                'success' => false,
                'message' => isset($json['message']) ? $json['message'] : 'Erro na requisição. Código: ' . $http_code,
                'data' => $json
            ];
        }
    }
}
