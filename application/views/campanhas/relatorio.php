<div class="new122">
    <div class="widget-title" style="margin: -20px 0 0">
        <span class="icon">
            <i class="bx bx-bullhorn"></i>
        </span>
        <h5>Relatório de Envio — Campanha #<?php echo $campanha->id; ?></h5>
    </div>

    <div class="row-fluid" style="margin-top: 10px;">
        <div class="span12">
            <div class="widget-box">
                <div class="widget-content">
                    <div class="row-fluid">
                        <div class="span6">
                            <h4><?php echo htmlspecialchars($campanha->titulo); ?></h4>
                            <p><b>Status: </b> <span class="label label-info"><?php echo ucfirst($campanha->status); ?></span></p>
                            <p><b>Segmentação: </b> <?php echo $campanha->segmento; ?> <?php echo $campanha->grupo_filtro ? ' (' . htmlspecialchars($campanha->grupo_filtro) . ')' : ''; ?></p>
                            <p><b>Agendado para: </b> <?php echo $campanha->agendado_para ? date('d/m/Y H:i', strtotime($campanha->agendado_para)) : 'Imediato'; ?></p>
                        </div>
                        <div class="span6" style="text-align: right;">
                            <p><b>Total de Alvos: </b> <?php echo $campanha->total_alvos; ?></p>
                            <p><b>Enviados com Sucesso: </b> <span style="color: green; font-weight: bold;"><?php echo $campanha->total_enviados; ?></span></p>
                            <p><b>Erros: </b> <span style="color: red; font-weight: bold;"><?php echo $campanha->total_erros; ?></span></p>
                            <a href="<?php echo site_url('campanhas'); ?>" class="btn btn-warning"><i class="bx bx-arrow-back"></i> Voltar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="widget-box">
        <div class="widget-title">
            <span class="icon">
                <i class="bx bx-list-ul"></i>
            </span>
            <h5>Log Detalhado de Envios</h5>
        </div>
        <div class="widget-content nopadding">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Telefone</th>
                        <th>Status</th>
                        <th>Resposta da API</th>
                        <th>Data/Hora de Envio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($logs)) {
                        echo '<tr><td colspan="5" style="text-align:center;">Nenhum envio registrado para esta campanha.</td></tr>';
                    } else {
                        foreach ($logs as $log) {
                            $statusLabel = $log->status == 'enviado' ? 'success' : 'important';
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($log->nomeCliente ?: 'Cliente não encontrado') . '</td>';
                            echo '<td>' . htmlspecialchars($log->telefone) . '</td>';
                            echo '<td><span class="badge badge-' . $statusLabel . '">' . ucfirst($log->status) . '</span></td>';
                            echo '<td>' . htmlspecialchars($log->resposta) . '</td>';
                            echo '<td>' . date('d/m/Y H:i:s', strtotime($log->enviado_em)) . '</td>';
                            echo '</tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
