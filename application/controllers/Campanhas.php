<?php

if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Campanhas extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('campanhas_model');
        $this->load->model('templates_model');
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
            $this->session->set_flashdata('error', 'Você não tem permissão para gerenciar campanhas.');
            redirect(base_url());
        }

        $pesquisa = $this->input->get('pesquisa');
        $this->load->library('pagination');

        $this->data['configuration']['base_url'] = site_url('campanhas/gerenciar/');
        $this->data['configuration']['total_rows'] = $this->campanhas_model->count('campanhas');
        if ($pesquisa) {
            $this->data['configuration']['suffix'] = "?pesquisa={$pesquisa}";
            $this->data['configuration']['first_url'] = base_url("index.php/campanhas") . "\?pesquisa={$pesquisa}";
        }

        $this->pagination->initialize($this->data['configuration']);
        $this->data['results'] = $this->campanhas_model->getCampanhasComTemplate($this->data['configuration']['per_page'], $this->uri->segment(3), $pesquisa);

        $this->data['view'] = 'campanhas/campanhas';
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

        $this->form_validation->set_rules('titulo', 'Título da Campanha', 'trim|required');
        $this->form_validation->set_rules('template_id', 'Template', 'required');
        $this->form_validation->set_rules('segmento', 'Segmento', 'required');

        if ($this->form_validation->run() == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="alert alert-danger">' . validation_errors() . '</div>' : false);
        } else {
            $segmento = $this->input->post('segmento');
            $grupo_filtro = $this->input->post('grupo_filtro');
            
            // Contar total de alvos
            $this->db->select('COUNT(*) as total');
            $this->db->from('clientes');
            $this->db->where('fornecedor', 0);
            $this->db->group_start();
            $this->db->where('celular IS NOT NULL AND celular != ""');
            $this->db->or_where('telefone IS NOT NULL AND telefone != ""');
            $this->db->group_end();
            
            if ($segmento == 'Grupo' && !empty($grupo_filtro)) {
                $this->db->where('cidade', $grupo_filtro);
            }
            $total_alvos = $this->db->get()->row()->total;

            $data = [
                'titulo' => $this->input->post('titulo'),
                'template_id' => $this->input->post('template_id'),
                'segmento' => $segmento,
                'grupo_filtro' => $segmento == 'Grupo' ? $grupo_filtro : null,
                'status' => 'rascunho',
                'total_alvos' => $total_alvos,
                'total_enviados' => 0,
                'total_erros' => 0
            ];

            if ($this->input->post('agendar') == '1' && $this->input->post('agendado_para')) {
                $data['agendado_para'] = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $this->input->post('agendado_para'))));
                $data['status'] = 'agendado';
            }

            if ($this->campanhas_model->add('campanhas', $data)) {
                $this->session->set_flashdata('success', 'Campanha criada com sucesso!');
                log_info('Criou campanha de WhatsApp.');
                redirect(site_url('campanhas'));
            } else {
                $this->data['custom_error'] = '<div class="alert alert-danger"><p>Ocorreu um erro ao salvar.</p></div>';
            }
        }

        // Listar templates de promoção ou informativos
        $this->data['templates'] = $this->db->get('msg_templates')->result();
        
        // Listar cidades únicas dos clientes para agrupamento
        $this->db->select('DISTINCT(cidade) as cidade');
        $this->db->from('clientes');
        $this->db->where('cidade IS NOT NULL AND cidade != ""');
        $this->db->order_by('cidade', 'asc');
        $this->data['cidades'] = $this->db->get()->result();

        $this->data['view'] = 'campanhas/criar';
        return $this->layout();
    }

    public function disparar($id)
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $campanha = $this->campanhas_model->getById($id);
        if (!$campanha) {
            $this->session->set_flashdata('error', 'Campanha não encontrada.');
            redirect(site_url('campanhas'));
        }

        if ($campanha->status == 'enviando' || $campanha->status == 'concluido') {
            $this->session->set_flashdata('error', 'Esta campanha já foi enviada ou está em processo de envio.');
            redirect(site_url('campanhas'));
        }

        // Atualiza status para enviando
        $this->campanhas_model->edit('campanhas', ['status' => 'enviando'], 'id', $id);

        $this->load->model('whatsapp_model');
        $config = $this->whatsapp_model->getLatestConfig();
        if (!$config) {
            $this->campanhas_model->edit('campanhas', ['status' => 'erro'], 'id', $id);
            $this->session->set_flashdata('error', 'WhatsApp não está configurado.');
            redirect(site_url('campanhas'));
        }

        $this->whaapi->setCredentials($config->apikey, $config->base_url);

        // Obter template
        $template = $this->templates_model->getById($campanha->template_id);
        if (!$template) {
            $this->campanhas_model->edit('campanhas', ['status' => 'erro'], 'id', $id);
            $this->session->set_flashdata('error', 'Template da campanha não encontrado.');
            redirect(site_url('campanhas'));
        }

        $this->load->model('mapos_model');
        $emitente = $this->mapos_model->getEmitente();
        $empresa = $emitente ? $emitente->nome : 'Empresa';

        // Obter alvos
        $this->db->select('*');
        $this->db->from('clientes');
        $this->db->where('fornecedor', 0);
        $this->db->group_start();
        $this->db->where('celular IS NOT NULL AND celular != ""');
        $this->db->or_where('telefone IS NOT NULL AND telefone != ""');
        $this->db->group_end();

        if ($campanha->segmento == 'Grupo' && !empty($campanha->grupo_filtro)) {
            $this->db->where('cidade', $campanha->grupo_filtro);
        }

        $clientes = $this->db->get()->result();
        
        $enviados = 0;
        $erros = 0;

        foreach ($clientes as $cliente) {
            $numero = !empty($cliente->celular) ? $cliente->celular : $cliente->telefone;
            
            // Processar texto
            $texto = $template->mensagem;
            $texto = str_replace('{nome_cliente}', $cliente->nomeCliente, $texto);
            $texto = str_replace('{empresa}', $empresa, $texto);
            $texto = str_replace('{num_os}', '', $texto);
            $texto = str_replace('{tecnico}', '', $texto);
            $texto = str_replace('{valor}', '', $texto);
            $texto = str_replace('{data_hora}', '', $texto);

            // Enviar
            $res = $this->whaapi->enviarTexto($config->instancia, $numero, $texto);

            $logData = [
                'campanha_id' => $id,
                'cliente_id' => $cliente->idClientes,
                'telefone' => $numero,
                'status' => $res['success'] ? 'enviado' : 'erro',
                'resposta' => $res['success'] ? 'OK' : ($res['message'] ?? 'Erro desconhecido')
            ];
            $this->db->insert('campanhas_log', $logData);

            if ($res['success']) {
                $enviados++;
            } else {
                $erros++;
            }

            // Delay de 1 a 2 segundos para evitar banimento
            usleep(rand(1000000, 2000000));
        }

        // Atualizar status final
        $finalStatus = ($erros == count($clientes)) ? 'erro' : 'concluido';
        $this->campanhas_model->edit('campanhas', [
            'status' => $finalStatus,
            'total_enviados' => $enviados,
            'total_erros' => $erros
        ], 'id', $id);

        $this->session->set_flashdata('success', "Campanha disparada! Enviados: {$enviados}, Erros: {$erros}");
        redirect(site_url('campanhas'));
    }

    public function relatorio($id)
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
            $this->session->set_flashdata('error', 'Sem permissão.');
            redirect(base_url());
        }

        $campanha = $this->campanhas_model->getById($id);
        if (!$campanha) {
            $this->session->set_flashdata('error', 'Campanha não encontrada.');
            redirect(site_url('campanhas'));
        }

        $this->data['campanha'] = $campanha;
        $this->data['logs'] = $this->campanhas_model->getLogsCampanha($id);
        $this->data['view'] = 'campanhas/relatorio';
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
            redirect(site_url('campanhas'));
        }

        // Remover logs primeiro
        $this->db->where('campanha_id', $id)->delete('campanhas_log');
        
        $this->campanhas_model->delete('campanhas', 'id', $id);
        log_info('Excluiu campanha de mensagem. ID: ' . $id);
        $this->session->set_flashdata('success', 'Campanha excluída com sucesso!');
        redirect(site_url('campanhas'));
    }
}
