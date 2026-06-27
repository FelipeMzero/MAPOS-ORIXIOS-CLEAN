<?php

if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Cron extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('campanhas_model');
        $this->load->model('templates_model');
        $this->load->library('whaapi');
    }

    public function processarCampanhas()
    {
        // Encontrar campanhas agendadas que passaram do horário e estão como 'agendado'
        $this->db->select('*');
        $this->db->from('campanhas');
        $this->db->where('status', 'agendado');
        $this->db->where('agendado_para <=', date('Y-m-d H:i:s'));
        $campanhas = $this->db->get()->result();

        if (empty($campanhas)) {
            echo "Nenhuma campanha agendada para processar.\n";
            return;
        }

        $this->load->model('whatsapp_model');
        $config = $this->whatsapp_model->getLatestConfig();
        if (!$config) {
            echo "Erro: WhatsApp não configurado.\n";
            return;
        }

        $this->whaapi->setCredentials($config->apikey, $config->base_url);

        $this->load->model('mapos_model');
        $emitente = $this->mapos_model->getEmitente();
        $empresa = $emitente ? $emitente->nome : 'Empresa';

        foreach ($campanhas as $campanha) {
            echo "Processando campanha: " . $campanha->titulo . "\n";
            
            // Atualiza status para enviando
            $this->campanhas_model->edit('campanhas', ['status' => 'enviando'], 'id', $campanha->id);

            // Obter template
            $template = $this->templates_model->getById($campanha->template_id);
            if (!$template) {
                $this->campanhas_model->edit('campanhas', ['status' => 'erro'], 'id', $campanha->id);
                echo "Erro: Template não encontrado para a campanha ID: " . $campanha->id . "\n";
                continue;
            }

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
                    'campanha_id' => $campanha->id,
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

            $finalStatus = ($erros == count($clientes)) ? 'erro' : 'concluido';
            $this->campanhas_model->edit('campanhas', [
                'status' => $finalStatus,
                'total_enviados' => $enviados,
                'total_erros' => $erros
            ], 'id', $campanha->id);

            echo "Campanha " . $campanha->titulo . " concluída. Enviados: {$enviados}, Erros: {$erros}\n";
        }
    }
}
