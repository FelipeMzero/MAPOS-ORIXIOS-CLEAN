<style>
    select {
        width: 70px;
    }
    .img-tecnico {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
</style>
<div class="new122">
    <div class="widget-title" style="margin: -20px 0 0">
        <span class="icon">
            <i class="fas fa-group"></i>
        </span>
        <h5>Técnicos</h5>
    </div>
    <div class="span12" style="margin-left: 0">
        <?php if ($this->permission->checkPermission($this->session->userdata('permissao'), 'aTecnico')) { ?>
            <div class="span3">
                <a href="<?= base_url() ?>index.php/tecnicos/adicionar" class="button btn btn-mini btn-success"
                    style="max-width: 165px">
                    <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">
                        Adicionar Técnico
                    </span>
                </a>
            </div>
        <?php } ?>
        <form class="span9" method="get" action="<?= base_url() ?>index.php/tecnicos"
            style="display: flex; justify-content: flex-end;">
            <div class="span3">
                <input type="text" name="pesquisa" id="pesquisa"
                    placeholder="Buscar por Nome, Cargo ou Situação..." class="span12"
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
                        <th>Foto</th>
                        <th>Cod.</th>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>Telefone</th>
                        <th>Email</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!$results) {
                        echo '<tr>
                    <td colspan="8">Nenhum Técnico Cadastrado</td>
                  </tr>';
                    }
                    foreach ($results as $r) {
                        echo '<tr>';
                        if ($r->foto) {
                            echo '<td style="text-align: center"><img class="img-tecnico" src="' . base_url() . 'assets/tecnicos/' . $r->foto . '" alt="' . $r->nome . '"></td>';
                        } else {
                            echo '<td style="text-align: center"><img class="img-tecnico" src="' . base_url() . 'assets/img/user.png" alt="Sem foto"></td>';
                        }
                        echo '<td>' . $r->idTecnicos . '</td>';
                        echo '<td>' . $r->nome . '</td>';
                        echo '<td>' . $r->cargo . '</td>';
                        echo '<td>' . $r->telefone . '</td>';
                        echo '<td>' . $r->email . '</td>';
                        
                        if ($r->situacao == 'Ativo') {
                            echo '<td><span class="label label-success">Ativo</span></td>';
                        } else {
                            echo '<td><span class="label label-important">Inativo</span></td>';
                        }

                        echo '<td>';
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'vTecnico')) {
                            echo '<a href="' . base_url() . 'index.php/tecnicos/historico/' . $r->idTecnicos . '" style="margin-right: 1%" class="btn-nwe" title="Histórico de OS"><i class="bx bx-show bx-xs"></i></a>';
                        }
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'eTecnico')) {
                            echo '<a href="' . base_url() . 'index.php/tecnicos/editar/' . $r->idTecnicos . '" style="margin-right: 1%" class="btn-nwe3" title="Editar Técnico"><i class="bx bx-edit bx-xs"></i></a>';
                        }
                        if ($this->permission->checkPermission($this->session->userdata('permissao'), 'dTecnico')) {
                            echo '<a href="#modal-excluir" role="button" data-toggle="modal" tecnico="' . $r->idTecnicos . '" style="margin-right: 1%" class="btn-nwe4" title="Excluir Técnico"><i class="bx bx-trash-alt bx-xs"></i></a>';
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

<!-- Modal -->
<div id="modal-excluir" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <form action="<?php echo base_url() ?>index.php/tecnicos/excluir" method="post">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h5 id="myModalLabel">Excluir Técnico</h5>
        </div>
        <div class="modal-body">
            <input type="hidden" id="idTecnico" name="id" value="" />
            <h5 style="text-align: center">Deseja realmente excluir este técnico?</h5>
            <p style="text-align: center" class="text-warning">O vínculo dele nas Ordens de Serviço será removido, mas as OS não serão apagadas.</p>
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
        $(document).on('click', 'a', function (event) {
            var tecnico = $(this).attr('tecnico');
            $('#idTecnico').val(tecnico);
        });
    });
</script>
