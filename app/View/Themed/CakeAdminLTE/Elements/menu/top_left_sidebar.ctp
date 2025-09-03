<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    </head>
    <!-- ADD THE CLASS sidedar-collapse TO HIDE THE SIDEBAR PRIOR TO LOADING THE SITE -->

    <body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
        <!-- Site wrapper -->
        <div class="wrapper">

            <header class="main-header">
                <!-- Logo -->
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top" role="navigation">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle user-menu" data-toggle="offcanvas" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <!-- Notifications: style can be found in dropdown.less -->


                        </ul>
                    </div>
                </nav>
            </header>

            <!-- =============================================== -->
            <?php 
                $groupId = $this->Session->read('Auth.User.group_id');
            ?>

            <!-- Left side column. contains the sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar" style="height: auto;">
                    <!-- /.search form -->
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <div class="user-panel">
                        <div class="pull-left image">
                            <?php 
                                $imageUser = $this->Html->assetUrl('user.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            
                                echo $this->Html->image($imageUser, array('class' => 'img-circle')); 
                            ?>
                        </div>
                        <div class="pull-left info">
                            <p><?php echo $this->Session->read('Auth.User.Person.name').' '.$this->Session->read('Auth.User.Person.lastname'); ?></p>
                            <a href="#">
                                <i class="fa fa-circle text-success"></i>
                                <?php echo $this->Session->read('Auth.User.Group.name'); ?>
                                <?php echo ($this->Session->read('Auth.User.Person.subrogance') == 1) ? ' (S)' : NULL; ?>
                            </a>
                        </div>
                    </div>
                    <?php
                        $url = Router::url('/', true);
                        $userId = $this->Session->read('Auth.User.id');
                    ?>
                    <ul class="sidebar-menu">
                        <li class="header">Menú Navegación</li>
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-pie-chart"></i> <span>Reportes</span> <i class="fa fa-angle-left pull-right"></i>
                            </a>
                            <ul class="treeview-menu">
                                <li data-original-title="N° de Servicios con Programas de Género: total; total x por ministerio; total nivel central/regiones" data-toggle="tooltip"><a href="<?php echo $url.'answer_work_programs/report_one'; ?>"><i class="fa fa-circle-o"></i> Reporte N° 1</a></li>
                                <li data-original-title="Tipo, N° y % de medidas de género: por Ministerio/Servicio; totales." data-toggle="tooltip"><a href="<?php echo $url.'answer_work_programs/report_two'; ?>"><i class="fa fa-circle-o"></i> Reporte N° 2</a></li>
                                <!--<li data-original-title="N° personas capacitadas en género por: Servicio; ministerio; estamento; tipo de capacitación (básica o avanzada). En todos los casos, por año y acumulado" data-toggle="tooltip"><a href=""><i class="fa fa-circle-o"></i> Repote N° 3</a></li>-->
                                <li data-original-title="N° y % de medidas aprobadas/No aprobadas: total, por Servicio; por Sector" data-toggle="tooltip"><a href="<?php echo $url.'answer_work_programs/report_four'; ?>"><i class="fa fa-circle-o"></i> Reporte N° 3 <br><span class="direct-chat-timestamp pull-left">(*) Este reporte, demora<br>un poco más de lo normal<br>en cargarse.</span></a></li><br><br><br>
                                <li data-original-title="Detalle, Actividades por Ministerio/Servicio" data-toggle="tooltip"><a href="<?php echo $url.'answer_work_programs/report_five'; ?>"><i class="fa fa-circle-o"></i> Reporte N° 4</a></li>
                            </ul>
                        </li>
                        <?php if ($groupId == '1'): ?>
                            <li class="treeview">
                                <a href="#">
                                    <i class="fa fa-dashboard"></i> <span>Dashboards</span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                <ul class="treeview-menu">
                                    <li><a href="<?php echo $url.'people/home'; ?>"><i class="fa fa-circle-o"></i> Administrador</a></li>
                                    <li><a href="<?php echo $url.'people/home_sector'; ?>"><i class="fa fa-circle-o"></i> Sector Ejecutor</a></li>
                                    <li><a href="<?php echo $url.'people/home_sector_validator'; ?>"><i class="fa fa-circle-o"></i> Sector Validador</a></li>
                                    <li><a href="<?php echo $url.'people/home_sectorist'; ?>"><i class="fa fa-circle-o"></i> Sectorialista</a></li>
                                    <li><a href="<?php echo $url.'people/home_sectorist_admin'; ?>"><i class="fa fa-circle-o"></i> Sectorialista<br> Administradora</a></li>
                                    <li><a href="<?php echo $url.'people/home_leadership'; ?>"><i class="fa fa-circle-o"></i> Jefatura División</a></li>
                                    <li><a href="<?php echo $url.'people/home_undersecretary'; ?>"><i class="fa fa-circle-o"></i> Subsecretaría</a></li>
                                    <li><a href="<?php echo $url.'people/home_ministry'; ?>"><i class="fa fa-circle-o"></i> Ministra</a></li>
                                    <li><a href="<?php echo $url.'people/home_ministerial_representative'; ?>"><i class="fa fa-circle-o"></i> Representante<br>Ministerial</a></li>
                                    <li><a href="<?php echo $url.'people/home_observer'; ?>"><i class="fa fa-circle-o"></i> Observador(a)</a></li>
                                </ul>
                            </li>    
                        <?php endif; ?>
                        <li class="treeview">
                            <a href="https://pmg.minmujeryeg.gob.cl/" target="_blank">
                                <i class="fa fa-history"></i> <span>Sistema PMG</span>
                            </a>
                        </li>
                        <li class="treeview">
                            <?php 
                                
                                /*if(($groupId == 2) OR ($groupId == 4)): //Sector Ejecutor/Validador
                                    $urlManual = $this->Html->url('/manual_sector');
                                elseif($groupId == 3): // Sectorialista Administrador
                                    $urlManual = $this->Html->url('/manual_sectoris_admin');
                                elseif($groupId == 5): // Sectorialista
                                    $urlManual = $this->Html->url('/manual_sectoris');
                                else:
                                    $urlManual = $this->Html->url('/manual');
                                endif;*/

                                $urlManual = $this->Html->url('/manual');
                            ?>
                            <a href="<?php echo $urlManual; ?>" target="_blank">
                                <i class="fa  fa-info-circle"></i> <span>Manual</span>
                            </a>
                        </li>
                        <li class="treeview">
                            <a href="#">
                                <i class="fa fa-gear"></i> <span>Opciones</span> <i class="fa fa-angle-left pull-right"></i>
                            </a>
                            <ul class="treeview-menu">
                                <li><a href="<?php echo $url.'users/edit/'.$this->Session->read('Auth.User.Person.id'); ?>"><i class="fa fa-circle-o"></i> Cambiar Clave</a></li>
                            </ul>
                        </li>
                        <li class="treeview">
                            <a href="<?php echo 'https://accounts.claveunica.gob.cl/api/v1/accounts/app/logout?redirect='.$url.'users/logout'; ?>">
                                <i class="fa fa-sign-out text-red"></i> <span>Cerrar Sesión</span>
                            </a>
                        </li>
                    </ul>
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- =============================================== -->

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Right side column. Contains the navbar and content of the page -->
                <section class="content-header">
                    <h1>
                        <?php //echo __('System'); ?> <?php //echo __('Memorandum'); ?>
                        <small> </small>
                    </h1>
                    <ol class="breadcrumb">
                        <?php echo $this->element('breadcrumbs'); ?>
                    </ol>
                </section>

                <section class="content">
                    <?php echo $this->Session->flash(); ?>
                    <?php echo $this->fetch('content'); ?>
                </section>
                <?php if(!$this->Session->read('Auth.User.Person.run')):?>
                    <div class="modal modal-primary" id="clave_unica" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title"><?php echo __('Activación Clave Única'); ?></h4>
                                </div>
                                <div class="modal-body">
                                    <div class="box-body table-responsive">

                                        <?php echo $this->Form->create('Person', array('url' => '/people/run', 'role' => 'form')); ?>
                                        <h4><?php echo __('Por favor, ingrese su RUN para poder activar el ingreso a través de Clave Única'); ?></h4>
                                        <fieldset>
                                            <div class="row">
                                                <div class="col-xs-5">
                                                    <?php echo $this->Form->input('run', array('class' => 'form-control', 'label' => __('RUN'), 'required' => true, 'maxlength' => 8)); ?>
                                                </div>
                                                <div class="col-xs-3">
                                                    <?php echo $this->Form->input('div', array('class' => 'form-control', 'label' => __('DV'), 'required' => true, 'readonly' => true)); ?>
                                                </div>
                                            </div>

                                        </fieldset><br>


                                    </div><!-- /.form -->

                                </div>
                                <div class="modal-footer">
                                    <?php 
                                        echo $this->Form->submit(__('Activar'), array('class' => 'btn btn-large submit btn-outline')); 
                                        echo $this->Form->end(); 
                                    ?>
                                </div>
                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>
                <?php endif; ?>
                <footer>
                    <?php echo $this->element('sql_dump'); ?>
                </footer>
            </div>
            <!-- /.content-wrapper -->

            <!-- Control Sidebar -->

            <!-- /.control-sidebar -->
            <!-- Add the sidebar's background. This div must be placed
        immediately after the control sidebar -->

        </div>
        <!-- ./wrapper -->
    </body>
    <div id="loader" class="modal fade" id="myModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="box box-warning box-solid">
                <div class="box-header">
                    <h3 class="box-title"><?php echo __('Estado de la Carga'); ?></h3>
                </div>
                <div class="box-body">
                    <h4><?php echo __('Se está cargando la información. Por favor, espere unos segundos...'); ?></h4>
                </div>

                <div style="text-align:center;font-size:40px">
                    <i class="fa fa-refresh fa-spin"></i>
                </div><br>

            </div>
        </div>
    </div>

</html>
<script>
    
    var clave_unica = '<?php echo $this->Session->read('Auth.User.Person.run'); ?>';
    
    if(clave_unica){
        //$('#clave_unica').modal('close');
    }else{
        $('#clave_unica').modal('show');
    }
    
    $('#PersonRun').keyup(function(e){
        
        var run = $(this).val();
        
        if (/\D/g.test(this.value)){
          // Filter non-digits from input value.
          this.value = this.value.replace(/\D/g, '');
        }
    });
    
    /////////////////////////////////////////////////
    
    var Fn = {
	// Valida el rut con su cadena completa "XXXXXXXX-X"
	validaRut : function (rutCompleto) {
		if (!/^[0-9]+[-|‐]{1}[0-9kK]{1}$/.test( rutCompleto ))
			return false;

		var digv	= tmp[1]; 
		var rut 	= tmp[0];
		if ( digv == 'K' ) digv = 'k' ;
		return (Fn.dv(rut) == digv );
	},
	
	// Calcula el dígito verificador
	dv : function(T){
		var M=0,S=1;
		for(;T;T=Math.floor(T/10))
			S=(S+T%10*(9-M++%6))%11;
		return S?S-1:'K';
	},
	
	// Valida que el número sea un entero
	validaEntero : function  ( value ) {
      var RegExPattern = /[0-9]+$/;
      return RegExPattern.test( value );
    },
	
    }


    // Implementación de la funcionalidad a la vista
    function imprime_dv () {

        // Traspasa el valor a número entero
        var numero = $("#PersonRun").val();

        // Valida que sea realmente entero
        if ( Fn.validaEntero ( numero )) {
            $("#PersonDiv").val( Fn.dv( numero ) );
        } else {
            $("#PersonDiv").val( "" );
        }
    }

    // Adiciona la ejecución de la acción al dejar de tipear en el campo
    $("#PersonRun").keyup( imprime_dv );

</script>