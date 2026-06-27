<style>
    .card-gradient {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-gradient:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }
    .btn-quick-filter {
        background-color: #f1f2f6;
        border: 1px solid #ced4da;
        color: #2f3542;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-quick-filter:hover {
        background-color: #dfe4ea;
        border-color: #a4b0be;
        color: #2f3542;
    }
    .nav-tabs > li > a {
        font-weight: bold;
        font-size: 14px;
        color: #747d8c;
        border-radius: 4px 4px 0 0;
        transition: all 0.2s ease;
        padding-top: 10px;
        padding-bottom: 10px;
    }
    <?php if ($configuration['app_theme'] != 'white') { ?>
    .nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
        color: #ffffff !important;
        background-color: #2D2D35 !important;
        border-color: #3d3d4d #3d3d4d transparent !important;
    }
    .nav-tabs > li > a:hover {
        background-color: #2D2D35;
        border-color: #3d3d4d;
    }
    .btn-quick-filter {
        background-color: #3d3d4d;
        border-color: #4f4f66;
        color: #e0e0e0;
    }
    .btn-quick-filter:hover {
        background-color: #4f4f66;
        color: #ffffff;
    }
    <?php } else { ?>
    .nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
        color: #2f3542 !important;
        border-bottom-color: transparent;
        background-color: #ffffff !important;
    }
    <?php } ?>
</style>

