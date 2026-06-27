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
                    <i class="bx bx-bullhorn"></i>
                </span>
                <h5>Criar Campanha de WhatsApp</h5>
            </div>
            <?php if ($custom_error != '') {
                echo '<div class="alert alert-danger">' . $custom_error . '</div>';
            } ?>
            <form action="<?php echo current_url(); ?>" id="formCampanha" method="post" class="form-horizontal">
                <div class="widget-content nopadding tab-content">
                    <div class="span8">
                        <div class="control-group">
                            <label for="titulo" class="control-label">Título da Campanha<span class="required">*</span></label>
                            <div class="controls">
                                <input id="titulo" class="span12" type="text" name="titulo" value="<?php echo set_value('titulo'); ?>" required placeholder="Ex: Promoção Dia dos Pais" />
                            </div>
                        </div>

                        <div class="control-group">
                            <label for="template_id" class="control-label">Template de Mensagem<span class="required">*</span></label>
                            <div class="controls">
                                <select id="template_id" name="template_id" class="span12" required>
                                    <option value="">-- Selecione o Template --</option>
                                    <?php foreach ($templates as $t) {
                                        echo '<option value="' . $t->id . '" ' . set_select('template_id', $t->id) . '>' . htmlspecialchars($t->titulo) . ' (' . htmlspecialchars($t->categoria) . ')</option>';
                                    } ?>
                                </select>
                            </div>
                        </div>

                        <div class="control-group">
                            <label for="segmento" class="control-label">Segmento de Clientes<span class="required">*</span></label>
                            <div class="controls">
                                <select id="segmento" name="segmento" class="span12" required>
                                    <option value="Todos" <?php echo set_select('segmento', 'Todos', TRUE); ?>>Todos os Clientes</option>
                                    <option value="Grupo" <?php echo set_select('segmento', 'Grupo'); ?>>Filtrar por Cidade</option>
                                </select>
                            </div>
                        </div>

                        <div class="control-group" id="div-cidade" style="display: none;">
                            <label for="grupo_filtro" class="control-label">Cidade do Cliente</label>
                            <div class="controls">
                                <select id="grupo_filtro" name="grupo_filtro" class="span12">
                                    <option value="">-- Selecione a Cidade --</option>
                                    <?php foreach ($cidades as $c) {
                                        if (!empty($c->cidade)) {
                                            echo '<option value="' . htmlspecialchars($c->cidade) . '" ' . set_select('grupo_filtro', $c->cidade) . '>' . htmlspecialchars($c->cidade) . '</option>';
                                        }
                                    } ?>
                                </select>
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
                            <label for="agendado_para" class="control-label">Data e Hora do Envio</label>
                            <div class="controls">
                                <input type="datetime-local" id="agendado_para" name="agendado_para" class="span12" value="<?php echo set_value('agendado_para'); ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="span4" style="background: #fdfdfd; border: 1px solid #ddd; border-radius: 4px; padding: 15px; margin-top: 15px;">
                        <h5>Instruções de Campanha</h5>
                        <p style="font-size: 0.9em; color: #555;">
                            As campanhas promocionais enviam mensagens em lote para seus clientes cadastrados.
                        </p>
                        <p style="font-size: 0.9em; color: #555;">
                            <b>Segmento Todos:</b> Envia para todos os clientes que possuem celular ou telefone cadastrados.
                        </p>
                        <p style="font-size: 0.9em; color: #555;">
                            <b>Segmento por Cidade:</b> Filtra apenas os clientes cujo endereço corresponda à cidade selecionada.
                        </p>
                        <p style="font-size: 0.9em; color: #555;">
                            No agendamento automático, as mensagens são enfileiradas e disparadas via tarefa agendada (Cronjob).
                        </p>
                    </div>
                </div>

                <div class="form-actions" style="background-color:transparent;border:none;">
                    <div class="span12">
                        <div class="span9" style="display:flex;justify-content: flex-end">
                            <button type="submit" class="button btn btn-success" style="max-width: 160px">
                                <span class="button__icon"><i class='bx bx-save'></i></span><span class="button__text2">Salvar</span>
                            </button>
                            <a href="<?php echo site_url('campanhas'); ?>" class="button btn btn-mini btn-warning" style="max-width: 160px">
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
        // Mostrar/ocultar campos dependendo do segmento e agendamento
        function toggleFields() {
            if ($('#segmento').val() === 'Grupo') {
                $('#div-cidade').show();
            } else {
                $('#div-cidade').hide();
                $('#grupo_filtro').val('');
            }

            if ($('#agendar').is(':checked')) {
                $('#div-agendamento').show();
                $('#agendado_para').prop('required', true);
            } else {
                $('#div-agendamento').hide();
                $('#agendado_para').prop('required', false).val('');
            }
        }

        $('#segmento, #agendar').on('change', toggleFields);
        toggleFields(); // inicial
    });
</script>
