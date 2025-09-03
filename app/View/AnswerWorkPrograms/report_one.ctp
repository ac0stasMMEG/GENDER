<?php 
    echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); 
    echo $this->Html->css('../js/plugins/morris/morris');
?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('N° de Servicios con Programas de Género: total; total x por ministerio; total nivel central/regiones para el periodo '.$periodName); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo ($ministryId == '62a9db2b-7e54-4402-94cc-4ac485ff8141') ? $this->Html->link(__('<i class="glyphicon glyphicon-download-alt"></i> Exportar Excel'), array('action' => 'report_one_excel'), array('class' => 'btn btn-primary', 'escape' => false)) : null; ?>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="box box-default"><br>
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="chart-responsive">
                                            <canvas id="pieChart" height="150"></canvas>
                                        </div>
                                        <!-- ./chart-responsive -->
                                    </div>
                                    <!-- /.col -->
                                    <div class="col-md-5">
                                        <ul class="chart-legend clearfix">
                                            <li><i class="fa fa-circle-o text-light-blue"></i> Central</li>
                                            <li><i class="fa fa-circle-o text-aqua"></i> Regional</li>
                                        </ul>
                                    </div>
                                    <!-- /.col -->
                                </div>
                                <!-- /.row -->
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer no-padding">
                                <ul class="nav nav-pills nav-stacked">
                                    <li><a href="#">Central <span class="pull-right text-blue"><?php echo $totalCentral; ?></span></a></li>
                                    <li><a href="#">Regional <span class="pull-right text-aqua"><?php echo $totalRegional; ?></span></a></li>
                                    <li><a href="#">Total Servicios <span class="pull-right text-red"><?php echo $totalServices; ?></span></a></li>
                                </ul>
                            </div>
                            <!-- /.footer -->
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="box box-default">
                            <div class="box-body">
                                <div class="row">
                                <div class="box-body chart-responsive">
                                    <div class="chart" id="bar-chart" style="height: 300px;"></div>
                                </div>
                                </div>
                                <!-- /.row -->
                            </div>
                            <!-- /.box-body -->
                        </div>
                    </div>
                </div><br>
                <div class="row">    
                    <div class="col-md-12">
                        <div class="box box-default">
                            <div class="box-body table-responsive">
                                <table id="Ministries" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th class="text-center"><?php echo __('Nro'); ?></th>
                                            <th class="text-center"><?php echo __('Ministerio'); ?></th>
                                            <th class="text-center"><?php echo __('Servicio'); ?></th>
                                            <th class="text-center"><?php echo __('Regional'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($ministries as $ministry): ?>
                                            <tr>
                                                <td></td>
                                                <td><?php echo h($ministry['Parent']['name'])?>&nbsp;</td>
                                                <td><?php echo h($ministry['Ministry']['name']); ?>&nbsp;</td>
                                                <td class="text-center">
                                                    <?php 
                                                        echo ($ministry['Ministry']['regional']) ? __('Si') : __('No'); 
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div><!-- /.table-responsive -->
                        </div>    
                    </div>
                </div>    
            </div><br>
        </div>
    </div>
</div>
<?php
    echo $this->Html->script('../js/plugins/morris/morris.min.js');
	echo $this->Html->script('../js/plugins/chartjs/Chart.min.js');
    echo $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js');

    echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script>

    $(document).ready(function () {
        var t = $('#Ministries').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
                "infoFiltered": "(Filtrado de _MAX_ total entradas)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Entradas",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            columnDefs: [
                {
                    searchable: false,
                    orderable: false,
                    targets: 0,
                },
            ],
            order: [[1, 'asc']],
        });

        t.on('order.dt search.dt', function () {
            let i = 1;

            t.cells(null, 0, { search: 'applied', order: 'applied' }).every(function (cell) {
                this.data(i++);
            });
        }).draw();
    });
    
    var totalMinistries = parseInt(<?php echo json_encode($totalMinistries); ?>);
    var totalServices = parseInt(<?php echo json_encode($totalServices); ?>);
    var totalCentral = parseInt(<?php echo json_encode($totalCentral); ?>);
    var totalRegional = parseInt(<?php echo json_encode($totalRegional); ?>);
    

    //- PIE CHART -

    var pieChartCanvas = $("#pieChart").get(0).getContext("2d");
    var pieChart = new Chart(pieChartCanvas);
    var PieData = [{
            value: totalCentral,
            color: "#3c8dbc",
            highlight: "#3c8dbc",
            label: "Central"
        },
        {
            value: totalRegional,
            color: "#00c0ef",
            highlight: "#00c0ef",
            label: "Regional"
        },
    ];
    var pieOptions = {
        //Boolean - Whether we should show a stroke on each segment
        segmentShowStroke: true,
        //String - The colour of each segment stroke
        segmentStrokeColor: "#fff",
        //Number - The width of each segment stroke
        segmentStrokeWidth: 1,
        //Number - The percentage of the chart that we cut out of the middle
        percentageInnerCutout: 50, // This is 0 for Pie charts
        //Number - Amount of animation steps
        animationSteps: 100,
        //String - Animation easing effect
        animationEasing: "easeOutBounce",
        //Boolean - Whether we animate the rotation of the Doughnut
        animateRotate: true,
        //Boolean - Whether we animate scaling the Doughnut from the centre
        animateScale: false,
        //Boolean - whether to make the chart responsive to window resizing
        responsive: true,
        // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
        maintainAspectRatio: false,
        //String - A legend template
        legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<segments.length; i++){%><li><span style=\"background-color:<%=segments[i].fillColor%>\"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>",
        //String - A tooltip template
        tooltipTemplate: "<%=value %> <%=label%>"
    };

    pieChart.Doughnut(PieData, pieOptions);

    //- END PIE CHART -
    
    //- BAR CHART -
    var bar = new Morris.Bar({
        element: 'bar-chart',
        resize: true,
        data: [
        {y: 'Regional', a: totalRegional},
        {y: 'Central', a: totalCentral},
        {y: 'Servicios', a: totalServices},
        {y: 'Ministerios', a: totalMinistries}
        ],
        barColors: ['#00a65a'],
        xkey: 'y',
        ykeys: ['a'],
        labels: ['TOTAL'],
        hideHover: 'auto'
    });  
    //- END BAR CHART -    
</script>