<div class="row-fluid" style="margin-top: 0">
    <div class="span12">
        <ul class="nav nav-tabs" style="margin-bottom: 15px;">
            <li class="active"><a data-toggle="tab" href="#dashboard-tab"><i class="fas fa-chart-line"></i> Painel Financeiro</a></li>
            <li><a data-toggle="tab" href="#relatorios-tab"><i class="fas fa-file-invoice-dollar"></i> Relatórios Customizados</a></li>
        </ul>
        
        <div class="tab-content" style="overflow: visible;">
            
            <!-- TAB 1: PAINEL FINANCEIRO (DASHBOARD) -->
            <div id="dashboard-tab" class="tab-pane fade in active">
                
                <!-- Filtros -->
                <div class="row-fluid" style="margin-bottom: 20px;">
                    <div class="span12 well" style="padding: 15px; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <span style="font-weight: bold; margin-right: 5px;">Filtrar Período:</span>
                            <input type="date" id="filtro-data-inicial" style="margin-bottom: 0; width: 140px; height: 30px;" />
                            <span>até</span>
                            <input type="date" id="filtro-data-final" style="margin-bottom: 0; width: 140px; height: 30px;" />
                            <button id="btn-filtrar" class="btn btn-info" style="margin-bottom: 0;"><i class="fas fa-filter"></i> Filtrar</button>
                        </div>
                        <div style="display: flex; gap: 5px;">
                            <button type="button" class="btn btn-default btn-quick-filter btn-mini" data-range="este-mes">Este Mês</button>
                            <button type="button" class="btn btn-default btn-quick-filter btn-mini" data-range="30-dias">Últimos 30 Dias</button>
                            <button type="button" class="btn btn-default btn-quick-filter btn-mini" data-range="este-ano">Este Ano</button>
                        </div>
                    </div>
                </div>

                <!-- Cards de Resumo -->
                <div class="row-fluid">
                    <!-- Receitas -->
                    <div class="span3">
                        <div class="card-gradient" style="background: linear-gradient(135deg, #11998e, #38ef7d); padding: 18px; border-radius: 8px; color: white; min-height: 110px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px;">
                            <div style="font-size: 11px; text-transform: uppercase; font-weight: bold; opacity: 0.85; letter-spacing: 0.5px;">Receitas</div>
                            <div id="lbl-receitas-total" style="font-size: 24px; font-weight: 700; margin: 8px 0; font-family: 'Outfit';">R$ 0,00</div>
                            <div style="font-size: 11px; display: flex; justify-content: space-between; opacity: 0.9; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 5px;">
                                <span>Pagas: <strong id="lbl-receitas-pagas">R$ 0,00</strong></span>
                                <span>Pendentes: <strong id="lbl-receitas-pendentes">R$ 0,00</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Despesas -->
                    <div class="span3">
                        <div class="card-gradient" style="background: linear-gradient(135deg, #ff9966, #ff5e62); padding: 18px; border-radius: 8px; color: white; min-height: 110px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px;">
                            <div style="font-size: 11px; text-transform: uppercase; font-weight: bold; opacity: 0.85; letter-spacing: 0.5px;">Despesas</div>
                            <div id="lbl-despesas-total" style="font-size: 24px; font-weight: 700; margin: 8px 0; font-family: 'Outfit';">R$ 0,00</div>
                            <div style="font-size: 11px; display: flex; justify-content: space-between; opacity: 0.9; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 5px;">
                                <span>Pagas: <strong id="lbl-despesas-pagas">R$ 0,00</strong></span>
                                <span>Pendentes: <strong id="lbl-despesas-pendentes">R$ 0,00</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Lucro Líquido -->
                    <div class="span3">
                        <div class="card-gradient" style="background: linear-gradient(135deg, #00c6ff, #0072ff); padding: 18px; border-radius: 8px; color: white; min-height: 110px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px;">
                            <div style="font-size: 11px; text-transform: uppercase; font-weight: bold; opacity: 0.85; letter-spacing: 0.5px;">Lucro Líquido</div>
                            <div id="lbl-lucro-liquido" style="font-size: 24px; font-weight: 700; margin: 8px 0; font-family: 'Outfit';">R$ 0,00</div>
                            <div style="font-size: 11px; opacity: 0.9; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 5px;">
                                <span id="lbl-lucro-projetado">Projetado: R$ 0,00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Vendas -->
                    <div class="span3">
                        <div class="card-gradient" style="background: linear-gradient(135deg, #7F00FF, #E100FF); padding: 18px; border-radius: 8px; color: white; min-height: 110px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px;">
                            <div style="font-size: 11px; text-transform: uppercase; font-weight: bold; opacity: 0.85; letter-spacing: 0.5px;">Vendas Realizadas</div>
                            <div id="lbl-vendas-total" style="font-size: 24px; font-weight: 700; margin: 8px 0; font-family: 'Outfit';">R$ 0,00</div>
                            <div style="font-size: 11px; opacity: 0.9; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 5px;">
                                <span id="lbl-vendas-qtd">Faturado: R$ 0,00 (0 vendas)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráficos e Tabelas de Produção por Técnico -->
                <div class="row-fluid" style="margin-top: 15px;">
                    
                    <!-- Produção por Técnico Table -->
                    <div class="span7">
                        <div class="widget-box">
                            <div class="widget-title">
                                <span class="icon"><i class="fas fa-users-cog"></i></span>
                                <h5>Produção por Técnico (OS)</h5>
                            </div>
                            <div class="widget-content nopadding" style="overflow-x: auto;">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nome do Técnico</th>
                                            <th style="text-align: center; width: 80px;">OS Total</th>
                                            <th style="text-align: center; width: 80px;">Faturadas</th>
                                            <th style="text-align: right; width: 140px;">Total Faturado</th>
                                            <th style="text-align: right; width: 140px;">Total Geral</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-tecnicos-corpo">
                                        <tr>
                                            <td colspan="5" style="text-align: center;">Carregando dados...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Produção por Técnico Chart -->
                    <div class="span5">
                        <div class="widget-box">
                            <div class="widget-title">
                                <span class="icon"><i class="fas fa-chart-bar"></i></span>
                                <h5>Ranking de Faturamento</h5>
                            </div>
                            <div class="widget-content" style="text-align: center;">
                                <div style="height: 290px; position: relative;">
                                    <canvas id="chart-tecnicos"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- TAB 2: ORIGINAL CUSTOM REPORTS -->
            <div id="relatorios-tab" class="tab-pane fade">
                <div class="row-fluid">
                    <div class="span4">
                        <div class="widget-box">
                            <div class="widget-title">
                                <span class="icon">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </span>
                                <h5>Relatórios Rápidos</h5>
                            </div>
                            <div class="widget-content">
                                <ul style="flex-direction: row;" class="site-stats">
                                    <li><a target="_blank" href="<?php echo base_url() ?>index.php/relatorios/financeiroRapid"><i class="fas fa-hand-holding-usd"></i> <small>Relatório do mês - pdf</small></a></li>
                                    <li><a target="_blank" href="<?php echo base_url() ?>index.php/relatorios/financeiroRapid?format=xls"><i class="fas fa-hand-holding-usd"></i> <small>Relatório do mês - xls</small></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="span8">
                        <div class="widget-box">
                            <div class="widget-title">
                                <span class="icon">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </span>
                                <h5>Relatórios Customizáveis</h5>
                            </div>
                            <div class="widget-content">
                                <form target="_blank" action="<?php echo base_url() ?>index.php/relatorios/financeiroCustom" method="get">
                                    <div class="span12 well">
                                        <div class="span6">
                                            <label for="">Vencimento de:</label>
                                            <input type="date" name="dataInicial" class="span12" />
                                        </div>
                                        <div class="span6">
                                            <label for="">até:</label>
                                            <input type="date" name="dataFinal" class="span12" />
                                        </div>
                                    </div>

                                    <div class="span12 well" style="margin-left: 0">
                                        <div class="span6">
                                            <label for="">Tipo:</label>
                                            <select name="tipo" class="span12">
                                                <option value="todos">Todos</option>
                                                <option value="receita">Receita</option>
                                                <option value="despesa">Despesa</option>
                                            </select>
                                        </div>
                                        <div class="span6">
                                            <label for="">Situação:</label>
                                            <select name="situacao" class="span12">
                                                <option value="todos">Todos</option>
                                                <option value="pago">Pago</option>
                                                <option value="pendente">Pendente</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="span12 well" style="margin-left: 0">
                                        <div class="span12">
                                            <label for="">Tipo de impressão:</label>
                                            <select name="format" class="span12">
                                                <option value="">PDF</option>
                                                <option value="xls">XLS</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="span12" style="display:flex;justify-content: center">
                                        <button type="reset" class="button btn btn-warning">
                                            <span class="button__icon"><i class="bx bx-brush-alt"></i></span>
                                            <span class="button__text">Limpar</span>
                                        </button>
                                        <button class="button btn btn-inverse">
                                            <span class="button__icon"><i class="bx bx-printer"></i></span>
                                            <span class="button__text">Imprimir</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Load Chart.js from CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>

