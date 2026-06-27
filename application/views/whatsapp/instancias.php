<div class="new122">
    <div class="widget-title" style="margin: -20px 0 0">
        <span class="icon"><i class="fab fa-whatsapp"></i></span>
        <h5>Gerenciamento WhatsApp</h5>
    </div>
</div>

<div class="row-fluid" style="margin-top:0">
    <!-- Configuração API -->
    <div class="span5">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="fab fa-whatsapp"></i>
                </span>
                <h5>Configurações da API WhatsApp (Whaapi)</h5>
            </div>
            <div class="widget-content">
                <form action="<?php echo site_url('whatsapp/salvarConfig'); ?>" method="post" class="form-horizontal">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="id" value="<?php echo $config ? $config->id : ''; ?>" />
                    
                    <div class="control-group" style="border: 0">
                        <label for="base_url" class="control-label" style="text-align:left; width: 100px;">Base URL</label>
                        <div class="controls" style="margin-left: 110px;">
                            <input id="base_url" class="span12" type="text" name="base_url" placeholder="https://api.whaapi.com" value="<?php echo $config ? $config->base_url : ''; ?>" required />
                        </div>
                    </div>

                    <div class="control-group" style="border: 0">
                        <label for="apikey" class="control-label" style="text-align:left; width: 100px;">API Key</label>
                        <div class="controls" style="margin-left: 110px;">
                            <input id="apikey" class="span12" type="text" name="apikey" placeholder="Sua chave apikey" value="<?php echo $config ? $config->apikey : ''; ?>" required />
                        </div>
                    </div>

                    <div class="control-group" style="border: 0">
                        <label for="instancia" class="control-label" style="text-align:left; width: 100px;">Instância Ativa</label>
                        <div class="controls" style="margin-left: 110px;">
                            <input id="instancia" class="span12" type="text" name="instancia" placeholder="Nome da instancia principal" value="<?php echo $config ? $config->instancia : 'default'; ?>" required />
                        </div>
                    </div>

                    <div class="form-actions" style="background: transparent; border: 0; padding: 10px 0 0 0; margin: 0">
                        <button type="submit" class="button btn btn-primary"><span class="button__icon"><i class="bx bx-save"></i></span> <span class="button__text2">Salvar Configurações</span></button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($api_health) { ?>
        <div class="widget-box" style="margin-top: 20px;">
            <div class="widget-title">
                <span class="icon">
                    <i class="fas fa-plus"></i>
                </span>
                <h5>Criar Nova Instância</h5>
            </div>
            <div class="widget-content">
                <form action="<?php echo site_url('whatsapp/criar'); ?>" method="post" class="form-horizontal">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="control-group" style="border: 0">
                        <label for="nome" class="control-label" style="text-align:left; width: 100px;">Nome Instância</label>
                        <div class="controls" style="margin-left: 110px;">
                            <input id="nome" class="span12" type="text" name="nome" placeholder="Ex: comercial" required />
                        </div>
                    </div>

                    <div class="control-group" style="border: 0">
                        <label for="tipo" class="control-label" style="text-align:left; width: 100px;">Tipo</label>
                        <div class="controls" style="margin-left: 110px;">
                            <select id="tipo" name="tipo" class="span12">
                                <option value="standalone">Standalone (Completa)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions" style="background: transparent; border: 0; padding: 10px 0 0 0; margin: 0">
                        <button type="submit" class="button btn btn-success"><span class="button__icon"><i class="bx bx-plus-circle"></i></span> <span class="button__text2">Criar Instância</span></button>
                    </div>
                </form>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Instâncias e Status -->
    <div class="span7">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="fas fa-server"></i>
                </span>
                <h5>Instâncias no Servidor</h5>
                <div style="float: right; padding: 10px 15px 0 0;">
                    <?php if ($api_health) { ?>
                        <span class="badge badge-success"><i class="fas fa-check"></i> API Online</span>
                    <?php } else { ?>
                        <span class="badge badge-important"><i class="fas fa-times"></i> API Offline</span>
                    <?php } ?>
                </div>
            </div>
            <div class="widget-content nopadding">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($instancias)) { ?>
                            <tr>
                                <td colspan="3" style="text-align: center;">Nenhuma instância encontrada ou API Offline.</td>
                            </tr>
                        <?php } else { 
                            foreach ($instancias as $inst) { 
                                $status = $inst['status'] ?? ($inst['state'] ?? 'desconectado');
                                $nome_inst = $inst['instance'] ?? ($inst['name'] ?? ($inst['instanceName'] ?? ''));
                                
                                switch (strtolower($status)) {
                                    case 'connected':
                                    case 'open':
                                    case 'conectado':
                                        $badge = '<span class="label label-success"><i class="fab fa-whatsapp"></i> Conectado</span>';
                                        break;
                                    case 'qrcode':
                                    case 'connecting':
                                    case 'pendente':
                                    case 'pending':
                                        $badge = '<span class="label label-warning"><i class="bx bx-qr"></i> Aguardando QR</span>';
                                        break;
                                    default:
                                        $badge = '<span class="label label-important"><i class="bx bx-wifi-off"></i> Desconectado</span>';
                                        break;
                                }
                        ?>
                            <tr>
                                <td><strong><?php echo $nome_inst; ?></strong> <?php echo ($config && $config->instancia == $nome_inst) ? '<span class="badge badge-info" style="font-size: 0.8em; padding: 1px 5px;">Ativa</span>' : ''; ?></td>
                                <td><?php echo $badge; ?></td>
                                <td>
                                    <?php if (!in_array(strtolower($status), ['connected', 'open'])) { ?>
                                        <button class="btn btn-mini btn-info btn-conectar" data-nome="<?php echo $nome_inst; ?>" title="Conectar / Mostrar QR Code"><i class="bx bx-qr"></i> Conectar</button>
                                    <?php } ?>
                                    <form action="<?php echo site_url('whatsapp/remover'); ?>" method="post" style="display: inline; margin: 0">
                                        <input type="hidden" name="nome" value="<?php echo $nome_inst; ?>" />
                                        <button type="submit" class="btn btn-mini btn-danger" onclick="return confirm('Deseja realmente remover esta instância?')" title="Remover Instância"><i class="bx bx-trash"></i> Remover</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Fila de Mensagens / Logs -->
<div class="row-fluid" style="margin-top: 20px;">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <span class="icon">
                    <i class="fas fa-list"></i>
                </span>
                <h5>Fila de Mensagens / Logs de Envio</h5>
            </div>
            <div class="widget-content nopadding" style="overflow-x: auto;">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">ID</th>
                            <th style="width: 130px;">Destinatário</th>
                            <th>Mensagem</th>
                            <th style="width: 150px;">Tipo</th>
                            <th style="width: 140px; text-align: center;">Data Envio</th>
                            <th style="width: 100px; text-align: center;">Status</th>
                            <th style="width: 100px; text-align: center;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)) { ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Nenhuma mensagem na fila.</td>
                            </tr>
                        <?php } else { 
                            foreach ($logs as $log) { 
                                $statusBadge = $log->status === 'enviado' 
                                    ? '<span class="label label-success"><i class="fas fa-check"></i> Enviado</span>'
                                    : '<span class="label label-important" title="' . htmlspecialchars($log->erro ?? '') . '"><i class="fas fa-exclamation-triangle"></i> Falhou</span>';
                        ?>
                            <tr>
                                <td style="text-align: center;"><?php echo $log->id; ?></td>
                                <td><strong><?php echo $log->destinatario; ?></strong></td>
                                <td><?php echo nl2br(htmlspecialchars($log->mensagem)); ?></td>
                                <td><span class="label label-info"><?php echo $log->tipo; ?></span></td>
                                <td style="text-align: center;"><?php echo date('d/m/Y H:i:s', strtotime($log->data_envio)); ?></td>
                                <td style="text-align: center;">
                                    <?php echo $statusBadge; ?>
                                    <?php if ($log->status === 'falhou' && !empty($log->erro)) { ?>
                                        <div style="font-size: 10px; color: #ff5e62; margin-top: 4px;"><?php echo htmlspecialchars($log->erro); ?></div>
                                    <?php } ?>
                                </td>
                                <td style="text-align: center;">
                                    <button class="btn btn-mini btn-success btn-reenviar-msg" data-id="<?php echo $log->id; ?>" title="Reenviar Mensagem"><i class="bx bx-refresh"></i> Reenviar</button>
                                </td>
                            </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal QR Code -->
<div id="modal-qrcode" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h5 id="myModalLabel">Escaneie o QR Code</h5>
    </div>
    <div class="modal-body" style="text-align: center;">
        <p>Abra o WhatsApp no seu celular, vá em Dispositivos Conectados e escaneie o código abaixo.</p>
        <div id="qrcode-container" style="margin: 20px 0; min-height: 250px; display: flex; justify-content: center; align-items: center;">
            <i class="fas fa-spinner fa-spin fa-3x"></i>
        </div>
        <p id="status-aguardando" class="text-info"><i class="fas fa-sync fa-spin"></i> Aguardando o celular escanear o QR Code...</p>
    </div>
    <div class="modal-footer">
        <button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Fechar</button>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        var pollInterval = null;
        var nomeInstancia = '';
        var conectado = false;

        $('.btn-conectar').click(function() {
            nomeInstancia = $(this).data('nome');
            conectado = false;
            $('#modal-qrcode').find('h5').text('Escaneie o QR Code — ' + nomeInstancia);
            $('#qrcode-container').html('<i class="fas fa-spinner fa-spin fa-3x" style="color:#888"></i>');
            $('#status-aguardando').show();
            $('#modal-qrcode').modal('show');

            $.ajax({
                url: '<?php echo site_url("whatsapp/conectar"); ?>',
                type: 'GET',
                data: { nome: nomeInstancia },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.qrcode) {
                        var src = response.qrcode;
                        if (src.indexOf('data:image') === -1) {
                            src = 'data:image/png;base64,' + src;
                        }
                        $('#qrcode-container').html('<img src="' + src + '" style="width:260px;height:260px;border:3px solid #25d366;border-radius:8px;" />');
                        iniciarPolling();
                    } else {
                        $('#qrcode-container').html('<div class="alert alert-error"><i class="bx bx-error"></i> ' + (response.message || 'Erro ao obter QR Code.') + '</div>');
                        $('#status-aguardando').hide();
                    }
                },
                error: function() {
                    $('#qrcode-container').html('<div class="alert alert-error"><i class="bx bx-error"></i> Erro de comunicação com o servidor.</div>');
                    $('#status-aguardando').hide();
                }
            });
        });

        function iniciarPolling() {
            if (pollInterval) clearInterval(pollInterval);
            pollInterval = setInterval(function() {
                $.ajax({
                    url: '<?php echo site_url("whatsapp/instanciaStatus"); ?>',
                    type: 'GET',
                    data: { nome: nomeInstancia },
                    dataType: 'json',
                    success: function(res) {
                        if (res.success && (res.status === 'connected' || res.status === 'open')) {
                            clearInterval(pollInterval);
                            pollInterval = null;
                            conectado = true;
                            mostrarConectado();
                        }
                    }
                });
            }, 3000);
        }

        function mostrarConectado() {
            $('#qrcode-container').html(
                '<div style="padding:20px 0;">' +
                '<i class="fab fa-whatsapp" style="font-size:5rem;color:#25d366;"></i>' +
                '<h4 style="color:#25d366;margin-top:10px;">WhatsApp Conectado!</h4>' +
                '<p style="color:#555;">A instância <strong>' + nomeInstancia + '</strong> foi conectada com sucesso.</p>' +
                '</div>'
            );
            $('#status-aguardando').hide();

            // Notificação no topo da página
            var alerta = $('<div class="alert alert-success" id="alerta-conectado" style="position:fixed;top:20px;right:20px;z-index:9999;min-width:300px;box-shadow:0 4px 12px rgba(0,0,0,.2);">' +
                '<i class="fab fa-whatsapp"></i> <strong>WhatsApp conectado!</strong> Instância <em>' + nomeInstancia + '</em> ativa.' +
                '</div>');
            $('body').append(alerta);
            setTimeout(function() { alerta.fadeOut(500, function() { alerta.remove(); }); }, 6000);

            // Recarrega após 2.5s para atualizar badge de status na tabela
            setTimeout(function() {
                $('#modal-qrcode').modal('hide');
                location.reload();
            }, 2500);
        }

        $('#modal-qrcode').on('hidden.bs.modal', function() {
            if (pollInterval) {
                clearInterval(pollInterval);
                pollInterval = null;
            }
            if (!conectado) {
                location.reload();
            }
        });

        // Reenviar mensagem
        $(document).on('click', '.btn-reenviar-msg', function() {
            var btn = $(this);
            var id = btn.data('id');
            
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>...');
            
            $.ajax({
                url: '<?php echo site_url("whatsapp/reenviar"); ?>',
                type: 'POST',
                data: { 
                    id: id,
                    <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        swal("Sucesso!", res.message, "success");
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        swal("Erro", res.message, "error");
                        btn.prop('disabled', false).html('<i class="bx bx-refresh"></i> Reenviar');
                    }
                },
                error: function() {
                    swal("Erro", "Erro ao comunicar com o servidor.", "error");
                    btn.prop('disabled', false).html('<i class="bx bx-refresh"></i> Reenviar');
                }
            });
        });
    });
</script>
