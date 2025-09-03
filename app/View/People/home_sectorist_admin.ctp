<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Menú Principal'); ?></h3>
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
                <div class="col-md-9">
                    <!-- Widget: user widget style 1 -->
                    <div class="box box-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-aqua-active">
                            <h3 class="widget-user-username">Administración</h3>
                            <h5 class="widget-user-desc">Equipo a cargo del sistema.</h5>
                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'people/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-user"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Usuarias/os</span>
                                            <span class="info-box-number"><?php echo $countUsers; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Quienes tienen acceso al sistema</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'ministries/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-institution"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Ministerios/Servicios</span>
                                            <span class="info-box-number"><?php echo $countMinistries; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Todos los ministerio y servicios que participan en el programa de trabajo de género.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'periods/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-calendar"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Periodos</span>
                                            <span class="info-box-number"><?php echo $countPeriods; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Apertura y cierre de etapas en el proceso anual de los Programas de Género.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                            <div class="row">
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'work_programs/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-file-o"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Programa de Trabajo</span>
                                            <span class="info-box-number"><?php echo $countWorkPrograms; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Todos los Programas de Género de los Servicios.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'progresses/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-file-text-o"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Informe de Avances</span>
                                            <span class="info-box-number"><?php echo $countProgresses; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Todos los informes de avance de los Servicios.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'feedback/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-refresh"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Retroalimenación</span>
                                            <span class="info-box-number"><?php echo $countFeedBacks; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Instrumentos de retroalimentación informes Servicios.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                            <div class="row">
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'evaluations/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-files-o"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Evaluación</span>
                                            <span class="info-box-number"><?php echo $countEvaluations; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text"> Herramientas para informar avances en la implementación de sus programas.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'authorities/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-sitemap"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Autoridades</span>
                                            <span class="info-box-number"><?php echo $countAuthorities; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Registro de autoridades para la aprobación del IOT</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'detail_variables/index'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-database"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Variables Globales</span>
                                            <span class="info-box-number"><?php echo $countDetailVariables; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Registro de autoridades para la aprobación del IOT</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="info-box">
                                    <a href="<?php echo Router::url('/', true).'technical_assistances/list_technical_assistances'; ?>"><span class="info-box-icon bg-aqua-active"><i class="fa fa-file-text-o"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Ficha Asistencia Técnica</span>
                                            <span class="info-box-number"><?php echo $countApprovals; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas de Género revisa las FIchas de Asistencia Técnica. </span>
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
                <div class="col-md-3">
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
                </div><br>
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
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <?php $url = Router::url('/', true).'answer_work_programs/index'; ?>
                                            <a href="<?php echo $url; ?>"><span class="info-box-icon bg-green-active"><i class="fa fa-files-o"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Listar Programa Trabajo Genero</span>
                                            <span class="info-box-number">13</span>
                                        </div>
                                        <!-- /.info-box-content -->
                                    </div>
                                    <div class="description-block">
                                        <span class="description-text">Sectorialista analizan, de acuerdo a indicaciones, sus Programas de Trabajo de Género. </span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4">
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
                                <div class="col-sm-4">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'answer_work_programs/upload_excel'; ?>"><span class="info-box-icon bg-green-active"><i class="fa fa-cloud-upload"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Carga Masiva</span>
                                            <span class="info-box-number">-</span>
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
                    $startDate = strtotime($implementationPhase['PeriodPhase']['start']);
                    $endDate = strtotime($implementationPhase['PeriodPhase']['end']);

                    $active = (($startDate <= $nowDate ) AND ($nowDate <= $endDate)) ? true : false; 
                    $activeStyle = (!$active) ? 'disabled' : null;
                    $activeTitle = ($active) ? null : 'tooltip';
                ?>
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
                                <div class="col-sm-12">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'form_feedbacks/index_feedback'; ?>"><span class="info-box-icon bg-yellow"><i class="fa fa-refresh"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-yellow"><i class="fa fa-refresh"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Retroalimentación</span>
                                            <span class="info-box-number">8</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas de Género evalúa y retroalimenta a los Servicios sobre avance en la implementación.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <div class="col-sm-12">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'person_messages/add_implementation/'.$period; ?>"><span class="info-box-icon bg-yellow"><i class="fa fa-weixin"></i></span></a>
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
            </div><br>
            <div class="row">
            <div class="col-md-4">
                    <!-- Widget: user widget style 1 -->
                    <div class="box box-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-purple-active">
                            <h3 class="widget-user-username">Comunicados</h3>
                            <h5 class="widget-user-desc">Información de interés para usuarias/os.</h5>
                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-sm-12 border-right">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'attachments/communique'; ?>"><span class="info-box-icon bg-purple-active"><i class="fa fa-volume-up"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Comunicados</span>
                                            <span class="info-box-number"><?php echo $countNews; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                        <?php if($personMessages): ?>
                                        <div class="box-tools pull-right">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-gray dropdown-toggle" data-toggle="dropdown">
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><?php echo $this->Html->link(__('Ver Comunicados'), array('controller' => 'person_messages', 'action' => 'records', true), array('class' => '', 'escape' => false, 'data-toggle'=>'tooltip'));?></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas publica información de interés para los Servicios: plazos y fechas diversos procesos, documentos técnicos, convocatorias, otros.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-12">
                                    <div class="info-box">
                                        <a href="<?php echo Router::url('/', true).'attachments/broadcasting'; ?>"><span class="info-box-icon bg-purple-active"><i class="fa fa-newspaper-o"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Difusión</span>
                                            <span class="info-box-number"><?php echo $countNews; ?></span>
                                        </div>
                                        <!-- /.info-box-content -->
                                        <?php if($personMessages): ?>
                                        <div class="box-tools pull-right">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-gray dropdown-toggle" data-toggle="dropdown">
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><?php echo $this->Html->link(__('Ver Comunicados'), array('controller' => 'person_messages', 'action' => 'records', false), array('class' => '', 'escape' => false, 'data-toggle'=>'tooltip'));?></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas difunde noticias, buenas prácticas, estudios, datos, otros.</span>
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
                            <h5 class="widget-user-desc">Servicios informan resultados implementación y Red de Expertas evalúa.</h5>   
                        </div>
                        <div class="box-footer">
                            <div class="row">
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                    <a href="<?php echo Router::url('/', true).'form_evaluations/list_evaluations/'; ?>"><span class="info-box-icon bg-blue"><i class="fa fa-clipboard"></i></span></a>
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
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'form_evaluations/index_evaluations'; ?>"><span class="info-box-icon bg-blue"><i class="fa fa-files-o"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-blue"><i class="fa fa-files-o"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Evaluación</span>
                                            <span class="info-box-number">2</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Servicios informan resultados implementación y verifican con documentación . </span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4 border-right">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'form_evaluations/list_services/62866368-4068-419d-9b80-1d4085ff8141'; ?>"><span class="info-box-icon bg-blue"><i class="fa fa-clipboard"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-blue"><i class="fa fa-clipboard"></i></span>
                                        <?php endif; ?>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Informe de Opinión Técnica<br>Sectorialista</span>
                                            <span class="info-box-number">3</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text">Red de Expertas emite Informes de Opinión Técnica respecto a lo informado por los Servicios.</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4">
                                    <div class="info-box">
                                    <a href="<?php echo Router::url('/', true).'form_evaluations/list_evaluations/1'; ?>"><span class="info-box-icon bg-blue"><i class="fa fa-clipboard"></i></span></a>
                                        <div class="info-box-content">
                                            <span class="info-box-text"><?php echo __('Evaluación Programa Género ').$period; ?></span>
                                            <span class="info-box-number">4</span>
                                        </div>
                                    </div>
                                    <!-- /.info-box -->
                                    <div class="description-block">
                                        <span class="description-text"><?php echo __('Servicios adjuntan Informe Evaluación Programa de Género '.$period.' y verificadores'); ?></span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4">
                                    <div class="info-box">
                                        <?php if($active): ?>
                                            <a href="<?php echo Router::url('/', true).'person_messages/add_evaluation'; ?>"><span class="info-box-icon bg-blue"><i class="fa fa-weixin"></i></span></a>
                                        <?php else: ?>
                                            <span class="info-box-icon bg-green-active"><i class="fa fa-weixin"></i></span>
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
            <div class="row">
                <?php if($repository['DetailVariable']['actived']): ?>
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
                                            <?php echo $this->Html->link('<span class="info-box-icon bg-gray"><i class="fa fa-paperclip"></i></span>', array('controller' => 'form_evaluations', 'action' => 'list_evaluations', 2), array('class' => '', 'escape' => false, 'data-toggle'=>'tooltip'));?>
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
                    </div><br>
                <?php endif; ?>
            </div><br><br>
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