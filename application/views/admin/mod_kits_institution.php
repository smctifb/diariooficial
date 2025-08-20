<?php
    __loadCMS("GenericCtrl");
    __loadCMS("KitCtrl");
    $institutionCtrl = new GenericCtrl("Institution");
    $kitCtrl = new KitCtrl();
    $institutions = $_SESSION['level'] == "Entity"
                    ? $institutionCtrl->getObjectByField("entity.id", $_SESSION['entityId'])
                    : $institutionCtrl->getObjectByField("id", $_SESSION['id']);
    $kits = $kitCtrl->getObjectByField("entity.id", $_SESSION['entityId']);
?>
<div class="row">
    <div class="col-xl-12">
            <div class="card card-custom gutter-b card-stretch">
                <div class="card-header">
                    <div class="card-title py-5">
                        <h3 class="card-label">
                            <span class="d-block text-dark font-weight-bolder">
                                Kits por Instituição
                            </span>
                            <span class="d-block text-muted mt-2 font-size-sm">
                                Área de gestão / acompanhamento de reservas e entregas de kits por instituição de ensino.
                            </span>
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-2 pb-0 mt-n3">
                    <div class="row mt-5">
                        <div class="col-4">
                            <div class="form-group">
                                <label for="selectInstitution"><strong>Instituição de Ensino</strong></label>
                                <select class="form-control" id="selectInstitution" name="selectInstitution">
                                    <option selected="selected" value="">Selecione</option>
                                    <?php 
                                        foreach($institutions as $i){
                                            echo "<option value=\"" . $i->getId() . "\">" . $i->getName() . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>    
                        <div class="col-4">
                            <div class="form-group">
                            <label for="selectGrade"><strong>Turmas</strong></label>
                                <select class="form-control" id="selectGrade" name="selectGrade">
                                    <option selected="selected" value="">Selecione</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                            <label for="selectKit"><strong>Kits Habilitados</strong></label>
                                <select class="form-control" id="selectKit" name="selectKit">
                                    <option selected="selected" value="">Selecione</option>
                                    <?php 
                                        foreach($kits as $k){
                                            echo "<option value=\"" . $k->getId() . "\">" . $k->getName() . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-light text-center p-10" id="filterMessage">
                        <i class="fad fa-chart-pie icon-3x mb-5"></i>
                        <p>Utilize os filtros acima para exibir os dados de reservas e entregas de kits por Instituição / turma</p>
                    </div>    

                    <div class="col-7" id="listKits" style="display: none; float: left"> 
                        <div class="scroll pr-7 mr-n7" data-scroll="true" data-height="400" data-mobile-height="250">
                            <div class="table-responsive" style="overflow-x: hidden; overflow-y: hidden;">
                                <table class="table table-borderless table-vertical-center">
                                    <thead>
                                        <tr style="height: 2px">
                                            <th class="p-0" style="width: 45%"></th>
                                            <th class="p-0" style="width: 45%"></th>
                                            <th class="p-0" style="width: 10%"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="infoKits"></tbody>
                                </table>  
                            </div>
                        </div>                        
                    </div>

                    <div class="col-5" id="divChart" style="display:none; float: left; padding-left: 80px">
                        <div class="card-body">
                            <div id="chart_result" class="d-flex justify-content-center"></div>
                            <!--begin::Items-->
                            <div class="mt-10 mb-5">
                                <div class="row row-paddingless mb-10">
                                    <div class="col">
                                        <div class="d-flex align-items-center mr-2">
                                            <div class="symbol symbol-45 symbol-light-success mr-4 flex-shrink-0">
                                                <div class="symbol-label" style="background-color: #c9f7f5;">
                                                    <i class="fad fa-hand-holding-box" style="color: #1BC5BD"></i>                         
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-size-h4 text-dark-75 font-weight-bolder" id="divBookings"></div>
                                                <div class="font-size-sm text-muted font-weight-bold mt-1">Reservados</div>
                                            </div>
                                        </div>
                                    </div>
                                
    
                                    <div class="col">
                                        <div class="d-flex align-items-center mr-2">
                                            <div class="symbol symbol-45 symbol-light-info mr-4 flex-shrink-0">
                                                <div class="symbol-label" style="background-color: #19a48b">
                                                    <i class="fad fa-box-check" style="color: #ffffff"></i>                         
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-size-h4 text-dark-75 font-weight-bolder" id="divDeliveries"></div>
                                                <div class="font-size-sm text-muted font-weight-bold mt-1">Entregues</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row row-paddingless">
                                    <!--begin::Item-->
                                    <div class="col">
                                        <div class="d-flex align-items-center mr-2">
                                            <div class="symbol symbol-45 symbol-light-info mr-4 flex-shrink-0">
                                                <div class="symbol-label bg-info"  >
                                                    <i class="fad fa-clipboard-list-check text-white" ></i>                       
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-size-h4 text-dark-75 font-weight-bolder" id="divBalance"></div>
                                                <div class="font-size-sm text-muted font-weight-bold mt-1">Total</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="d-flex align-items-center mr-2">
                                            <div class="symbol symbol-45 symbol-light-info mr-4 flex-shrink-0">
                                                <div class="symbol-label bg-info-light" >
                                                    <i class="fad fa-user-graduate text-info" ></i>                         
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-size-h4 text-dark-75 font-weight-bolder" id="divStudents"></div>
                                                <div class="font-size-sm text-muted font-weight-bold mt-1">Alunos</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end::Item-->
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <script>
        $( document ).ready(function() {
            $("#selectInstitution").bind("change", function(){
                updateSelectField($(this).val(), 'Grade', 'selectGrade', 'id', 'name', 'subselect', 'institution.id', null);
            });

            $("#selectInstitution, #selectGrade, #selectKit").bind("change", function(){
                $("#filterMessage").html("<img src=\"" + appBaseUrl + "assets/media/loading.gif\"><br>Pesquisando... <br>Por favor, aguarde!");
                $("#filterMessage").show();
                $("#listKits").hide();
                $("#divChart").hide();
                $.ajax({
                    method: "POST",
                    url: appBaseUrl + "ajax/submitFormFunction",
                    dataType: "json",
                    data: {
                        _action: "form",
                        _lc: 'InfoKits',
                        institutionId: $("#selectInstitution").val(),
                        gradeId: $("#selectGrade").val(),
                        kitId: $("#selectKit").val(),
                    },
                success: function (data) {
                    if(data.objects != null){
                        if(data.objects.length > 0){
                            var content = "";
                            var counter = 0; 
                            $.each(data.objects, function(i, item){
                                counter++;
                                content+= addObjectToTable(item, counter);
                            });
                            $("#divStudents").html(data.totalStudents);
                            $("#divBalance").html(data.totalBalance);
                            $("#divBookings").html(data.totalBookings);
                            $("#divDeliveries").html(data.totalDeliveries);
                            $("#infoKits").html(content);
                            $("#listKits").show();
                            $("#divChart").show();
                            $("#filterMessage").hide();
                            createPieChart(data);
                        } else {
                            $("#filterMessage").html("<p>Não constam resultados para esta pesquisa.<br>Ajuste os termos da busca e tente novamente.</p>");
                            $("#filterMessage").show();
                        }
                    } else {
                        $("#filterMessage").html("<p>Não foi possível realizar a pesquisa.<br>Tente novamente mais tarde, se o problem persistir, contate o administrador do sistema.</p>");
                        $("#filterMessage").show();
                    }
                }
            });
        });
    });


    function addObjectToTable(object, position){
        var tr = "<tr>";
        tr+= "<td class=\"py-0 pl-0\">";
        tr+= "    <div class=\"mr-2\">";
       // tr+= "        <span class=\"font-size-h3 symbol-label font-weight-boldest font-weight-bolder text-primary\">";
        tr+= "          <strong>" + object.kit.name + "</strong><br>";
        tr+= "          " + object.kit.category;        
       // tr+= "        </span>";
        tr+= "    </div>";
        tr+= "</td>";
        tr+= "<td class=\"pl-0\">";
        tr+= "    <span class=\"text-dark mb-0\">";
        tr+= "          <strong>" + object.institution.name + "</strong><br>";
        tr+= "          " + object.grade.name;
        tr+= "    </span>";
        tr+= "</td>";
        tr+= "<td class=\"text-center pl-0\">";
        tr+= "    <span class=\"text-dark\">";
        tr+= "          " + object.info.students > 0 ? "<strong>" + object.info.students + "</strong><br> aluno(s)" : "Nenhum<br>aluno";
        tr+= "    </span>";
        tr+= " </td>";
        tr+= "</tr>";
        tr+= "<tr>";
        tr+= "<td colspan=\"3\" style=\"padding: 0px\"><div id=\"chart_" + position+"\>" + createBarChart("#chart_" + position, object.info) + "</div></td>";
        tr+= "</tr>";
        return tr;
    }


    function createBarChart(elementId, info){
        var chart = "<div style=\"width: 100%\">";
        chart+= "   <div style=\"padding-top: 4px; font-size: 10px; color: #077a75; float: left; height: 22px; width: " + info.bookingPercent + "%; background-color: #c9f7f5; text-align: center\" alt=\"" + info.booking + " Reservados (" + info.bookingPercent.toFixed(1) + "%)\" title=\"" + info.booking + " Reservados (" + info.bookingPercent.toFixed(1) + "%)\">";
        chart+=         (info.booking > 0 ? info.booking + " reservado(s)": "");
        chart+= "   </div>";
        chart+= "   <div style=\"padding-top: 4px; font-size: 10px; color: white; float: left; height: 22px; width: " + info.deliveryPercent + "%; background-color: #19a48b; text-align: center\" alt=\"" + info.delivery + " Entregues (" + info.deliveryPercent.toFixed(1) + "%)\" title=\"" + info.delivery + " Entregues (" + info.deliveryPercent.toFixed(1) + "%)\">";
        chart+=         (info.deliveryPercent > 0 ? info.delivery + " entregue(s)" : "");
        chart+= "   </div>";
        chart+= "   <div style=\"padding-top: 4px; font-size: 10px; color: white; float: left; height: 22px; width: " + info.balancePercent + "%; background-color: #edc315; text-align: center\" alt=\"" + info.balance + " Restantes (" + info.balancePercent.toFixed(1) + "%)\" title=\"" + info.balance + " Restantes (" + info.balancePercent.toFixed(1) + "%)\">";
        chart+=         (info.balance > 0 ? info.balance : "Nenhum kit reservado");
        chart+= "   </div>";
        chart+= "</div>";
        return chart;
    }


    function createPieChart(info){
        $("#chart_result").html("");
		var options = {
			series: [info.totalBookings, info.totalDeliveries, (info.totalStudents - info.totalBookings - info.totalDeliveries)],
			chart: {
				width: 380,
				type: 'pie',
			},
			labels: ['Reservados', 'Entregues', 'Restantes'],
			responsive: [{
				breakpoint: 480,
				options: {
					chart: {
						width: 180
					},
					legend: {
						position: 'bottom'
					}
				}
			}],
			colors: ["#1BC5BD", "#19a48b", "#edc315"]
		};
		var chart = new ApexCharts(document.querySelector("#chart_result"), options);
		chart.render();
    }

</script>