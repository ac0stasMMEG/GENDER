<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<?php 
    $massive = ($levelId == '62866368-4068-419d-9b80-1d4085ff8141') ? false : true;
?>
<?php if($massive): ?>
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <!-- Widget: user widget style 1 -->
            <div class="box box-widget">
                <!-- Add the bg color to the header using any of the bg-* classes -->
                <div class="widget-user-header bg-primary">
                    <h3 class="widget-user-username text-center"><?php echo __('Acciones Masivas'); ?></h3>
                </div>
                <div class="box-footer">
                    <div class="row">
                        <div class="col-sm-4 border-right">
                            <div class="description-block">
                                <?php echo $this->Form->button('Seleccionar', array('class' => 'btn btn-primary', 'id' => 'select_checkbox', 'title' => __('Ver informe de opinión técnica - PDF'))); ?>
                            </div>
                            <!-- /.description-block -->
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 border-right">
                            <div class="description-block">
                                <?php echo $this->Form->button('Favorable', array('class' => 'btn btn-primary massive_ok', 'data-toggle' => 'modal',  'data-target' => '#myModalApproved', 'disabled' => true)); ?>
                            </div>
                            <!-- /.description-block -->
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4">
                            <div class="description-block">
                                <?php echo $this->Form->button('No Favorable', array('class' => 'btn btn-primary massive_no_ok', 'data-toggle' => 'modal',  'data-target' => '#myModalApproved', 'disabled' => true)); ?>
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
    </div>
