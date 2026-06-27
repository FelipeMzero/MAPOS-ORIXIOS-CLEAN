<?php

class Whatsapp_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getLatestConfig()
    {
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        return $this->db->get('whatsapp_config')->row();
    }

    public function add($table, $data)
    {
        $this->db->insert($table, $data);
        return $this->db->affected_rows() == 1;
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
        return $this->db->affected_rows() == 1;
    }

    public function getAllConfigs()
    {
        return $this->db->get('whatsapp_config')->result();
    }

    public function logMensagem($destinatario, $mensagem, $tipo, $status, $erro = null)
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `msg_log` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `destinatario` VARCHAR(50) NOT NULL,
                `mensagem` TEXT NOT NULL,
                `tipo` VARCHAR(50) DEFAULT NULL,
                `status` VARCHAR(20) DEFAULT 'pendente',
                `erro` TEXT DEFAULT NULL,
                `data_envio` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ");

        $data = [
            'destinatario' => $destinatario,
            'mensagem' => $mensagem,
            'tipo' => $tipo,
            'status' => $status,
            'erro' => $erro,
            'data_envio' => date('Y-m-d H:i:s')
        ];
        return $this->db->insert('msg_log', $data);
    }

    public function getLogs($limit = 10, $start = 0)
    {
        // Try creating table if not exists, in case getLogs is called before any log is written
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `msg_log` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `destinatario` VARCHAR(50) NOT NULL,
                `mensagem` TEXT NOT NULL,
                `tipo` VARCHAR(50) DEFAULT NULL,
                `status` VARCHAR(20) DEFAULT 'pendente',
                `erro` TEXT DEFAULT NULL,
                `data_envio` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ");

        $this->db->order_by('id', 'desc');
        $this->db->limit($limit, $start);
        return $this->db->get('msg_log')->result();
    }

    public function countLogs()
    {
        // Try creating table if not exists
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `msg_log` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `destinatario` VARCHAR(50) NOT NULL,
                `mensagem` TEXT NOT NULL,
                `tipo` VARCHAR(50) DEFAULT NULL,
                `status` VARCHAR(20) DEFAULT 'pendente',
                `erro` TEXT DEFAULT NULL,
                `data_envio` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ");

        return $this->db->count_all('msg_log');
    }

    public function getLogById($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('msg_log')->row();
    }

    public function updateLog($id, $status, $erro = null)
    {
        $data = [
            'status' => $status,
            'erro' => $erro,
            'data_envio' => date('Y-m-d H:i:s')
        ];
        $this->db->where('id', $id);
        return $this->db->update('msg_log', $data);
    }
}
