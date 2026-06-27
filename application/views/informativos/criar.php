<style>
    .form-horizontal .control-group {
        border-bottom: 1px solid #ffffff;
    }

    .form-horizontal .controls {
        margin-left: 20px;
        padding-bottom: 8px;
    }

    .form-horizontal .control-label {
        text-align: left;
        padding-top: 15px;
    }

    .nopadding {
        padding: 0 20px !important;
        margin-right: 20px;
    }

    .widget-title h5 {
        padding-bottom: 30px;
        text-align-last: left;
        font-size: 2em;
        font-weight: 500;
    }
</style>
<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title" style="margin: -20px 0 0">
                <span class="icon">
                    <i class="fas fa-bullhorn"></i>
                </span>
                <h5>Criar Informativo da Empresa</h5>
            </div>
            <?php if ($custom_error != '') {
                echo '<div class="alert alert-danger">' . $custom_error . '</div>';
            } ?>
            <form action="<?php echo current_url(); ?>" id="formInformativo" method="post" class="form-horizontal">
                <div class="widget-content nopadding tab-content">
                    <div class="span8">
                        <div class="control-group">
                            <label for="titulo" class="control-label">Título do Informativo<span class="required">*</span></label>
                            <div class="controls">
                                <input id="titulo" class="span12" type="text" name="titulo" value="<?php echo set_value('titulo'); ?>" required placeholder="Ex: Horário de Funcionamento Feriado" />
                            </div>
                        </div>

                        <div class="control-group">
                            <label for="tipo" class="control-label">Tipo de Informativo<span class="required">*</span></label>
                            <div class="controls">
                                <select id="tipo" name="tipo" class="span12" required>
                                    <option value="horario" <?php echo set_select('tipo', 'horario'); ?>>Alteração de Horário</option>
                                    <option value="novo_servico" <?php echo set_select('tipo', 'novo_servico'); ?>>Novo Serviço/Novidade</option>
                                    <option value="manutencao" <?php echo set_select('tipo', 'manutencao'); ?>>Aviso de Manutenção</option>
                                    <option value="aviso" <?php echo set_select('tipo', 'aviso'); ?>>Aviso Importante</option>
                                    <option value="evento" <?php echo set_select('tipo', 'evento'); ?>>Evento/Promoção</option>
                                </select>
                            </div>
                        </div>

                        <div class="control-group">
                            <label for="mensagem" class="control-label">Mensagem<span class="required">*</span></label>
                            <div class="controls">
                                <textarea id="mensagem" name="mensagem" class="span12" rows="6" required placeholder="Digite o conteúdo do informativo aqui..."><?php echo set_value('mensagem'); ?></textarea>
                                <span class="help-block"><small>Você pode usar a tag <b>{nome_cliente}</b> para personalizar com o nome de cada cliente.</small></span>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Agendar Envio?</label>
                            <div class="controls" style="padding-top: 15px;">
                                <label style="display:inline;">
                                    <input type="checkbox" name="agendar" id="agendar" value="1" <?php echo set_checkbox('agendar', '1'); ?> /> Sim, enviar em data/hora específica
                                </label>
                            </div>
                        </div>

                        <div class="control-group" id="div-agendamento" style="display: none;">
                            <label for="agendado" class="control-label">Data e Hora do Envio</label>
                            <div class="controls">
                                <input type="datetime-local" id="agendado" name="agendado" class="span12" value="<?php echo set_value('agendado'); ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="span4" style="background: #fdfdfd; border: 1px solid #ddd; border-radius: 4px; padding: 15px; margin-top: 15px;">
                        <h5>Instruções</h5>
                        <p style="font-size: 0.9em; color: #555;">
                            Os informativos são comunicados institucionais que serão enviados em massa para toda a sua base de clientes pelo WhatsApp.
                        </p>
                        <p style="font-size: 0.9em; color: #555;">
                            Evite enviar mensagens repetitivas ou em volumes muito altos de uma única vez para prevenir bloqueios de número no WhatsApp.
                        </p>
                    </div>
                </div>

                <div class="form-actions" style="background-color:transparent;border:none;">
                    <div class="span12">
                        <div class="span9" style="display:flex;justify-content: flex-end">
                            <button type="submit" class="button btn btn-success" style="max-width: 160px">
                                <span class="button__icon"><i class='bx bx-save'></i></span><span class="button__text2">Salvar</span>
                            </button>
                            <a href="<?php echo site_url('informativos'); ?>" class="button btn btn-mini btn-warning" style="max-width: 160px">
                                <span class="button__icon"><i class="bx bx-x"></i></span><span class="button__text2">Cancelar</span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        function toggleAgendamento() {
            if ($('#agendar').is(':checked')) {
                $('#div-agendamento').show();
                $('#agendado').prop('required', true);
            } else {
                $('#div-agendamento').hide();
                $('#agendado').prop('required', false).val('');
            }
        }

        $('#agendar').on('change', toggleAgendamento);
        toggleAgendamento(); // inicial
    });
</script>
