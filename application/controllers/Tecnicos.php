<?php

if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Tecnicos extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('form');
        $this->load->model('tecnicos_model');
        $this->data['menuTecnicos'] = 'Tecnicos';
    }

    public function index()
    {
        $this->gerenciar();
    }

    public function gerenciar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'vTecnico')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para visualizar técnicos.');
            redirect(base_url());
        }

        $pesquisa = $this->input->get('pesquisa');

        $this->load->library('pagination');

        $this->data['configuration']['base_url'] = site_url('tecnicos/gerenciar/');
        $this->data['configuration']['total_rows'] = $this->tecnicos_model->count('tecnicos');
        if ($pesquisa) {
            $this->data['configuration']['suffix'] = "?pesquisa={$pesquisa}";
            $this->data['configuration']['first_url'] = base_url("index.php/tecnicos") . "\?pesquisa={$pesquisa}";
        }

        $this->pagination->initialize($this->data['configuration']);

        $this->data['results'] = $this->tecnicos_model->get('tecnicos', '*', $pesquisa, $this->data['configuration']['per_page'], $this->uri->segment(3));

        $this->data['view'] = 'tecnicos/tecnicos';

        return $this->layout();
    }

    public function adicionar()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'aTecnico')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para adicionar técnicos.');
            redirect(base_url());
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        $this->form_validation->set_rules('nome', 'Nome', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');

        if ($this->form_validation->run() == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $foto = null;

            // Fazer upload da foto
            if (!empty($_FILES['userfile']['name'])) {
                $foto = $this->do_upload();
            }

            $data = [
                'nome' => $this->input->post('nome'),
                'cpf' => $this->input->post('cpf'),
                'telefone' => $this->input->post('telefone'),
                'email' => $this->input->post('email'),
                'logradouro' => $this->input->post('logradouro'),
                'numero' => $this->input->post('numero'),
                'bairro' => $this->input->post('bairro'),
                'cidade' => $this->input->post('cidade'),
                'estado' => $this->input->post('estado'),
                'cep' => $this->input->post('cep'),
                'cargo' => $this->input->post('cargo'),
                'situacao' => $this->input->post('situacao'),
                'foto' => $foto
            ];

            if ($this->tecnicos_model->add('tecnicos', $data) == true) {
                $this->session->set_flashdata('success', 'Técnico adicionado com sucesso!');
                log_info('Adicionou um técnico');
                redirect(site_url('tecnicos/'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro ao salvar o registro.</p></div>';
            }
        }

        $this->data['view'] = 'tecnicos/adicionar';
        return $this->layout();
    }

    public function editar()
    {
        if (! $this->uri->segment(3) || ! is_numeric($this->uri->segment(3)) || ! $this->tecnicos_model->getById($this->uri->segment(3))) {
            $this->session->set_flashdata('error', 'Técnico não encontrado ou parâmetro inválido.');
            redirect('tecnicos/gerenciar');
        }

        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'eTecnico')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para editar técnicos.');
            redirect(base_url());
        }

        $this->load->library('form_validation');
        $this->data['custom_error'] = '';

        $this->form_validation->set_rules('nome', 'Nome', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');

        $tecnico = $this->tecnicos_model->getById($this->uri->segment(3));

        if ($this->form_validation->run() == false) {
            $this->data['custom_error'] = (validation_errors() ? '<div class="form_error">' . validation_errors() . '</div>' : false);
        } else {
            $foto = $tecnico->foto;

            // Se nova foto foi enviada
            if (!empty($_FILES['userfile']['name'])) {
                // Upload da nova foto
                $nova_foto = $this->do_upload();
                if ($nova_foto) {
                    // Deletar foto antiga se existia
                    if ($foto && file_exists(FCPATH . 'assets/tecnicos/' . $foto)) {
                        @unlink(FCPATH . 'assets/tecnicos/' . $foto);
                    }
                    $foto = $nova_foto;
                }
            }

            $data = [
                'nome' => $this->input->post('nome'),
                'cpf' => $this->input->post('cpf'),
                'telefone' => $this->input->post('telefone'),
                'email' => $this->input->post('email'),
                'logradouro' => $this->input->post('logradouro'),
                'numero' => $this->input->post('numero'),
                'bairro' => $this->input->post('bairro'),
                'cidade' => $this->input->post('cidade'),
                'estado' => $this->input->post('estado'),
                'cep' => $this->input->post('cep'),
                'cargo' => $this->input->post('cargo'),
                'situacao' => $this->input->post('situacao'),
                'foto' => $foto
            ];

            if ($this->tecnicos_model->edit('tecnicos', $data, 'idTecnicos', $this->input->post('idTecnicos')) == true) {
                $this->session->set_flashdata('success', 'Técnico editado com sucesso!');
                log_info('Alterou um técnico. ID: ' . $this->input->post('idTecnicos'));
                redirect(site_url('tecnicos/editar/') . $this->input->post('idTecnicos'));
            } else {
                $this->data['custom_error'] = '<div class="form_error"><p>Ocorreu um erro ao atualizar o registro.</p></div>';
            }
        }

        $this->data['result'] = $this->tecnicos_model->getById($this->uri->segment(3));
        $this->data['view'] = 'tecnicos/editar';

        return $this->layout();
    }

    public function excluir()
    {
        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'dTecnico')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para excluir técnicos.');
            redirect(base_url());
        }

        $id = $this->input->post('id');
        if ($id == null) {
            $this->session->set_flashdata('error', 'Erro ao tentar excluir técnico.');
            redirect(site_url('tecnicos/gerenciar/'));
        }

        $tecnico = $this->tecnicos_model->getById($id);
        if ($tecnico && $tecnico->foto && file_exists(FCPATH . 'assets/tecnicos/' . $tecnico->foto)) {
            @unlink(FCPATH . 'assets/tecnicos/' . $tecnico->foto);
        }

        $this->tecnicos_model->delete('tecnicos', 'idTecnicos', $id);

        log_info('Removeu um técnico. ID: ' . $id);

        $this->session->set_flashdata('success', 'Técnico excluído com sucesso!');
        redirect(site_url('tecnicos/gerenciar/'));
    }

    public function historico()
    {
        if (! $this->uri->segment(3) || ! is_numeric($this->uri->segment(3)) || ! $this->tecnicos_model->getById($this->uri->segment(3))) {
            $this->session->set_flashdata('error', 'Técnico não encontrado ou parâmetro inválido.');
            redirect('tecnicos/gerenciar');
        }

        if (! $this->permission->checkPermission($this->session->userdata('permissao'), 'vTecnico')) {
            $this->session->set_flashdata('error', 'Você não tem permissão para visualizar técnicos.');
            redirect(base_url());
        }

        $id = $this->uri->segment(3);
        $this->data['result'] = $this->tecnicos_model->getById($id);
        $this->data['results'] = $this->tecnicos_model->getOsByTecnico($id);

        $this->data['view'] = 'tecnicos/historico';
        return $this->layout();
    }

    protected function do_upload()
    {
        $this->load->library('upload');

        $image_upload_folder = FCPATH . 'assets/tecnicos/';

        if (!file_exists($image_upload_folder)) {
            mkdir($image_upload_folder, DIR_WRITE_MODE, true);
        }

        $config = [
            'upload_path' => $image_upload_folder,
            'allowed_types' => 'png|jpg|jpeg|gif|bmp',
            'max_size' => 2048,
            'remove_spaces' => true,
            'encrypt_name' => true,
        ];

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('userfile')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            return null;
        } else {
            $data = $this->upload->data();
            return $data['file_name'];
        }
    }
}
