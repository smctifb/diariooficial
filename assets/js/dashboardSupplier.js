$(document).ready(function() {
    function toggleItemSelected(element) {
        // Desmarcar todos os itens que estão marcados como true
        $('.item-dash[data-dash-item-selected="true"]').each(function() {
            $(this).attr('data-dash-item-selected', 'false');
        });
    
        // Marcar o item clicado como true
        $(element).attr('data-dash-item-selected', 'true');
    }
    
    // Exemplo de uso:
    // Supondo que você esteja chamando a função ao clicar em um item
    $('.item-dash').on('click', function() {
        toggleItemSelected(this);
        var itemPriceAgreementId = $(this).attr('data-dash-item-id');
        var series = [0, 0, 0];

        const formData = new FormData();
        formData.append('_action', "getInfoDashboardSupplier");
        formData.append('itemPriceAgreementId', itemPriceAgreementId);

        KTApp.block('#grid-statistics', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Carregando...'
        });

        $.ajax({
            url: appBaseUrl + "ajax/remoteUtil",
            dataType: "json",
            quietMillis: 1500,
            type: "POST",
            processData: false, 
            contentType: false, 
            data: formData,
          
        }).done(function (result){
            if(result.status){
                $("#grid-statistics").html(dashboardStatisticsSupplier(result.dashStatistics));
                series = [result.dashStatistics.percentagePending, result.dashStatistics.percentageCommitted, result.dashStatistics.percentageTotal];
                _initChartStatisticDash(series);
                setTimeout(function() {
                    KTApp.unblock('#grid-statistics');
                },1000);
            }else{
                createAlert('Lamento!','Não foi possível obter as informações','error');
            }
        }).fail(function (){
            createAlert('Lamento!','Houve uma falha ao realizar a ação.','error');
        }).always(function(){
            setTimeout(function() {
                KTApp.unblock('#grid-statistics');
            },1000);
        });

      

    });


    function dashboardStatisticsSupplier(statistics) {
        return `<div class="">
                    <div class="flex-grow-1">
                        <div id="chart-statistic-dash" style="height: 250px"></div>
                    </div>
                    <div class="row row-paddingless mb-10">
                        <div class="col">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                    <div class="symbol-label">
                                        <i class="fad fa-box-check icon-dash-sm text-primary"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-size-h4 text-dark-75 font-weight-bolder">
                                        ${statistics.totalQuantity}
                                    </div>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">
                                        Total Solicitados
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-45 symbol-light-success mr-4 flex-shrink-0">
                                    <div class="symbol-label">
                                        <i class="fad fa-file-invoice-dollar icon-dash-sm text-success"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-size-h4 text-dark-75 font-weight-bolder">
                                        ${statistics.committedQuantity}
                                    </div>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">
                                        Empenhadas
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center mr-2">
                                <div class="symbol symbol-45 symbol-light-info mr-4 flex-shrink-0">
                                    <div class="symbol-label">
                                        <i class="fad fa-file-exclamation icon-dash-sm text-info"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-size-h4 text-dark-75 font-weight-bolder">
                                        ${statistics.pendingQuantity}
                                    </div>
                                    <div class="font-size-sm text-muted font-weight-bold mt-1">
                                        Empenho pendente
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row row-paddingless">
                        <div class="col mr-8">
                            <div class="font-size-sm text-muted font-weight-bold">Qtd. Máx. Adesão</div>
                            <div class="font-size-lg font-weight-bolder">${statistics.quantityLimitAccession}</div>
                        </div>
                        <div class="col mr-8">
                            <div class="font-size-sm text-muted font-weight-bold">Qtd. Máx. Carona</div>
                            <div class="font-size-lg font-weight-bolder">${statistics.quantityLimitRide}</div>
                        </div>
                        <div class="col">
                            <div class="font-size-sm text-muted font-weight-bold">Período de validade da ARP</div>
                            <div class="font-size-sm font-weight-bolder">${statistics.period}</div>
                        </div>
                    </div>
                </div>`;
    }

    var _initChartStatisticDash = function (series) {
        var element = document.getElementById("chart-statistic-dash");
        
        if (!element) {
            return;
        }

        var options = {
            series: series,
            chart: {
                height: 250,
                type: 'radialBar',
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: "40%"
                    },
                    dataLabels: {
                        showOn: "always",
                        name: {
                            show: false,
                            fontWeight: "700",
                        },
                        value: {
                            color:'#3e474e',
                            fontSize: "20px",
                            fontWeight: "700",
                            offsetY: 10,
                            show: true
                        },
                        total: {
                            show: true,
                            label: 'Total',
                            fontWeight: "bold",
                            formatter: function (w) {
                                return series[2]+'%';
                            }
                        }
                    },
                    track: {
                        background: KTApp.getSettings()['colors']['gray']['gray-100'],
                        strokeWidth: '100%'
                    }
                }
            },
            colors: [
                '#0c7da0',
                '#239d98',
                '#245d75',
                
            ],
            stroke: {
                lineCap: "round",
            },
            labels: ["Progress"],
            tooltip: {
                enabled: true, 
                theme: 'dark', 
                x: {
                    show: false 
                },
                y: {
                    formatter: function(value, { seriesIndex, dataPointIndex, w }) {
                        // Descrições personalizadas
                        var descriptions = [
                            " do quantitativo total já solicitado.",
                            " já empenhado ou finalizado.",
                            " pendentes de empenho."
                        ];
                        // Retorna o valor com a descrição personalizada
                        return value + "%  " + descriptions[seriesIndex];
                    },
                    title: {
                        formatter: function () {
                            return ''; 
                        }
                    }
                }
            }
        };

        var chart = new ApexCharts(element, options);
        chart.render();
    }

});