<?php endif; ?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Listado de Servicios'); ?></h3>
                
                <div class="box-tools pull-right">
                    <?php echo $this->Form->button(__('<i class="glyphicon glyphicon-save"></i> Descarga Masiva (IOT)'), array('class' => 'btn btn-primary download', 'data-toggle' => 'modal',  'data-target' => '#myModalDownload', 'title' => __('Este proceso puede demora unos minutos. Por favor, espere a que el proceso termine.'))); ?>

                    <?php echo $this->Form->button(__('<i class="glyphicon glyphicon-save"></i> Descarga Masiva (IOT) - DIPRES'), array('class' => 'btn btn-primary download_dipres', 'data-toggle' => 'modal',  'data-target' => '#myModalDownload', 'title' => __('Este proceso puede demora unos minutos. Por favor, espere a que el proceso termine.'))); ?>
            </div>
            </div>	
                <div class="box-body table-responsive">
                    <table id="FormEvaluations" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center"><?php echo ($massive) ? __('Seleccionar') : __('Nro'); ?></th>
                                <th class="text-center"><?php echo __('Periodo'); ?></th>
                                <th class="text-center"><?php echo __('Servicios'); ?></th>
                                <th class="text-center"><?php echo __('Encargado'); ?></th>
                                <th class="text-center"><?php echo __('Cargo'); ?></th>
                                <th class="text-center"><?php echo __('Sectorialista'); ?></th>
                                <th class="text-center"><?php echo __('Estado'); ?></th>
                                <th class="text-center"><?php echo __('Acciones'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($services as $count => $service): ?>
                                <tr>
                                    <td class="text-center">
                                        <?php
                                            $status = $this->requestAction('approvals/search_status/'.$service['Ministry']['id'].'/'.$year);  //debug($status);
                                        
                                            if(!$massive):
                                                echo ($count + 1);
                                            else:
                                                if($levelId == "6286637b-f44c-43eb-9520-1d4085ff8141"): // Jefa Departamento

                                                        if(($status['62866368-4068-419d-9b80-1d4085ff8141'] === '1') OR ($status['62866368-4068-419d-9b80-1d4085ff8141'] === '0')):
                                                            echo ($massive) ? $this->Form->input('name', array('class' => '', 'label' => false, 'type' => 'checkbox', 'id' => $service['Ministry']['id'])) : ++$count;     
                                                        endif;   
                                                elseif($levelId == "62866383-d7e0-424a-9014-1d4085ff8141"): // Subsecretaria

                                                    if(($status['6286637b-f44c-43eb-9520-1d4085ff8141'] === '1') OR ($status['6286637b-f44c-43eb-9520-1d4085ff8141'] === '0')):
                                                            echo ($massive) ? $this->Form->input('name', array('class' => '', 'label' => false, 'type' => 'checkbox', 'id' => $service['Ministry']['id'])) : ++$count;   
                                                    endif; 
                                                endif;
                                            endif;
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo h($year); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo h($service['Ministry']['name']); 
                                        //debug($service);exit;
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo h(@$service['Person'][0]['name'].' '.@$service['Person'][0]['lastname']); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo h(@$service['Person'][0]['Charge']['name']); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo h(@$service['Person'][0]['ParentPerson']['name'].' '.@$service['Person'][0]['ParentPerson']['lastname']); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($status[$levelId] === '1'): ?>
                                            <span data-toggle="tooltip" title="" class="badge bg-green" data-original-title="Favorable">Favorable</span>
                                        <?php elseif($status[$levelId] === '0'): ?>
                                            <span data-toggle="tooltip" title="" class="badge bg-red" data-original-title="No Favorable">No Favorable</span>
                                        <?php else: ?>
                                            <span data-toggle="tooltip" title="" class="badge bg-yellow" data-original-title="Pendiente">Pendientes</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center" style="width:30%">
                                        <div class="btn-group">
                                            <?php 
                                            
                                                $favorable = $this->Form->button('Favorable', array('class' => 'btn btn-primary ok', 'data-toggle' => 'modal',  'data-target' => '#myModalApproved', 'id' => $service['Ministry']['id']));
                                            
                                                $iot = $this->Html->link(__('Ver IOT'), array('action' => 'pdf/'.$service['Ministry']['id'], 'ext' => 'pdf'), array('class' => 'btn btn-primary', 'escape' => false, 'title' => __('Ver informe de opinión técnica - PDF'), 'data-toggle' => 'tooltip', 'target' => '_blank'));
                                                /*$iot = $this->Html->link(__('Ver IOT'), array('action' => 'pdf/'.$service['Ministry']['code'], 'ext' => 'pdf'), array('class' => 'btn btn-primary', 'escape' => false, 'title' => __('Ver informe de opinión técnica - PDF'), 'data-toggle' => 'tooltip', 'target' => '_blank'));*/
                                            
                                                $notFavorable = $this->Form->button('No Favorable', array('class' => 'btn btn-primary no_ok', 'data-toggle' => 'modal',  'data-target' => '#myModalApproved', 'id' => $service['Ministry']['id']));
                                                
                                                if($levelId == "62866368-4068-419d-9b80-1d4085ff8141"): // Punto Focal
                                                    echo $favorable.$iot.$notFavorable; 
                                                elseif($levelId == "6286637b-f44c-43eb-9520-1d4085ff8141"): // Jefa Departamento
                                            
                                                    if(($status['62866368-4068-419d-9b80-1d4085ff8141'] === '1') OR ($status['62866368-4068-419d-9b80-1d4085ff8141'] === '0')):
                                                        echo $favorable.$iot.$notFavorable; 
                                                    else:
                                                        echo $iot;    
                                                    endif;   
                                                    
                                                elseif($levelId == "62866383-d7e0-424a-9014-1d4085ff8141"): // Subsecretaria
                                                    
                                                    if(($status['6286637b-f44c-43eb-9520-1d4085ff8141'] === '1') OR ($status['6286637b-f44c-43eb-9520-1d4085ff8141'] === '0')):
                                                        echo $favorable.$iot.$notFavorable;  
                                                    else:
                                                        echo $iot;    
                                                    endif; 
                                                        
                                                endif; 
                                            
                                                echo $this->Html->link('Historial', array('controller' => 'approvals', 'action' => 'view', $service['Ministry']['id'], $year, $levelId), array('class' => 'btn btn-primary', 'escape' => false, 'title' => __('Historial de Aprobaciones'), 'data-toggle' => 'tooltip'));
                                            
                                            ?>
                                        </div>    
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div><!-- /.table-responsive -->
            </div><!-- /.index -->
	</div><!-- /#page-content .col-sm-9 -->
</div><!-- /#page-container .row-fluid -->
<div class="modal modal-primary" id="myModalApproved" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><?php echo __('Aprobación'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="box-body table-responsive">
		
                <?php echo $this->Form->create('Approval', array('url' => '/approvals/add', 'role' => 'form')); ?>

                    <fieldset>
                        <div class="form-group">
                            <?php echo $this->Form->hidden('Data.level_id', array('class' => 'form-control', 'label' => __('Servicio'), 'value' => $levelId)); ?>
                            <?php echo $this->Form->input('ministry_id', array('class' => 'form-control', 'label' => __('Servicio'), 'disabled' => true, 'multiple' => true)); ?>
                        </div><!-- .form-group -->
                        <div class="form-group">
                            <?php echo $this->Form->input('level_id', array('class' => 'form-control', 'label' => __('Nivel Aprobación'), 'default' => $levelId, 'disabled' => true)); ?>
                        </div><!-- .form-group -->
                        <div class="form-group">
                            <?php echo $this->Form->input('period', array('class' => 'form-control', 'value' => $year, 'label' => __('Periodo'), 'readonly' => true)); ?>
                        </div><!-- .form-group -->
                        <div class="form-group">
                            <?php echo $this->Form->input('approved', array('class' => 'form-control', 'options' => $approve, 'label' => __('Tipo Aprobación'), 'disabled' => true)); ?>
                        </div><!-- .form-group -->
                        <div class="form-group">
                            <?php echo $this->Form->input('observation', array('class' => 'form-control', 'label' => __('Observación'), 'required' => true)); ?>
                        </div><!-- .form-group -->

                        <?php echo $this->Form->submit(__('Enviar'), array('class' => 'btn btn-large submit btn-outline pull-left')); ?>

                    </fieldset>

						<?php echo $this->Form->end(); ?>

		      </div><!-- /.form -->

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-option btn-outline pull-right" data-dismiss="modal"><?php echo __('Cerrar'); ?></button>
            </div>
        </div>
    <!-- /.modal-content -->
    </div>
  <!-- /.modal-dialog -->
</div>
<div class="modal" id="myModalDownload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><?php echo __('Descarga Masiva (IOT)'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-striped" id="servicesTable">
                        <tr>
                            <th><?php echo __('Nro'); ?></th>
                            <th><?php echo __('Servicio'); ?></th>
                            <th><?php echo __('Estado'); ?></th>
                        </tr>
                        <?php foreach($services as $num => $service): ?>
                            <?php //if ($num == 5) break;?>
                        <tr>
                            <td><?php echo ++$num; ?></td>
                            <td><?php echo $service['Ministry']['name']; ?></td>
                            <td>
                                <span class="progress-number <?php echo 'span_'.$service['Ministry']['id']; ?>" id="<?php echo $service['Ministry']['id']; ?>"><b>0%</b></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
		        </div><!-- /.form -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-option btn-outline pull-right" data-dismiss="modal"><?php echo __('Cerrar'); ?></button>
            </div>
        </div>
    <!-- /.modal-content -->
    </div>
  <!-- /.modal-dialog -->
</div>

<?php
	echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
    
    $('input[type="checkbox"]').change(function(){ 
        var checked = false
        $("input[type=checkbox]:checked").each(function () {
            checked = !$(this).data('checked');
        });
        
        $(".massive_ok, .massive_no_ok").prop("disabled", !checked);
    });
    
    //////////// Botón Seleccionar Masivo ////////////////////////////////
    
    $("#select_checkbox").click(function(){
        //$("input[type=checkbox]").prop("checked", true);
        var checked = !$(this).data('checked');
        
        $('input:checkbox').prop('checked', checked);
        $(this).text(checked ? 'Deseleccionar' : 'Seleccionar' )
        $(this).data('checked', checked);
        
        $(".massive_ok, .massive_no_ok").prop("disabled", !checked);
        
    });
    
    ///////// Selector Masivo Favorable/No Favorable /////////////////////
    
    $(".massive_ok").click(function() {
        var checkbox = [];
        var count = 0;
        
        $("#ApprovalMinistryId").children('option').hide();
        
        $("input[type=checkbox]:checked").each(function () {
            
            count = count + 1;
            
            $("#ApprovalMinistryId option[value='" + $(this).attr("id") + "']").prop("selected", "selected").show();
        });
        
        $("label[for = ApprovalMinistryId]").text("Servicio(s) (seleccionados "+ count +")");

        $("#ApprovalApproved").val(1).change();
        $('#ApprovalMinistryId').prop('multiple', true);
        
    });
    
    $(".massive_no_ok").click(function() {
        
        var  checkbox = [];
        var count = 0;
        
        $("#ApprovalMinistryId").children('option').hide();
        
        $("input[type=checkbox]:checked").each(function () {
            
            count = count + 1;
            
            $("#ApprovalMinistryId option[value='" + $(this).attr("id") + "']").prop("selected", "selected").show();
        });
        
        $("label[for = ApprovalMinistryId]").text("Servicio(s) (seleccionados "+ count +")");
        
        $("#ApprovalApproved").val(0).change();
        $('#ApprovalMinistryId').prop('multiple', true);
    });
    
    ///////////////////////////////////////////////
    
    $(".ok").click(function() {
        
        var id = $(this).attr('id');
        
        $("#ApprovalMinistryId").val(id).change();
        $("#ApprovalApproved").val(1).change();
        $('#ApprovalMinistryId').prop('multiple', false);
        $("label[for = ApprovalMinistryId]").text("Servicio");
    });
    
    $(".no_ok").click(function() {
        
        var id = $(this).attr('id');
        
        $("#ApprovalMinistryId").val(id).change();
        $("#ApprovalApproved").val(0).change();
        $('#ApprovalMinistryId').prop('multiple', false);
        $("label[for = ApprovalMinistryId]").text("Servicio");
    });

    $(".download").click(function() {
        var base_url = window.location.origin;
        const arr = [];
        var num = 0;
        $("#servicesTable tr").each(function () {
            var id = $(this).children('td:eq(2)').find("span").attr('id');
            if (id) { 
                arr[num] = id;
                num++;
            }
        });
   
        function loop(i){
            if (i<arr.length){
                setTimeout(function(){
    
                    url_file = base_url +'/form_evaluations/pdf/'+arr[i]+'/1.pdf';
                    window.open(url_file, '_blank');
                    
                    $('.span_'+ arr[i]).html('<b>100%<b>').trigger('change'); 

                    i++;
                    loop(i);

                },3000);
            }
        }

        loop(0);
    });

    $(".download_dipres").click(function() {
        var base_url = window.location.origin;
        const arr = [];
        var num = 0;
        $("#servicesTable tr").each(function () {
            var id = $(this).children('td:eq(2)').find("span").attr('id');
            if (id) { 
                arr[num] = id;
                num++;
            }
        });
   
        function loop(i){
            if (i<arr.length){
                setTimeout(function(){
    
                    url_file = base_url +'/form_evaluations/pdf/'+arr[i]+'/1/1.pdf';
                    window.open(url_file, '_blank');
                    
                    $('.span_'+ arr[i]).html('<b>100%<b>').trigger('change'); 

                    i++;
                    loop(i);

                },3000);
            }
        }

        loop(0);
    });
    
    $('form').on('submit', function(){
        $('select').removeAttr('disabled');
    });
    
    $(function() {
        $("#FormEvaluations").dataTable({
            "aaSorting": [],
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
        });
    });
</script>