<script type="text/javascript">
    var tecChart = null;

    function formatCurrency(val) {
        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(val);
    }

    function formatDate(d) {
        var month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [year, month, day].join('-');
    }

    function updateChart(labels, faturados, gerais) {
        var ctx = document.getElementById('chart-tecnicos').getContext('2d');
        if (tecChart) {
            tecChart.destroy();
        }
        
        var isWhiteTheme = <?= ($configuration['app_theme'] == 'white') ? 'true' : 'false' ?>;
        var textColor = isWhiteTheme ? '#2f3542' : '#e0e0e0';

        tecChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Faturado (R$)',
                        data: faturados,
                        backgroundColor: '#27ae60',
                        borderColor: '#219653',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Geral (R$)',
                        data: gerais,
                        backgroundColor: 'rgba(52, 152, 219, 0.5)',
                        borderColor: '#3498db',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: textColor,
                            font: {
                                family: 'Outfit, sans-serif'
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: textColor,
                            font: {
                                family: 'Outfit, sans-serif'
                            }
                        },
                        grid: {
                            color: isWhiteTheme ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: textColor,
                            font: {
                                family: 'Outfit, sans-serif'
                            },
                            callback: function(value, index, values) {
                                return 'R$ ' + value.toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                            }
                        },
                        grid: {
                            color: isWhiteTheme ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)'
                        }
                    }
                }
            }
        });
    }

    function loadDashboardData(start, end) {
        // Show loading state
        $('#lbl-receitas-total, #lbl-receitas-pagas, #lbl-receitas-pendentes, #lbl-despesas-total, #lbl-despesas-pagas, #lbl-despesas-pendentes, #lbl-lucro-liquido, #lbl-vendas-total').text('Carregando...');
        $('#tbl-tecnicos-corpo').html('<tr><td colspan="5" style="text-align: center;">Carregando dados de produção...</td></tr>');

        $.ajax({
            url: '<?= base_url() ?>index.php/relatorios/financeiroData',
            type: 'GET',
            data: {
                dataInicial: start,
                dataFinal: end
            },
            dataType: 'json',
            success: function(res) {
                if (res.error) {
                    alert(res.error);
                    return;
                }

                // Update input values
                $('#filtro-data-inicial').val(res.dates.dataInicial);
                $('#filtro-data-final').val(res.dates.dataFinal);

                // Summary
                var summary = res.summary;
                $('#lbl-receitas-total').text(formatCurrency(summary.receita_total));
                $('#lbl-receitas-pagas').text(formatCurrency(summary.receita_paga));
                $('#lbl-receitas-pendentes').text(formatCurrency(summary.receita_pendente));

                $('#lbl-despesas-total').text(formatCurrency(summary.despesa_total));
                $('#lbl-despesas-pagas').text(formatCurrency(summary.despesa_paga));
                $('#lbl-despesas-pendentes').text(formatCurrency(summary.despesa_pendente));

                $('#lbl-lucro-liquido').text(formatCurrency(summary.lucro_liquido));
                $('#lbl-lucro-projetado').text('Projetado: ' + formatCurrency(summary.lucro_projetado));

                $('#lbl-vendas-total').text(formatCurrency(summary.vendas_total));
                var pendenteText = summary.vendas_pendentes > 0 ? ' (Pendente: ' + formatCurrency(summary.vendas_pendentes) + ')' : '';
                $('#lbl-vendas-qtd').text('Faturado: ' + formatCurrency(summary.vendas_faturadas) + pendenteText + ' - ' + summary.vendas_count + ' vendas');

                // Table & Chart Arrays
                var tecnicos = res.tecnicos;
                var tableHtml = '';
                var chartLabels = [];
                var chartFaturados = [];
                var chartGerais = [];

                if (tecnicos.length === 0) {
                    tableHtml = '<tr><td colspan="5" style="text-align: center;">Nenhuma Ordem de Serviço encontrada no período.</td></tr>';
                } else {
                    $.each(tecnicos, function(idx, tec) {
                        tableHtml += '<tr>' +
                            '<td><strong>' + tec.nome + '</strong></td>' +
                            '<td style="text-align: center;">' + tec.total_os + '</td>' +
                            '<td style="text-align: center;">' + tec.os_faturadas + '</td>' +
                            '<td style="text-align: right; color: #27ae60; font-weight: bold;">' + formatCurrency(tec.total_faturado) + '</td>' +
                            '<td style="text-align: right; font-weight: bold;">' + formatCurrency(tec.total_geral) + '</td>' +
                            '</tr>';

                        chartLabels.push(tec.nome);
                        chartFaturados.push(tec.total_faturado);
                        chartGerais.push(tec.total_geral);
                    });
                }
                $('#tbl-tecnicos-corpo').html(tableHtml);

                // Render or Update Chart
                updateChart(chartLabels, chartFaturados, chartGerais);
            },
            error: function() {
                alert('Erro ao carregar dados do painel financeiro.');
            }
        });
    }

    $(document).ready(function() {
        // Default dates: first and last day of this month
        var today = new Date();
        var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        var lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        var startStr = formatDate(firstDay);
        var endStr = formatDate(lastDay);

        $('#filtro-data-inicial').val(startStr);
        $('#filtro-data-final').val(endStr);

        loadDashboardData(startStr, endStr);

        // Filter button click
        $('#btn-filtrar').click(function(e) {
            e.preventDefault();
            var start = $('#filtro-data-inicial').val();
            var end = $('#filtro-data-final').val();
            loadDashboardData(start, end);
        });

        // Quick filter range handler
        $('.btn-quick-filter').click(function(e) {
            e.preventDefault();
            $('.btn-quick-filter').removeClass('active');
            $(this).addClass('active');

            var range = $(this).data('range');
            var start, end;
            var t = new Date();

            if (range === 'este-mes') {
                var f = new Date(t.getFullYear(), t.getMonth(), 1);
                var l = new Date(t.getFullYear(), t.getMonth() + 1, 0);
                start = formatDate(f);
                end = formatDate(l);
            } else if (range === '30-dias') {
                var p30 = new Date();
                p30.setDate(t.getDate() - 30);
                start = formatDate(p30);
                end = formatDate(t);
            } else if (range === 'este-ano') {
                var fYear = new Date(t.getFullYear(), 0, 1);
                var lYear = new Date(t.getFullYear(), 11, 31);
                start = formatDate(fYear);
                end = formatDate(lYear);
            }

            $('#filtro-data-inicial').val(start);
            $('#filtro-data-final').val(end);
            loadDashboardData(start, end);
        });
    });
</script>
