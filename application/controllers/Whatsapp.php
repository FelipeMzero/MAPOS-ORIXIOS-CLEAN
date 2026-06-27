<?php

if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Whatsapp extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('whatsapp_model');
        $this->load->library('whaapi');
        $this->data['menuWhatsapp'] = 'WhatsApp';
    }

    public function index()
    {
        $this->gerenciar();
    }

    public function gerenciar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para configurar o WhatsApp.');
            redirect(base_url());
        }

        $this->data['config'] = $this->whatsapp_model->getLatestConfig();
        $this->data['instancias'] = [];
        $this->data['api_health'] = false;

        if ($this->data['config']) {
            $this->whaapi->setCredentials($this->data['config']->apikey, $this->data['config']->base_url);
            
            $health = $this->whaapi->verificarSaude();
            if ($health['success']) {
                $this->data['api_health'] = true;
                
                $instList = $this->whaapi->listarInstancias();
                if ($instList['success']) {
                    $this->data['instancias'] = $instList['data']['instances'] ?? ($instList['data'] ?? []);
                }
            }
        }

        $this->data['logs'] = $this->whatsapp_model->getLogs(50, 0);

        $this->data['view'] = 'whatsapp/instancias';
        return $this->layout();
    }

    public function salvarConfig()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para configurar o WhatsApp.');
            redirect(base_url());
        }

        $id = $this->input->post('id');
        $data = [
            'base_url' => $this->input->post('base_url'),
            'apikey' => $this->input->post('apikey'),
            'instancia' => $this->input->post('instancia') ? $this->input->post('instancia') : 'default'
        ];

        if ($id) {
            $this->whatsapp_model->edit('whatsapp_config', $data, 'id', $id);
        } else {
            $this->whatsapp_model->add('whatsapp_config', $data);
        }

        $this->session->set_flashdata('success', 'Configurações salvas com sucesso!');
        log_info('Alterou as configurações do WhatsApp.');
        redirect(site_url('whatsapp'));
    }

    public function criar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $nome = $this->input->post('nome');
        $tipo = $this->input->post('tipo') ?: 'standalone';

        if (empty($nome)) {
            $this->session->set_flashdata('error', 'O nome da instância é obrigatório.');
            redirect(site_url('whatsapp'));
        }

        $config = $this->whatsapp_model->getLatestConfig();
        if ($config) {
            $this->whaapi->setCredentials($config->apikey, $config->base_url);
            $res = $this->whaapi->criarInstancia($nome, $tipo);
            if ($res['success']) {
                $this->session->set_flashdata('success', 'Instância criada com sucesso!');
                log_info('Criou instância WhatsApp: ' . $nome);
            } else {
                $this->session->set_flashdata('error', 'Erro ao criar instância: ' . $res['message']);
            }
        } else {
            $this->session->set_flashdata('error', 'Configure as credenciais primeiro.');
        }

        redirect(site_url('whatsapp'));
    }

    public function conectar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            echo json_encode(['success' => false, 'message' => 'Permissão negada.']);
            return;
        }

        $nome = $this->input->get('nome');
        $config = $this->whatsapp_model->getLatestConfig();
        if ($config) {
            $this->whaapi->setCredentials($config->apikey, $config->base_url);
            $res = $this->whaapi->conectarInstancia($nome);
            if ($res['success']) {
                echo json_encode(['success' => true, 'qrcode' => $res['data']['qrcode'] ?? ($res['data']['base64'] ?? ($res['data']['qr'] ?? $res['data']))]);
            } else {
                echo json_encode(['success' => false, 'message' => $res['message']]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Configuração não encontrada.']);
        }
    }

    public function remover()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $nome = $this->input->post('nome');
        $config = $this->whatsapp_model->getLatestConfig();
        if ($config) {
            $this->whaapi->setCredentials($config->apikey, $config->base_url);
            $res = $this->whaapi->removerInstancia($nome);
            if ($res['success']) {
                $this->session->set_flashdata('success', 'Instância removida com sucesso!');
                log_info('Removeu instância WhatsApp: ' . $nome);
            } else {
                $this->session->set_flashdata('error', 'Erro ao remover: ' . $res['message']);
            }
        }
        redirect(site_url('whatsapp'));
    }

    public function status()
    {
        $config = $this->whatsapp_model->getLatestConfig();
        if ($config) {
            $this->whaapi->setCredentials($config->apikey, $config->base_url);
            $res = $this->whaapi->verificarSaude();
            echo json_encode($res);
        } else {
            echo json_encode(['success' => false, 'message' => 'Não configurado']);
        }
    }

    public function instanciaStatus()
    {
        $nome = $this->input->get('nome');
        $config = $this->whatsapp_model->getLatestConfig();
        if (!$config || empty($nome)) {
            echo json_encode(['success' => false, 'status' => 'unknown']);
            return;
        }

        $this->whaapi->setCredentials($config->apikey, $config->base_url);
        $res = $this->whaapi->listarInstancias();

        if (!$res['success']) {
            echo json_encode(['success' => false, 'status' => 'unknown']);
            return;
        }

        $instancias = $res['data']['instances'] ?? ($res['data'] ?? []);
        $statusFinal = 'disconnected';
        foreach ($instancias as $inst) {
            $instName = $inst['instance'] ?? ($inst['name'] ?? ($inst['instanceName'] ?? ''));
            if (strtolower($instName) === strtolower($nome)) {
                $statusFinal = strtolower($inst['status'] ?? ($inst['state'] ?? 'disconnected'));
                break;
            }
        }

        echo json_encode(['success' => true, 'status' => $statusFinal]);
    }

    public function enviarMensagem()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'vOs')) {
            echo json_encode(['success' => false, 'message' => 'Você não tem permissão para enviar mensagens.']);
            return;
        }

        $numero = $this->input->post('numero');
        $mensagem = $this->input->post('mensagem');

        if (empty($numero) || empty($mensagem)) {
            echo json_encode(['success' => false, 'message' => 'Número e mensagem são obrigatórios.']);
            return;
        }

        $config = $this->whatsapp_model->getLatestConfig();
        if (!$config) {
            echo json_encode(['success' => false, 'message' => 'WhatsApp não configurado.']);
            return;
        }

        $this->whaapi->setCredentials($config->apikey, $config->base_url);
        $res = $this->whaapi->enviarTexto($config->instancia, $numero, $mensagem, 'Manual');

        if ($res['success']) {
            log_info('Enviou mensagem via WhatsApp para ' . $numero);
            echo json_encode(['success' => true, 'message' => 'Mensagem enviada com sucesso!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao enviar: ' . $res['message']]);
        }
    }

    public function reenviar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            echo json_encode(['success' => false, 'message' => 'Permissão negada.']);
            return;
        }

        $id = $this->input->post('id');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID do log não fornecido.']);
            return;
        }

        $log = $this->whatsapp_model->getLogById($id);
        if (!$log) {
            echo json_encode(['success' => false, 'message' => 'Log não encontrado.']);
            return;
        }

        $config = $this->whatsapp_model->getLatestConfig();
        if (!$config) {
            echo json_encode(['success' => false, 'message' => 'WhatsApp não configurado.']);
            return;
        }

        $this->whaapi->setCredentials($config->apikey, $config->base_url);
        $res = $this->whaapi->enviarTexto($config->instancia, $log->destinatario, $log->mensagem);

        $status = $res['success'] ? 'enviado' : 'falhou';
        $erro = $res['success'] ? null : ($res['message'] ?? 'Erro desconhecido');

        // Update existing log
        $this->whatsapp_model->updateLog($id, $status, $erro);

        if ($res['success']) {
            echo json_encode(['success' => true, 'message' => 'Mensagem reenviada com sucesso!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao reenviar: ' . $res['message']]);
        }
    }
}
