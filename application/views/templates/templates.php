<style>
    select {
        width: 70px;
    }
</style>
<div class="new122">
    <div class="widget-title" style="margin: -20px 0 0">
        <span class="icon">
            <i class="fas fa-file-alt"></i>
        </span>
        <h5>Templates de Mensagens</h5>
    </div>
    <div class="span12" style="margin-left: 0">
        <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) { ?>
            <div class="span3">
                <a href="<?= base_url() ?>index.php/templates/adicionar" class="button btn btn-mini btn-success"
                    style="max-width: 165px">
                    <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">
                        Adicionar Template
                    </span>
                </a>
            </div>
        <?php } ?>
        <form class="span9" method="get" action="<?= base_url() ?>index.php/templates"
            style="display: flex; justify-content: flex-end;">
            <div class="span3">
                <input type="text" name="pesquisa" id="pesquisa"
                    placeholder="Buscar por Título, Categoria..." class="span12"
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
                        <th>Categoria</th>
                        <th>Mensagem</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!$results) {
                        echo '<tr>
                    <td colspan="5">Nenhum Template Cadastrado</td>
                  </tr>';
                    }
                    foreach ($results as $r) {
                        echo '<tr>';
                        echo '<td>' . $r->id . '</td>';
                        echo '<td>' . $r->titulo . '</td>';
                        echo '<td><span class="label label-info">' . $r->categoria . '</span></td>';
                        echo '<td>' . (mb_strlen($r->mensagem, 'UTF-8') > 100 ? mb_substr($r->mensagem, 0, 100, 'UTF-8') . '...' : $r->mensagem) . '</td>';
                        echo '<td>';
                        echo '<a href="#modal-enviar" role="button" data-toggle="modal" data-template-id="' . $r->id . '" data-template-titulo="' . htmlspecialchars($r->titulo) . '" style="margin-right:1%" class="btn-nwe btn-enviar-template" title="Enviar Mensagem"><i class="fab fa-whatsapp bx-xs"></i></a>';
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'cSistema')) {
                            echo '<a href="' . base_url() . 'index.php/templates/editar/' . $r->id . '" style="margin-right: 1%" class="btn-nwe3" title="Editar Template"><i class="bx bx-edit bx-xs"></i></a>';
                            echo '<a href="#modal-excluir" role="button" data-toggle="modal" template="' . $r->id . '" style="margin-right: 1%" class="btn-nwe4" title="Excluir Template"><i class="bx bx-trash-alt bx-xs"></i></a>';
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

<!-- Modal Enviar Template -->
<div id="modal-enviar" class="modal hide fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h5><i class="fab fa-whatsapp" style="color:#25d366"></i> Enviar Template: <span id="enviar-titulo"></span></h5>
    </div>
    <div class="modal-body">
        <input type="hidden" id="enviar-template-id" />

        <div class="control-group" style="border:0;margin-bottom:8px">
            <label class="control-label" style="text-align:left;width:120px;">Enviar para</label>
            <div class="controls" style="margin-left:130px;">
                <select id="enviar-tipo" class="span12">
                    <option value="cliente">Cliente (por ID)</option>
                    <option value="os">Ordem de Serviço (por ID)</option>
                    <option value="numero">Número direto</option>
                </select>
            </div>
        </div>

        <div id="campo-cliente" class="control-group" style="border:0;margin-bottom:8px">
            <label class="control-label" style="text-align:left;width:120px;">ID do Cliente</label>
            <div class="controls" style="margin-left:130px;">
                <input type="number" id="enviar-cliente-id" class="span12" placeholder="Ex: 5" />
            </div>
        </div>

        <div id="campo-os" class="control-group" style="border:0;margin-bottom:8px;display:none">
            <label class="control-label" style="text-align:left;width:120px;">Nº da OS</label>
            <div class="controls" style="margin-left:130px;">
                <input type="number" id="enviar-os-id" class="span12" placeholder="Ex: 42" />
            </div>
        </div>

        <div id="campo-numero" class="control-group" style="border:0;margin-bottom:8px;display:none">
            <label class="control-label" style="text-align:left;width:120px;">Número WhatsApp</label>
            <div class="controls" style="margin-left:130px;">
                <input type="text" id="enviar-numero" class="span12" placeholder="Ex: 91999990000" />
                <p class="help-block" style="margin:4px 0 0">DDD + número, sem espaços ou símbolos</p>
            </div>
        </div>

        <div id="enviar-resultado" style="margin-top:10px;display:none"></div>
    </div>
    <div class="modal-footer" style="display:flex;justify-content:center;gap:8px">
        <button class="button btn btn-warning" data-dismiss="modal"><span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span></button>
        <button id="btn-confirmar-envio" class="button btn btn-success"><span class="button__icon"><i class="fab fa-whatsapp"></i></span><span class="button__text2">Enviar Agora</span></button>
    </div>
</div>

<!-- Modal -->
<div id="modal-excluir" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <form action="<?php echo base_url() ?>index.php/templates/excluir" method="post">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h5 id="myModalLabel">Excluir Template</h5>
        </div>
        <div class="modal-body">
            <input type="hidden" id="idTemplate" name="id" value="" />
            <h5 style="text-align: center">Deseja realmente excluir este template de mensagem?</h5>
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

        // Excluir modal
        $(document).on('click', 'a[href="#modal-excluir"]', function () {
            $('#idTemplate').val($(this).attr('template'));
        });

        // Enviar modal — preenche título e id
        $(document).on('click', '.btn-enviar-template', function () {
            $('#enviar-template-id').val($(this).data('template-id'));
            $('#enviar-titulo').text($(this).data('template-titulo'));
            $('#enviar-resultado').hide().html('');
            $('#enviar-cliente-id, #enviar-os-id, #enviar-numero').val('');
        });

        // Alterna campos conforme tipo selecionado
        $('#enviar-tipo').on('change', function () {
            var v = $(this).val();
            $('#campo-cliente').toggle(v === 'cliente');
            $('#campo-os').toggle(v === 'os');
            $('#campo-numero').toggle(v === 'numero');
        });

        // Enviar
        $('#btn-confirmar-envio').on('click', function () {
            var templateId = $('#enviar-template-id').val();
            var tipo = $('#enviar-tipo').val();
            var payload = { template_id: templateId };

            if (tipo === 'cliente') {
                payload.cliente_id = $('#enviar-cliente-id').val();
            } else if (tipo === 'os') {
                payload.os_id = $('#enviar-os-id').val();
            } else {
                payload.cliente_id = 0;
                payload.numero = $('#enviar-numero').val();
            }

            var $btn = $(this).prop('disabled', true).find('.button__text2').text('Enviando...');

            $.ajax({
                url: '<?= site_url("templates/enviar") ?>',
                type: 'POST',
                data: payload,
                dataType: 'json',
                success: function (res) {
                    var cls = res.success ? 'alert-success' : 'alert-error';
                    $('#enviar-resultado').show().html('<div class="alert ' + cls + '">' + res.message + '</div>');
                    if (res.success) {
                        setTimeout(function () { $('#modal-enviar').modal('hide'); }, 2000);
                    }
                },
                error: function () {
                    $('#enviar-resultado').show().html('<div class="alert alert-error">Erro de comunicação.</div>');
                },
                complete: function () {
                    $('#btn-confirmar-envio').prop('disabled', false).find('.button__text2').text('Enviar Agora');
                }
            });
        });
    });
</script>
