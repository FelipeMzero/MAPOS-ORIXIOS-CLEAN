<div class="new122">
    <div class="widget-title" style="margin: -20px 0 0">
        <span class="icon">
            <i class="bx bx-bullhorn"></i>
        </span>
        <h5>Campanhas de WhatsApp</h5>
    </div>
    <div class="span12" style="margin-left: 0">
        <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) { ?>
            <div class="span3">
                <a href="<?= base_url() ?>index.php/campanhas/criar" class="button btn btn-mini btn-success"
                    style="max-width: 165px">
                    <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">
                        Nova Campanha
                    </span>
                </a>
            </div>
        <?php } ?>
        <form class="span9" method="get" action="<?= base_url() ?>index.php/campanhas"
            style="display: flex; justify-content: flex-end;">
            <div class="span3">
                <input type="text" name="pesquisa" id="pesquisa"
                    placeholder="Buscar por Título..." class="span12"
                    value="<?= $this->input->get('pesquisa') ?>">
            </div>
            <div class="span1">
                <button class="button btn btn-mini btn-warning" style="min-width: 30px">
                    <span class="button__icon"><i class='bx bx-search-alt'></i></span></button>
            </div>
        </form>
    </div>

    <div class="widget-box">
        <h5 style="padding: 3px 0"></h5>
        <div class="widget-content nopadding tab-content">
            <table id="tabela" class="table table-bordered ">
                <thead>
                    <tr>
                        <th>Cod.</th>
                        <th>Título</th>
                        <th>Template</th>
                        <th>Segmento</th>
                        <th>Filtro/Cidade</th>
                        <th>Progresso / Alvos</th>
                        <th>Agendado Para</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!$results) {
                        echo '<tr>
                    <td colspan="9">Nenhuma Campanha Cadastrada</td>
                  </tr>';
                    }
                    foreach ($results as $r) {
                        $statusBadge = 'badge-info';
                        if ($r->status == 'agendado') $statusBadge = 'badge-warning';
                        if ($r->status == 'enviando') $statusBadge = 'badge-inverse';
                        if ($r->status == 'concluido') $statusBadge = 'badge-success';
                        if ($r->status == 'erro') $statusBadge = 'badge-important';

                        echo '<tr>';
                        echo '<td>' . $r->id . '</td>';
                        echo '<td>' . htmlspecialchars($r->titulo) . '</td>';
                        echo '<td>' . htmlspecialchars($r->template_titulo ?: 'N/A') . '</td>';
                        echo '<td>' . $r->segmento . '</td>';
                        echo '<td>' . ($r->grupo_filtro ?: 'Todos') . '</td>';
                        echo '<td>';
                        echo '<div class="progress progress-striped active" style="margin-bottom:0">';
                        $pct = $r->total_alvos > 0 ? round((($r->total_enviados + $r->total_erros) / $r->total_alvos) * 100) : 0;
                        echo '<div class="bar" style="width: ' . $pct . '%;"></div>';
                        echo '</div>';
                        echo '<small>' . ($r->total_enviados + $r->total_erros) . ' de ' . $r->total_alvos . ' (' . $r->total_enviados . ' envios, ' . $r->total_erros . ' erros)</small>';
                        echo '</td>';
                        echo '<td>' . ($r->agendado_para ? date('d/m/Y H:i', strtotime($r->agendado_para)) : 'Imediato') . '</td>';
                        echo '<td><span class="badge ' . $statusBadge . '">' . ucfirst($r->status) . '</span></td>';
                        echo '<td>';
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
                            if ($r->status == 'rascunho' || $r->status == 'erro') {
                                echo '<a href="' . base_url() . 'index.php/campanhas/disparar/' . $r->id . '" style="margin-right: 1.5%" class="btn btn-mini btn-success" title="Disparar Campanha Agora"><i class="bx bx-play"></i></a>';
                            }
                            echo '<a href="' . base_url() . 'index.php/campanhas/relatorio/' . $r->id . '" style="margin-right: 1.5%" class="btn btn-mini btn-info" title="Ver Relatório de Envio"><i class="bx bx-list-ul"></i></a>';
                            echo '<a href="#modal-excluir" role="button" data-toggle="modal" campanha="' . $r->id . '" class="btn btn-mini btn-danger" title="Excluir Campanha"><i class="bx bx-trash-alt"></i></a>';
                        }
                        echo '</td>';
                        echo '</tr>';
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php echo $this->pagination->create_links(); ?>

<!-- Modal Excluir -->
<div id="modal-excluir" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <form action="<?php echo base_url() ?>index.php/campanhas/excluir" method="post">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h5 id="myModalLabel">Excluir Campanha</h5>
        </div>
        <div class="modal-body">
            <input type="hidden" id="idCampanha" name="id" value="" />
            <h5 style="text-align: center">Deseja realmente excluir esta campanha e todos os seus logs de envio?</h5>
        </div>
        <div class="modal-footer" style="display:flex;justify-content: center">
            <button class="button btn btn-warning" data-dismiss="modal" aria-hidden="true"><span class="button__icon"><i
                        class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
            <button class="button btn btn-danger"><span class="button__icon"><i class='bx bx-trash'></i></span> <span
                    class="button__text2">Excluir</span></button>
        </div>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', 'a[campanha]', function (event) {
            var campanha = $(this).attr('campanha');
            $('#idCampanha').val(campanha);
        });
    });
</script>
