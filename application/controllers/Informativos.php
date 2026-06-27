<?php

if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Informativos extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('whaapi');
        $this->data['menuConfiguracoes'] = 'WhatsApp';
    }

    public function index()
    {
        $this->gerenciar();
    }

    public function gerenciar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para gerenciar informativos.');
            redirect(base_url());
        }

        $pesquisa = $this->input->get('pesquisa');
        $this->load->library('pagination');

        $this->data['configuration']['base_url'] = site_url('informativos/gerenciar/');
        
        $this->db->from('informativos');
        if ($pesquisa) {
            $this->db->like('titulo', $pesquisa);
        }
        $this->data['configuration']['total_rows'] = $this->db->count_all_results();
        
        if ($pesquisa) {
            $this->data['configuration']['suffix'] = "?pesquisa={$pesquisa}";
            $this->data['configuration']['first_url'] = base_url("index.php/informativos") . "\?pesquisa={$pesquisa}";
        }

        $this->pagination->initialize($this->data['configuration']);
        
        $this->db->select('*');
        $this->db->from('informativos');
        if ($pesquisa) {
            $this->db->like('titulo', $pesquisa);
        }
        $this->db->order_by('id', 'desc');
        $this->db->limit($this->data['configuration']['per_page'], $this->uri->segment(3));
        $this->data['results'] = $this->db->get()->result();

        $this->data['view'] = 'informativos/informativos';
        return $this->layout();
    }

    public function criar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        $this->form_validation->set_rules('titulo', 'Título', 'trim|required');
        $this->form_validation->set_rules('mensagem', 'Mensagem', 'trim|required');
        $this->form_validation->set_rules('tipo', 'Tipo de Informativo', 'required');

        if ($this->form_validation->run() == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="alert alert-danger">' . validation_errors() . '</div>' : false);
        } else {
            $data = [
                'titulo' => $this->input->post('titulo'),
                'mensagem' => $this->input->post('mensagem'),
                'tipo' => $this->input->post('tipo'),
                'enviado' => 0
            ];

            if ($this->input->post('agendar') == '1' && $this->input->post('agendado')) {
                $data['agendado'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $this->input->post('agendado'))));
            }

            if ($this->db->insert('informativos', $data)) {
                $this->session->set_flashdata('success', 'Informativo cadastrado com sucesso!');
                log_info('Criou informativo de WhatsApp.');
                redirect(site_url('informativos'));
            } else {
                $this->data['custom_error'] = '<div class="alert alert-danger"><p>Ocorreu um erro ao salvar.</p></div>';
            }
        }

        $this->data['view'] = 'informativos/criar';
        return $this->layout();
    }

    public function enviar($id)
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $informativo = $this->db->get_where('informativos', ['id' => $id])->row();
        if (!$informativo) {
            $this->session->set_flashdata('error', 'Informativo não encontrado.');
            redirect(site_url('informativos'));
        }

        $this->load->model('whatsapp_model');
        $config = $this->whatsapp_model->getLatestConfig();
        if (!$config) {
            $this->session->set_flashdata('error', 'WhatsApp não está configurado.');
            redirect(site_url('informativos'));
        }

        $this->whaapi->setCredentials($config->apikey, $config->base_url);

        // Obter clientes com celular ou telefone cadastrados
        $this->db->select('*');
        $this->db->from('clientes');
        $this->db->where('fornecedor', 0);
        $this->db->group_start();
        $this->db->where('celular IS NOT NULL AND celular != ""');
        $this->db->or_where('telefone IS NOT NULL AND telefone != ""');
        $this->db->group_end();
        $clientes = $this->db->get()->result();

        if (empty($clientes)) {
            $this->session->set_flashdata('error', 'Nenhum cliente com telefone cadastrado para receber.');
            redirect(site_url('informativos'));
        }

        $enviados = 0;
        $erros = 0;

        foreach ($clientes as $cliente) {
            $numero = !empty($cliente->celular) ? $cliente->celular : $cliente->telefone;
            
            // Substituir empresa e nome do cliente para fins de personalização se o usuário colocou no informativo
            $texto = $informativo->mensagem;
            $texto = str_replace('{nome_cliente}', $cliente->nomeCliente, $texto);

            $res = $this->whaapi->enviarTexto($config->instancia, $numero, $texto);

            if ($res['success']) {
                $enviados++;
            } else {
                $erros++;
            }

            // Delay para evitar banimento
            usleep(rand(1000000, 2000000));
        }

        $this->db->where('id', $id)->update('informativos', ['enviado' => 1]);

        $this->session->set_flashdata('success', "Informativo enviado! Sucessos: {$enviados}, Erros: {$erros}");
        redirect(site_url('informativos'));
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
            redirect(site_url('informativos'));
        }

        $this->db->where('id', $id)->delete('informativos');
        log_info('Excluiu informativo. ID: ' . $id);
        $this->session->set_flashdata('success', 'Informativo excluído com sucesso!');
        redirect(site_url('informativos'));
    }
}
