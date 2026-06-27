<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title" style="margin: -20px 0 0">
                <span class="icon">
                    <i class="fas fa-history"></i>
                </span>
                <h5>Histórico de OS - <?php echo $result->nome; ?></h5>
            </div>
            <div class="widget-content">
                <div class="span4">
                    <?php if ($result->foto) { ?>
                        <div style="text-align: center; margin-bottom: 20px;">
                            <img src="<?php echo base_url() . 'assets/tecnicos/' . $result->foto; ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 2px solid #ccc;" />
                        </div>
                    <?php } else { ?>
                        <div style="text-align: center; margin-bottom: 20px;">
                            <img src="<?php echo base_url() . 'assets/img/user.png'; ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 2px solid #ccc;" />
                        </div>
                    <?php } ?>
                </div>
                <div class="span8">
                    <h4><?php echo $result->nome; ?></h4>
                    <p><strong>Cargo:</strong> <?php echo $result->cargo ? $result->cargo : 'Não informado'; ?></p>
                    <p><strong>E-mail:</strong> <?php echo $result->email ? $result->email : 'Não informado'; ?></p>
                    <p><strong>Telefone:</strong> <?php echo $result->telefone ? $result->telefone : 'Não informado'; ?></p>
                    <p><strong>Situação:</strong> 
                        <?php echo $result->situacao == 'Ativo' ? '<span class="label label-success">Ativo</span>' : '<span class="label label-important">Inativo</span>'; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="widget-box" style="margin-top: 20px;">
            <div class="widget-title">
                <span class="icon">
                    <i class="fas fa-file-invoice"></i>
                </span>
                <h5>Ordens de Serviço Relacionadas</h5>
            </div>
            <div class="widget-content nopadding">
                <table class="table table-bordered ">
                    <thead>
                        <tr>
                            <th>N° OS</th>
                            <th>Cliente</th>
                            <th>Data Inicial</th>
                            <th>Data Final</th>
                            <th>Valor Total</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$results) {
                            echo '<tr>
                                <td colspan="7">Nenhuma OS Vinculada a este Técnico</td>
                            </tr>';
                        } else {
                            foreach ($results as $r) {
                                $dataInicial = date('d/m/Y', strtotime($r->dataInicial));
                                $dataFinal = $r->dataFinal ? date('d/m/Y', strtotime($r->dataFinal)) : '-';
                                
                                switch ($r->status) {
                                    case 'Aberto':
                                        $cor = '#00cd00';
                                        break;
                                    case 'Faturado':
                                        $cor = '#1a0066';
                                        break;
                                    case 'Negociação':
                                        $cor = '#AEB404';
                                        break;
                                    case 'Em Andamento':
                                        $cor = '#436eee';
                                        break;
                                    case 'Orçamento':
                                        $cor = '#C48189';
                                        break;
                                    case 'Finalizado':
                                        $cor = '#696969';
                                        break;
                                    case 'Cancelado':
                                        $cor = '#CD0000';
                                        break;
                                    case 'Aguardando Peças':
                                        $cor = '#FF7F00';
                                        break;
                                    case 'Aprovado':
                                        $cor = '#808080';
                                        break;
                                    default:
                                        $cor = '#E0E0E0';
                                        break;
                                }

                                echo '<tr>';
                                echo '<td>' . $r->idOs . '</td>';
                                echo '<td>' . $r->nomeCliente . '</td>';
                                echo '<td>' . $dataInicial . '</td>';
                                echo '<td>' . $dataFinal . '</td>';
                                echo '<td>R$ ' . number_format($r->valorTotal, 2, ',', '.') . '</td>';
                                echo '<td><span class="label" style="background-color: ' . $cor . '; border-color: ' . $cor . '">' . $r->status . '</span></td>';
                                echo '<td>';
                                if ($this->permission->checkPermission($this->session->userdata('permissao'), 'vOs')) {
                                    echo '<a href="' . base_url() . 'index.php/os/visualizar/' . $r->idOs . '" class="btn btn-info btn-mini" title="Visualizar OS"><i class="bx bx-show bx-xs"></i> Ver OS</a>';
                                }
                                echo '</td>';
                                echo '</tr>';
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div style="margin-top: 15px; display: flex; justify-content: center;">
            <a href="<?php echo site_url('tecnicos'); ?>" class="button btn btn-warning"><span class="button__icon"><i class="bx bx-undo"></i></span> <span class="button__text2">Voltar para Técnicos</span></a>
        </div>
    </div>
</div>
