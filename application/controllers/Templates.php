<?php

if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Templates extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('templates_model');
        $this->data['menuTemplates'] = 'Templates';
    }

    public function index()
    {
        $this->gerenciar();
    }

    public function gerenciar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para configurar templates.');
            redirect(base_url());
        }

        $pesquisa = $this->input->get('pesquisa');
        $this->load->library('pagination');

        $this->data['configuration']['base_url'] = site_url('templates/gerenciar/');
        $this->data['configuration']['total_rows'] = $this->templates_model->count('msg_templates');
        if ($pesquisa) {
            $this->data['configuration']['suffix'] = "?pesquisa={$pesquisa}";
            $this->data['configuration']['first_url'] = base_url("index.php/templates") . "\?pesquisa={$pesquisa}";
        }

        $this->pagination->initialize($this->data['configuration']);
        $this->data['results'] = $this->templates_model->get('msg_templates', '*', $pesquisa, $this->data['configuration']['per_page'], $this->uri->segment(3));

        $this->data['view'] = 'templates/templates';
        return $this->layout();
    }

    public function adicionar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        $this->form_validation->set_rules('titulo', 'Título', 'trim|required');
        $this->form_validation->set_rules('categoria', 'Categoria', 'trim|required');
        $this->form_validation->set_rules('mensagem', 'Mensagem', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = [
                'titulo'    => $this->input->post('titulo'),
                'categoria' => $this->input->post('categoria'),
                'mensagem'  => $this->input->post('mensagem'),
                'variaveis' => '{nome_cliente},{num_os},{tecnico},{valor},{data_hora},{empresa},{link_cobranca}'
            ];

            if ($this->templates_model->add('msg_templates', $data) == true) {
                $this->session->set_flashdata('success', 'Template adicionado com sucesso!');
                log_info('Adicionou um template de mensagem');
                redirect(site_url('templates'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro ao salvar.</p></div>';
            }
        }

        $this->data['view'] = 'templates/adicionar';
        return $this->layout();
    }

    public function editar()
    {
        if (! $this->uri->segment(3) || ! is_numeric($this->uri->segment(3)) || ! $this->templates_model->getById($this->uri->segment(3))) {
            $this->session->set_flashdata('error', 'Template não encontrado.');
            redirect('templates');
        }

        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        $this->form_validation->set_rules('titulo', 'Título', 'trim|required');
        $this->form_validation->set_rules('categoria', 'Categoria', 'trim|required');
        $this->form_validation->set_rules('mensagem', 'Mensagem', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $data = [
                'titulo' => $this->input->post('titulo'),
                'categoria' => $this->input->post('categoria'),
                'mensagem' => $this->input->post('mensagem'),
            ];

            if ($this->templates_model->edit('msg_templates', $data, 'id', $this->input->post('id')) == true) {
                $this->session->set_flashdata('success', 'Template atualizado com sucesso!');
                log_info('Editou template de mensagem. ID: ' . $this->input->post('id'));
                redirect(site_url('templates'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro ao salvar.</p></div>';
            }
        }

        $this->data['result'] = $this->templates_model->getById($this->uri->segment(3));
        $this->data['view'] = 'templates/editar';
        return $this->layout();
    }

    public function excluir()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $id = $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error', 'Erro ao excluir.');
            redirect(site_url('templates'));
        }

        $this->templates_model->delete('msg_templates', 'id', $id);
        log_info('Excluiu template de mensagem. ID: ' . $id);
        $this->session->set_flashdata('success', 'Template excluído com sucesso!');
        redirect(site_url('templates'));
    }

    public function enviar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'vOs')) {
            echo json_encode(['success' => false, 'message' => 'Sem permissão.']);
            return;
        }

        $template_id = $this->input->post('template_id');
        $os_id       = $this->input->post('os_id');
        $cliente_id  = $this->input->post('cliente_id');
        $numero      = $this->input->post('numero');

        if (!$template_id) {
            echo json_encode(['success' => false, 'message' => 'Template não informado.']);
            return;
        }

        $this->load->library('whaapi');
        $this->load->model('whatsapp_model');
        $config = $this->whatsapp_model->getLatestConfig();

        if (!$config) {
            echo json_encode(['success' => false, 'message' => 'WhatsApp não configurado. Acesse o menu WhatsApp.']);
            return;
        }

        $this->whaapi->setCredentials($config->apikey, $config->base_url);

        // Processar mensagem e obter telefone
        if ($os_id) {
            $this->load->model('os_model');
            $os = $this->os_model->getById($os_id);
            if (!$os) {
                echo json_encode(['success' => false, 'message' => 'OS não encontrada.']);
                return;
            }
            $mensagem = $this->templates_model->processar($template_id, $os_id);
            $telefone = $numero ?: ($os->celularCliente ?? ($os->telefoneCliente ?? null));
        } elseif ($cliente_id) {
            $this->load->model('clientes_model');
            $cliente = $this->clientes_model->getById($cliente_id);
            if (!$cliente) {
                echo json_encode(['success' => false, 'message' => 'Cliente não encontrado.']);
                return;
            }
            $mensagem = $this->templates_model->processarCliente($template_id, $cliente);
            $telefone = $numero ?: ($cliente->celular ?? ($cliente->telefone ?? null));
        } else {
            echo json_encode(['success' => false, 'message' => 'Informe os_id ou cliente_id.']);
            return;
        }

        if (empty($telefone)) {
            echo json_encode(['success' => false, 'message' => 'Cliente sem número de telefone cadastrado.']);
            return;
        }

        $tipo = 'Template Manual (ID: ' . $template_id . ')';
        $res = $this->whaapi->enviarTexto($config->instancia, $telefone, $mensagem, $tipo);

        if ($res['success']) {
            log_info('Enviou template WhatsApp. Template ID: ' . $template_id);
            echo json_encode(['success' => true, 'message' => 'Mensagem enviada com sucesso! 📱']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao enviar: ' . $res['message']]);
        }
    }

    public function preview()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'vOs')) {
            echo json_encode(['success' => false, 'message' => 'Sem permissão.']);
            return;
        }

        $template_id = $this->input->get('template_id');
        $os_id = $this->input->get('os_id');

        if (!$template_id || !$os_id) {
            echo json_encode(['success' => false, 'message' => 'Parâmetros inválidos.']);
            return;
        }

        $texto = $this->templates_model->processar($template_id, $os_id);
        echo json_encode(['success' => true, 'mensagem' => $texto]);
    }
}
