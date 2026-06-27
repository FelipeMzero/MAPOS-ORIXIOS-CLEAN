<style>
    .control-group.error .help-inline {
        display: flex;
    }

    .form-horizontal .control-group {
        border-bottom: 1px solid #ffffff;
    }

    .form-horizontal .controls {
        margin-left: 20px;
        padding-bottom: 8px 0;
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

    .var-badge {
        display: inline-block;
        background: #e6f4ea;
        color: #137333;
        padding: 3px 8px;
        border-radius: 4px;
        margin: 4px;
        font-family: monospace;
        cursor: pointer;
        border: 1px dashed #137333;
    }

    .var-badge:hover {
        background: #137333;
        color: #fff;
    }

    @media (max-width: 480px) {
        form {
            display: contents !important;
        }

        .form-horizontal .control-label {
            margin-bottom: -6px;
        }

        .btn-xs {
            position: initial !important;
        }
    }
</style>
<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title" style="margin: -20px 0 0">
                <span class="icon">
                    <i class="fas fa-file-alt"></i>
                </span>
                <h5>Editar Template de Mensagem</h5>
            </div>
            <?php if ($custom_error != '') {
                echo '<div class="alert alert-danger">' . $custom_error . '</div>';
            } ?>
            <form action="<?php echo current_url(); ?>" id="formTemplate" method="post" class="form-horizontal">
                <input type="hidden" name="id" value="<?php echo $result->id; ?>" />
                <div class="widget-content nopadding tab-content">
                    <div class="span8">
                        <div class="control-group">
                            <label for="titulo" class="control-label">Título do Template<span class="required">*</span></label>
                            <div class="controls">
                                <input id="titulo" class="span12" type="text" name="titulo" value="<?php echo $result->titulo; ?>" required />
                            </div>
                        </div>

                        <div class="control-group">
                            <label for="categoria" class="control-label">Categoria<span class="required">*</span></label>
                            <div class="controls">
                                <select id="categoria" name="categoria" class="span12" required>
                                    <option value="Promocao" <?php echo ($result->categoria == 'Promocao') ? 'selected' : ''; ?>>Promoção</option>
                                    <option value="Informativo" <?php echo ($result->categoria == 'Informativo') ? 'selected' : ''; ?>>Informativo</option>
                                    <option value="Cobranca" <?php echo ($result->categoria == 'Cobranca') ? 'selected' : ''; ?>>Cobrança</option>
                                    <option value="Confirmacao" <?php echo ($result->categoria == 'Confirmacao') ? 'selected' : ''; ?>>Confirmação de OS</option>
                                    <option value="Lembrete" <?php echo ($result->categoria == 'Lembrete') ? 'selected' : ''; ?>>Lembrete de Agendamento</option>
                                    <option value="Satisfacao" <?php echo ($result->categoria == 'Satisfacao') ? 'selected' : ''; ?>>Pesquisa de Satisfação</option>
                                </select>
                            </div>
                        </div>

                        <div class="control-group">
                            <label for="mensagem" class="control-label">Mensagem<span class="required">*</span></label>
                            <div class="controls">
                                <textarea id="mensagem" class="span12" name="mensagem" rows="8" placeholder="Digite a mensagem do template..." required><?php echo $result->mensagem; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Variáveis Auxiliares -->
                    <div class="span4" style="background: #fafafa; border: 1px solid #eee; padding: 15px; border-radius: 6px;">
                        <h4>Tags Dinâmicas</h4>
                        <p style="font-size: 0.9em; color: #666;">Clique em uma tag abaixo para inseri-la no campo de mensagem no ponto onde está o cursor:</p>
                        
                        <div style="margin-top: 10px;">
                            <span class="var-badge" data-tag="{nome_cliente}">{nome_cliente}</span> - Nome do cliente<br/>
                            <span class="var-badge" data-tag="{num_os}">{num_os}</span> - Número da OS<br/>
                            <span class="var-badge" data-tag="{tecnico}">{tecnico}</span> - Técnico Responsável<br/>
                            <span class="var-badge" data-tag="{valor}">{valor}</span> - Valor total da OS<br/>
                            <span class="var-badge" data-tag="{data_hora}">{data_hora}</span> - Data inicial da OS<br/>
                            <span class="var-badge" data-tag="{empresa}">{empresa}</span> - Nome da empresa<br/>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="span12">
                        <div class="span6 offset3" style="display:flex;justify-content: center">
                            <button type="submit" class="button btn btn-primary"><span class="button__icon"><i class="bx bx-sync"></i></span> <span class="button__text2">Atualizar</span></button>
                            <a title="Voltar" class="button btn btn-warning" href="<?php echo site_url('templates') ?>"><span class="button__icon"><i class="bx bx-undo"></i></span> <span class="button__text2">Voltar</span></a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?php echo base_url() ?>assets/js/jquery.validate.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".var-badge").click(function() {
            var tag = $(this).data('tag');
            var txtarea = document.getElementById('mensagem');
            var scrollPos = txtarea.scrollTop;
            var caretPos = txtarea.selectionStart;

            var front = (txtarea.value).substring(0, caretPos);
            var back = (txtarea.value).substring(txtarea.selectionEnd, txtarea.value.length);
            txtarea.value = front + tag + back;
            caretPos = caretPos + tag.length;
            txtarea.selectionStart = caretPos;
            txtarea.selectionEnd = caretPos;
            txtarea.focus();
            txtarea.scrollTop = scrollPos;
        });

        $("#formTemplate").validate({
            rules: {
                titulo: {
                    required: true
                },
                categoria: {
                    required: true
                },
                mensagem: {
                    required: true
                }
            },
            messages: {
                titulo: {
                    required: 'Campo Requerido.'
                },
                categoria: {
                    required: 'Campo Requerido.'
                },
                mensagem: {
                    required: 'Campo Requerido.'
                }
            },
            errorClass: "help-inline",
            errorElement: "span",
            highlight: function(element, errorClass, validClass) {
                $(element).parents('.control-group').addClass('error');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).parents('.control-group').removeClass('error');
                $(element).parents('.control-group').addClass('success');
            }
        });
    });
</script>
