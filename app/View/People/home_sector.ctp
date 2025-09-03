<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Menu Principal'); ?></h3>
            </div>
            <div class="row">
                <div class="col-md-3 col-md-offset-4">
                        <div class="box box-primary">
                            <div class="box-body table-responsive">
                                <?php echo $this->Form->create('Period', array('role' => 'form')); ?>
                                <fieldset>
                                    <div class="form-group">
                                        <?php echo $this->Form->input('year', array('class' => 'form-control', 'label' => __('Periodo Activo:'), 'minYear' => 2022, 'maxYear' => $maxPeriod, 'dateFormat' => 'Y', 'type' => 'date', 'selected' =>  array('year' => $this->Session->read('Auth.User.period')))); ?>
                                    </div><!-- .form-group -->
                                    <div align="center">
                                        <button type="submit" class="btn btn-linkedin ajax send_without">
                                            <?php echo __('Cambiar Periodo'); ?>
                                        </button>
                                    </div>        
                                </fieldset>

                                <?php echo $this->Form->end(); ?>
                            </div>
                    </div>    
                </div>
            </div><br>
            <div class="row">
                <?php
                    $nowDate = strtotime('today');
                    $startDate = strtotime($formulationPhase['PeriodPhase']['start']);
                    $endDate = strtotime($formulationPhase['PeriodPhase']['end']);

                    $active = (($startDate <= $nowDate ) AND ($nowDate <= $endDate)) ? true : false; 
                    $activeStyle = (!$active) ? 'disabled' : null;
                    $activeTitle = ($active) ? null : 'tooltip';
                ?>
                <div class="<?php echo 'col-md-8 '.$activeStyle; ?>" data-toggle="<?php echo $activeTitle; ?>" title="" data-original-title="<?php echo __('Esta fase solo esta activa entre '. date("d-m-Y", strtotime($formulationPhase['PeriodPhase']['start'])).' y '. date("d-m-Y", strtotime($formulationPhase['PeriodPhase']['end']))); ?>">
                    <!-- Widget: user widget style 1 -->
                    <div class="box box-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-green-active">
                            <h3 class="widget-user-username">Formulación</h3>
                            <h5 class="widget-user-desc">Elaboración de Programas anuales de Género por Servicio.</h5>
                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-box">
                                        <?php
                                            if($period == $maxPeriod):
                                                if(!$workProgramActive):
                                                    $url = Router::url('/', true).'answer_work_programs/new_pdf/'.$ministryId;
                                                else:
                                                    $url = (count($workPrograms) > 4) ? Router::url('/', true).'answer_work_programs/section_two_edit/'.$ministryId : ((count($workPrograms) == 4 ) ?  Router::url('/', true).'answer_work_programs/section_two' : Router::url('/', true).'answer_work_programs/section_one');
                                                endif;
                                            else:
                                                $url = Router::url('/', true).'answer_work_programs/new_pdf/'.$ministryId;
                                            endif;
                                        ?>
                                        <?php if($active): ?>
                                            <a href="<?php echo $url; ?>"><span class="info-box-icon bg-green-active"><i class="fa fa-files-o"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-green-active"><i class="fa fa-files-o"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Programa Trabajo Genero</span>
                                            <span class="info-box-number">13</span>
                                        </div>
                                        <!-- /.info-box-content -->
                                        <?php if($workPrograms): ?>
                                            <div class="box-tools pull-right">
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-gray dropdown-toggle" data-toggle="dropdown">
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><?php echo $this->Html->link(__('Ver en PDF'), array('controller' => 'answer_work_programs', 'action' => 'new_pdf', $ministryId), array('class' => '', 'escape' => false, 'data-toggle'=>'tooltip', 'target' => '_blank'));?></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="description-block">
                                        <span class="description-text">Servicios elaboran, de acuerdo a indicaciones, sus Programas de Trabajo de Género.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-6">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'person_messages/add'; ?>"><span class="info-box-icon bg-green-active"><i class="fa fa-weixin"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-green-active"><i class="fa fa-weixin"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Validación o Aprobación</span>
                                            <span class="info-box-number"><?php echo $countApprovals; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas de Género aprueba los Programas anuales de Trabajo de cada Servicio. </span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                    </div>
                    <!-- /.widget-user -->
                </div>
                <div class="col-md-4">
                    <div class="box box-default">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo __('Evaluaciones '.$period); ?></h3>

                            <div class="box-tools pull-right">
                                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.box-header -->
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
                                        <li><i class="fa fa-circle-o text-red"></i> No Favorables</li>
                                        <li><i class="fa fa-circle-o text-green"></i> Favorables</li>
                                        <li><i class="fa fa-circle-o text-yellow"></i> Pendientes</li>
                                    </ul>
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer no-padding">
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="#">No Favorables
                                        <span class="pull-right text-red"><?php echo $notFavorable; ?></span></a></li>
                                <li><a href="#">Favorables <span class="pull-right text-green"><?php echo $favorable; ?></span></a>
                                </li>
                                <li><a href="#">Pendientes
                                        <span class="pull-right text-yellow"><?php echo ($pending - $notFavorable - $favorable); ?></span></a></li>
                            </ul>
                        </div>
                        <!-- /.footer -->
                    </div>
                </div>
            </div><br>
            <?php 
                $nowDate = strtotime('today');
                $startDate = strtotime($implementationPhase['PeriodPhase']['start']);
                $endDate = strtotime($implementationPhase['PeriodPhase']['end']);

                $active = (($startDate <= $nowDate ) AND ($nowDate <= $endDate)) ? true : false; 
                $activeStyle = (!$active) ? 'disabled' : null;
                $activeTitle = ($active) ? null : 'tooltip';
            ?>
            <div class="row">
                <div class="<?php echo 'col-md-4 '.$activeStyle; ?>" data-toggle="<?php echo $activeTitle; ?>" title="" data-original-title="<?php echo __('Esta fase solo esta activa entre '. date("d-m-Y", strtotime($implementationPhase['PeriodPhase']['start'])).' y '. date("d-m-Y", strtotime($implementationPhase['PeriodPhase']['end']))); ?>">
                    <!-- Widget: user widget style 1 -->
                    <div class="box box-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-yellow">
                            <h3 class="widget-user-username">Implementación</h3>
                            <h5 class="widget-user-desc">Servicios implementan sus Programas de Trabajo de Género.</h5>
                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'form_progresses/list_items/'.$ministryId; ?>"><span class="info-box-icon bg-yellow"><i class="fa fa-file-text-o"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-yellow"><i class="fa fa-file-text-o"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Informe de Avance</span>
                                            <span class="info-box-number">1</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Servicios informan avance en la implementación de sus programas.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-6">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'person_messages/add_implementation'; ?>"><span class="info-box-icon bg-yellow"><i class="fa fa-weixin"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-yellow"><i class="fa fa-weixin"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Asistencia Técnica</span>
                                            <span class="info-box-number"><?php echo $countApprovals; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas de Género aprueba los Programas anuales de Trabajo de cada Servicio. </span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                    </div>
                    <!-- /.widget-user -->
                </div>
                <?php
                    $nowDate = strtotime('today');
                    $startDate = strtotime($evaluationPhase['PeriodPhase']['start']);
                    $endDate = strtotime($evaluationPhase['PeriodPhase']['end']);
                
                    $active = (($startDate <= $nowDate ) AND ($nowDate <= $endDate)) ? true : false; 
                    $activeStyle = (!$active) ? 'disabled' : null;
                    $activeTitle = ($active) ? null : 'tooltip';
                ?>
                <div class="<?php echo 'col-md-8 '.$activeStyle; ?>" data-toggle="<?php echo $activeTitle; ?>" title="" data-original-title="<?php echo __('Esta fase solo esta activa entre '. date("d-m-Y", strtotime($evaluationPhase['PeriodPhase']['start'])).' y '. date("d-m-Y", strtotime($evaluationPhase['PeriodPhase']['end']))); ?>">
                    <!-- Widget: user widget style 1 -->
                    <div class="box box-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-blue">
                            <h3 class="widget-user-username">Evaluación</h3>
                            <h5 class="widget-user-desc">Servicios implementan sus Programas de Trabajo de Género.</h5>
                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="info-box">
                                    <?php if($active): ?>
                                        <a href="<?php echo Router::url('/', true).'form_progresses/list_items_evaluations/'.$ministryId; ?>"><span class="info-box-icon bg-blue"><i class="fa fa-clipboard"></i></span></a>
                                    <?php else: ?>
                                        <span class="info-box-icon bg-blue"><i class="fa fa-clipboard"></i></span>
                                    <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Informe de Resultados</span>
                                            <span class="info-box-number">1</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Servicio informa resultados de la implementación del Programa de Género e Indicador de Género.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <div class="col-sm-4">
                                    <div class="info-box">
                                        <?php echo $this->Html->link('<span class="info-box-icon bg-blue"><i class="fa fa-file-text-o"></i></span>', array('controller' => 'form_evaluations', 'action' => 'pdf/', $ministryId , 'ext' => 'pdf'), array('class' => '', 'escape' => false, 'data-toggle'=>'tooltip', 'target' => '_blank'));?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Informe de Opinión Técnica</span>
                                            <span class="info-box-number">2</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas emite Informes de Opinión Técnica respecto a lo informado por los Servicios.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <div class="col-sm-4">
                                    <div class="info-box">
                                        <?php echo $this->Html->link('<span class="info-box-icon bg-blue"><i class="fa fa-files-o"></i></span>', array('controller' => 'attachments', 'action' => 'program_evaluation', $ministryId), array('class' => '', 'escape' => false, 'data-toggle'=>'tooltip'));?>
                                        <div class="info-box-content">
                                            <span class="info-box-text"><?php echo __('Evaluación Programa Género ').$period; ?></span>
                                            <span class="info-box-number">3</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text"><?php echo __('Servicios adjuntan Informe Evaluación Programa de Género '.$period.' y verificadores'); ?></span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                            </div>
                            <!-- /.row -->
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'person_messages/add_evaluation'; ?>"><span class="info-box-icon bg-blue"><i class="fa fa-weixin"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-blue"><i class="fa fa-weixin"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Asistencia Técnica</span>
                                            <span class="info-box-number"><?php echo $countApprovals; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas de Género aprueba los Programas anuales de Trabajo de cada Servicio. </span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                    </div>
                    <!-- /.widget-user -->
                </div>
            </div><br>
            <?php if($repository['DetailVariable']['actived']): ?>
                <div class="row">
                    <div class="col-md-4">
                        <!-- Widget: user widget style 1 -->
                        <div class="box box-widget widget-user">
                            <!-- Add the bg color to the header using any of the bg-* classes -->
                            <div class="widget-user-header bg-gray">
                                <h3 class="widget-user-username">Repositorio</h3>
                                <h5 class="widget-user-desc">Espacio centralizado de almacenaje de información</h5>
                            </div>
                            <div class="box-footer">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="info-box">
                                            <?php echo $this->Html->link('<span class="info-box-icon bg-gray"><i class="fa fa-paperclip"></i></span>', array('controller' => 'attachments', 'action' => 'repository', $ministryId), array('class' => '', 'escape' => false, 'data-toggle'=>'tooltip'));?>
                                            <div class="info-box-content">
                                                <span class="info-box-text"><?php echo $repository['DetailVariable']['name']; ?></span>
                                                <span class="info-box-number"><?php echo $countRepository; ?></span>
                                            </div>
                                        </div>
                                        <!-- /.info-box -->
                                        <div class="description-block">
                                            <span class="description-text">SERVICIOS INFORMAN RESULTADOS CON DOCUMENTACIÓN .</span>
                                        </div>
                                        <!-- /.description-block -->
                                    </div>
                                </div>
                                <!-- /.row -->
                            </div>
                        </div>
                        <!-- /.widget-user -->
                    </div>
                </div><br>
            <?php endif; ?>
            <br>
        </div>
        <!-- /.index -->
    </div>
    <!-- /#page-content .col-sm-9 -->
</div>
<!-- /#page-container .row-fluid -->
<?php
	echo $this->Html->script('../js/plugins/chartjs/Chart.min.js');
?>
<script>
    
    var favorable = parseInt(<?php echo json_encode($favorable); ?>);
    var not_favorable = parseInt(<?php echo json_encode($notFavorable); ?>);
    var pending = parseInt(<?php echo json_encode($pending - $favorable - $notFavorable); ?>);
    
    //-------------
    //- PIE CHART -
    //-------------
    // Get context with jQuery - using jQuery's .get() method.
    var pieChartCanvas = $("#pieChart").get(0).getContext("2d");
    var pieChart = new Chart(pieChartCanvas);
    var PieData = [{
            value: not_favorable,
            color: "#f56954",
            highlight: "#f56954",
            label: "No Favorables"
        },
        {
            value: favorable,
            color: "#00a65a",
            highlight: "#00a65a",
            label: "Favorables"
        },
        {
            value: pending,
            color: "#f39c12",
            highlight: "#f39c12",
            label: "Pendientes"
        }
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
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    pieChart.Doughnut(PieData, pieOptions);
    //-----------------
    //- END PIE CHART -
    //-----------------
</script>