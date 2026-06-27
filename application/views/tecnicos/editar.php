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

    .foto-preview {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
        border: 2px solid #ccc;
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
                    <i class="fas fa-group"></i>
                </span>
                <h5>Editar Técnico</h5>
            </div>
            <?php if ($custom_error != '') {
                echo '<div class="alert alert-danger">' . $custom_error . '</div>';
            } ?>
            <form action="<?php echo current_url(); ?>" id="formTecnico" method="post" enctype="multipart/form-data" class="form-horizontal">
                <?php echo form_hidden('idTecnicos', $result->idTecnicos) ?>
                <div class="widget-content nopadding tab-content">
                    <div class="span6">
                        <div class="control-group">
                            <label for="nome" class="control-label">Nome<span class="required">*</span></label>
                            <div class="controls">
                                <input id="nome" type="text" name="nome" value="<?php echo $result->nome; ?>" required />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="cpf" class="control-label">CPF</label>
                            <div class="controls">
                                <input id="cpf" class="cpf" type="text" name="cpf" value="<?php echo $result->cpf; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="telefone" class="control-label">Telefone</label>
                            <div class="controls">
                                <input id="telefone" class="telefone" type="text" name="telefone" value="<?php echo $result->telefone; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="email" class="control-label">Email</label>
                            <div class="controls">
                                <input id="email" type="email" name="email" value="<?php echo $result->email; ?>" autocomplete="off" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="cargo" class="control-label">Cargo</label>
                            <div class="controls">
                                <input id="cargo" type="text" name="cargo" value="<?php echo $result->cargo; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="situacao" class="control-label">Situação</label>
                            <div class="controls">
                                <select id="situacao" name="situacao">
                                    <option value="Ativo" <?php echo ($result->situacao == 'Ativo') ? 'selected' : ''; ?>>Ativo</option>
                                    <option value="Inativo" <?php echo ($result->situacao == 'Inativo') ? 'selected' : ''; ?>>Inativo</option>
                                </select>
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="userfile" class="control-label">Foto do Técnico</label>
                            <div class="controls">
                                <?php if ($result->foto) { ?>
                                    <div>
                                        <img class="foto-preview" src="<?php echo base_url() . 'assets/tecnicos/' . $result->foto; ?>" alt="Foto do técnico" />
                                    </div>
                                <?php } else { ?>
                                    <div>
                                        <img class="foto-preview" src="<?php echo base_url() . 'assets/img/user.png'; ?>" alt="Sem foto" />
                                    </div>
                                <?php } ?>
                                <input id="userfile" type="file" name="userfile" accept="image/*" />
                            </div>
                        </div>
                    </div>

                    <div class="span6">
                        <div class="control-group">
                            <label for="cep" class="control-label">CEP</label>
                            <div class="controls">
                                <input id="cep" class="cep" type="text" name="cep" value="<?php echo $result->cep; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="logradouro" class="control-label">Logradouro (Rua)</label>
                            <div class="controls">
                                <input id="logradouro" type="text" name="logradouro" value="<?php echo $result->logradouro; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="numero" class="control-label">Número</label>
                            <div class="controls">
                                <input id="numero" type="text" name="numero" value="<?php echo $result->numero; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="bairro" class="control-label">Bairro</label>
                            <div class="controls">
                                <input id="bairro" type="text" name="bairro" value="<?php echo $result->bairro; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="cidade" class="control-label">Cidade</label>
                            <div class="controls">
                                <input id="cidade" type="text" name="cidade" value="<?php echo $result->cidade; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <label for="estado" class="control-label">Estado</label>
                            <div class="controls">
                                <select id="estado" name="estado">
                                    <option value="">Selecione...</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="span12">
                        <div class="span6 offset3" style="display:flex;justify-content: center">
                            <button type="submit" class="button btn btn-primary"><span class="button__icon"><i class="bx bx-sync"></i></span> <span class="button__text2">Atualizar</span></button>
                            <a title="Voltar" class="button btn btn-warning" href="<?php echo site_url('tecnicos') ?>"><span class="button__icon"><i class="bx bx-undo"></i></span> <span class="button__text2">Voltar</span></a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?php echo base_url() ?>assets/js/jquery.validate.js"></script>
<script src="<?php echo base_url() ?>assets/js/jquery.mask.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.cpf').mask('000.000.000-00', {reverse: true});
        $('.cep').mask('00000-000');
        $('.telefone').mask('(00) 00000-0000');

        $.getJSON('<?php echo base_url() ?>assets/json/estados.json', function(data) {
            for (i in data.estados) {
                $('#estado').append(new Option(data.estados[i].nome, data.estados[i].sigla));
            }
            var curState = '<?php echo $result->estado; ?>';
            if (curState) {
                $("#estado option[value=" + curState + "]").prop("selected", true);
            }
        });

        $("#nome").focus();
        
        $('#formTecnico').validate({
            rules: {
                nome: {
                    required: true
                },
                email: {
                    email: true
                }
            },
            messages: {
                nome: {
                    required: 'Campo Requerido.'
                },
                email: {
                    email: 'Insira um email válido.'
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
