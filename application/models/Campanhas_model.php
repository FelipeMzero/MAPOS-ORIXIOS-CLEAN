<?php

class Campanhas_model extends CI_Model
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
        return $this->db->get('campanhas')->row();
    }

    public function add($table, $data)
    {
        $this->db->insert($table, $data);
        if ($this->db->affected_rows() == '1') {
            return $this->db->insert_id();
        }
        return false;
    }

    public function edit($table, $data, $fieldID, $ID)
    {
        $this->db->where($fieldID, $ID);
        $this->db->update($table, $data);
        return $this->db->affected_rows() >= 0;
    }

    public function delete($table, $fieldID, $ID)
    {
        $this->db->where($fieldID, $ID);
        $this->db->delete($table);
        return $this->db->affected_rows() == '1';
    }

    public function count($table)
    {
        return $this->db->count_all($table);
    }

    public function getCampanhasComTemplate($perpage = 0, $start = 0, $pesquisa = '')
    {
        $this->db->select('campanhas.*, msg_templates.titulo as template_titulo');
        $this->db->from('campanhas');
        $this->db->join('msg_templates', 'campanhas.template_id = msg_templates.id', 'left');
        $this->db->order_by('campanhas.id', 'desc');
        $this->db->limit($perpage, $start);

        if ($pesquisa) {
            $this->db->group_start();
            $this->db->like('campanhas.titulo', $pesquisa);
            $this->db->group_end();
        }

        return $this->db->get()->result();
    }

    public function getLogsCampanha($campanha_id)
    {
        $this->db->select('campanhas_log.*, clientes.nomeCliente');
        $this->db->from('campanhas_log');
        $this->db->join('clientes', 'campanhas_log.cliente_id = clientes.idClientes', 'left');
        $this->db->where('campanha_id', $campanha_id);
        $this->db->order_by('id', 'asc');
        return $this->db->get()->result();
    }
}
