<?php

class Templates_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get($table, $fields, $where = '', $perpage = 0, $start = 0, $one = false, $array = 'array')
    {
        $this->db->select($fields);
        $this->db->from($table);
        $this->db->order_by('id', 'desc');
        $this->db->limit($perpage, $start);
        if ($where) {
            $this->db->group_start();
            $this->db->like('titulo', $where);
            $this->db->or_like('mensagem', $where);
            $this->db->or_like('categoria', $where);
            $this->db->group_end();
        }

        $query = $this->db->get();

        $result = ! $one ? $query->result() : $query->row();

        return $result;
    }

    public function getById($id)
    {
        $this->db->where('id', $id);
        $this->db->limit(1);

        return $this->db->get('msg_templates')->row();
    }

    public function add($table, $data)
    {
        $this->db->insert($table, $data);
        if ($this->db->affected_rows() == '1') {
            return true;
        }

        return false;
    }

    public function edit($table, $data, $fieldID, $ID)
    {
        $this->db->where($fieldID, $ID);
        $this->db->update($table, $data);

        if ($this->db->affected_rows() >= 0) {
            return true;
        }

        return false;
    }

    public function delete($table, $fieldID, $ID)
    {
        $this->db->where($fieldID, $ID);
        $this->db->delete($table);
        if ($this->db->affected_rows() == '1') {
            return true;
        }

        return false;
    }

    public function count($table)
    {
        return $this->db->count_all($table);
    }

    public function processarCliente($template_id, $cliente)
    {
        $template = $this->getById($template_id);
        if (!$template) {
            return "Template não encontrado.";
        }

        $this->load->model('mapos_model');
        $emitente = $this->mapos_model->getEmitente();
        $empresa = $emitente ? $emitente->nome : 'Empresa';

        $nome = is_object($cliente) ? ($cliente->nomeCliente ?? '') : $cliente;

        $texto = $template->mensagem;
        $texto = str_replace('{nome_cliente}', $nome, $texto);
        $texto = str_replace('{empresa}',      $empresa, $texto);
        $texto = str_replace('{num_os}',       '', $texto);
        $texto = str_replace('{tecnico}',      '', $texto);
        $texto = str_replace('{valor}',        '', $texto);
        $texto = str_replace('{data_hora}',    date('d/m/Y H:i'), $texto);
        $texto = str_replace('{link_cobranca}', '', $texto);

        return $texto;
    }

    public function getByCategoria($categoria)
    {
        $this->db->where('categoria', $categoria);
        $this->db->order_by('id', 'asc');
        $this->db->limit(1);
        return $this->db->get('msg_templates')->row();
    }

    public function getCadastroTemplate()
    {
        $this->db->like('titulo', 'Cadastro');
        $this->db->limit(1);
        return $this->db->get('msg_templates')->row();
    }

    public function getOsIniciadaTemplate()
    {
        $this->db->like('titulo', 'Iniciada');
        $this->db->limit(1);
        return $this->db->get('msg_templates')->row();
    }

    public function getPagamentoConfirmadoTemplate()
    {
        $this->db->like('titulo', 'Pagamento Confirmado');
        $this->db->limit(1);
        return $this->db->get('msg_templates')->row();
    }

    public function getOsFinalizadaTemplate()
    {
        $this->db->like('titulo', 'Finalizada');
        $this->db->limit(1);
        return $this->db->get('msg_templates')->row();
    }

    public function processar($template_id, $os_id)
    {
        $template = $this->getById($template_id);
        if (!$template) {
            return "Template não encontrado.";
        }

        $this->load->model('os_model');
        $os = $this->os_model->getById($os_id);
        if (!$os) {
            return "OS não encontrada.";
        }

        $this->load->model('mapos_model');
        $emitente = $this->mapos_model->getEmitente();
        $empresa = $emitente ? $emitente->nome : 'Empresa';

        $tecnico = $os->nome_tecnico ? $os->nome_tecnico : ($os->nome ? $os->nome : 'Não designado');
        $valor = 'R$ ' . number_format($os->valorTotal, 2, ',', '.');
        $data_hora = date('d/m/Y H:i');

        $this->load->model('cobrancas_model');
        $cobranca = $this->cobrancas_model->getByOsId($os_id);
        $link_cobranca = $cobranca && !empty($cobranca->link)
            ? $cobranca->link
            : base_url('index.php/os/visualizar/' . $os->idOs);

        $texto = $template->mensagem;
        $texto = str_replace('{nome_cliente}', $os->nomeCliente ?? '', $texto);
        $texto = str_replace('{num_os}',       $os->idOs ?? '', $texto);
        $texto = str_replace('{tecnico}',      $tecnico, $texto);
        $texto = str_replace('{valor}',        $valor, $texto);
        $texto = str_replace('{data_hora}',    $data_hora, $texto);
        $texto = str_replace('{empresa}',      $empresa, $texto);
        $texto = str_replace('{link_cobranca}', $link_cobranca, $texto);

        return $texto;
    }
}
