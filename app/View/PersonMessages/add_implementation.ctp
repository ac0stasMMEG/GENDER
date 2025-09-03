<style>
    #message_box {
        overflow:scroll;
        overflow-x:hidden;
        max-height:700px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="box-header text-center">
            <h1 class="box-title"> <?php echo __('Historial de Aprobaciones - Implementación'); ?> </h1>
        </div>
    </div>
</div>    
<div class="row">
    
    <div class="col-md-9 col-md-offset-1" id="message_box">
        <?php 
            $groupId = $this->Session->read('Auth.User.group_id');
            if($messages): //debug($messages);
        ?>
        <ul class="timeline">
            <?php foreach($messages as $message): ?>
                
                    <!-- timeline time label -->
                    <?php
                        $bgColor = 'bg-blue'; 
                        $classForm = null;
                            
                        if($message['MessageType']['id'] == '61ae1bd6-9854-402a-a1b0-321085ff8141'):
                            $bgColor = 'bg-green'; 
                        elseif($message['MessageType']['id'] == '61ae1bdd-f134-493c-9640-321085ff8141'):
                            $bgColor = 'bg-red'; 
                        elseif($message['MessageType']['id'] == '62a9f96e-f970-48c8-8957-4ac485ff8141'):
                            $bgColor = 'bg-yellow'; 
                            $classForm = 'text-muted well well-sm no-shadow';
                        endif;
                    
                        $datetime1 = new DateTime("now");
                        $datetime2 = new DateTime($message['PersonMessage']['created']);
                        $interval = $datetime1->diff($datetime2);
                    ?>  
                    <li class="time-label">
                        <span class="<?php echo $bgColor; ?>">
                            <?php echo $message['MessageType']['name']; ?>
                        </span>
                    </li>
                    <!-- /.timeline-label -->
                     <!-- timeline item -->
                    <li>
                        <i class="fa fa-user bg-green"></i>
                        <div class="timeline-item">
                            <span class="time">
                                <i class="fa fa-clock-o"></i> <?php echo $interval->format('%R%a días , %h horas y %i minutos'); ?>
                            </span> 
                            <h3 class="timeline-header no-border">
                                <a>Mensaje de: </a><b><?php echo $message['Person']['name'].' '.$message['Person']['lastname']; ?></b>  
                            </h3> 
                        </div>
                    </li>
                    <!-- END timeline item -->
                    <!-- timeline item -->
                    <li>
                        <i class="fa fa-envelope bg-blue"></i>
                        <div class="timeline-item">
                            <span class="time">
                                <i class="fa fa-calendar"></i> <?php echo $message['PersonMessage']['created']; ?>
                            </span> 
                            <h3 class="timeline-header">
                                <a>Mensaje:</a>
                            </h3>
                            <div class="timeline-header no-border">
                                <div class="<?php echo $classForm; ?>">
                                    <?php echo $message['PersonMessage']['message']; ?>
                                </div>
                            </div>
                            <div class="timeline-header">
                                <?php 
                                    if ($message['PersonMessage']['message_type_id'] == '62a9f96e-f970-48c8-8957-4ac485ff8141'): //Ficha Asistencia Técnica 
                                        echo $this->Html->link(__('Ver (PDF)'), array('action' => 'pdf', $message['PersonMessage']['id'], $period, 'ext' => 'pdf'), array('class' => 'btn btn-primary', 'escape' => false, 'title' => __('Ficha Asistencia Técnica (PDF)'), 'data-toggle' => 'tooltip', 'target' => '_blank'));

                                        if(($groupId == 1) OR ($groupId == 3)): //debug($serviceId);
                                            if(!empty($message['TechnicalAssistance']['id'])):
                                                echo $this->Html->link(__('Editar'), array('controller' => 'technical_assistances', 'action' => 'edit', $message['TechnicalAssistance']['id'], $serviceId), array('class' => 'btn btn-success', 'escape' => false, 'title' => __('Editar Ficha Asistencia Técnica'), 'data-toggle' => 'tooltip'));
                                            else:
                                                echo __('Ficha Asistencia Técnica <b>no creada</b>. Por favor, contactarse con soporte.');
                                            endif;
                                        endif;

                                    endif; 
                                ?>
                            </div>
                        </div>
                    </li>
                    <!-- END timeline item -->
                    <!-- timeline item -->
                    <li>
                        <i class="fa fa-user bg-aqua"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header no-border">
                                <a>Destinatario:</a> <b><?php echo $message['PersonMessage']['to']; ?></b>
                            </h3>
                        </div>
                    </li>
                    <!-- END timeline item -->
                    <!-- timeline item -->
                    <?php if($message['Attachment']): ?>
                        <li>
                            <i class="fa fa-paperclip bg-yellow"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header">
                                    <a><?php echo __('Usted tiene '.count($message['Attachment']).' archivo(s) adjunto(s)'); ?></a>
                                </h3>
                                <?php foreach($message['Attachment'] as $attach): ?>
                                    <div class="timeline-body"><?php echo __('Nombre del archivo: ').'<b>'.$attach['name'].':</b>'; ?></div>
                                    <div class="timeline-footer">
                                        <a class="btn btn-warning btn-flat btn-xs"target="_blank" href="<?php echo $this->Html->url('/files/'.$attach['id'].'/'.$attach['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </li>
                    <?php endif;?>
                    <!-- END timeline item -->  
            <?php endforeach; ?>
                <li>
                    <i class="fa fa-clock-o bg-gray"></i>
                </li>
                <li></li>
            </ul>
        <?php endif; ?>    
    </div>
    <!-- /#page-container .row-fluid -->
</div><?php //debug($messages); ?>
<section class="content-header"></section>
<div class="row">
    <div class="col-md-12">
        <div class="box box-warning">
            <div class="box-header">
                <h3 class="box-title"> <?php echo __('Nuevo Mensaje'); ?> </h3>
            </div>
            <div class="box-body table-responsive"> <?php echo $this->Form->create('PersonMessage', array('role' => 'form', 'type' => 'file')); ?> <fieldset>
                    <?php 
                        echo $this->Form->hidden('period_id', array('class' => 'form-control', 'type' => 'text', 'value' => $periodId)); 

                        echo $this->Form->hidden('ministry_id', array('class' => 'form-control', 'type' => 'text', 'value' => $serviceId)); 

                        echo $this->Form->hidden('person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $this->Session->read('Auth.User.Person.id')));

                        echo $this->Form->hidden('phase', array('class' => 'form-control', 'type' => 'text', 'value' => 2)); 
                    ?>
                    <!-- .form-group -->
                    <div class="row">

                        <div class="col-md-4"></div>  
                        <div class="col-md-4">
                            <div class="form-group"> <?php echo $this->Form->input('services', array('class' => 'form-control', 'label' => __('Servicios:'), 'options' => $ministryListName, 'empty' => 'Seleccione un servicio...', 'default' => $serviceId)); ?> </div>
                        </div> 
                        <div class="col-md-4"></div> 
                    </div><hr>
                    <!-- .form-group -->
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <?php
                                    
                                    $info = '<b>Programa Enviado a Formalización: </b> Define la fecha en la cual el encargada/o de PMG y Jefa/e de Servicio envia a formalización el programa de trabajo, dicha aprobación se vera reflejada en el programa de trabajo (PDF)<br><br>
                                    <b>Programa de Trabajo Aprobado: </b> Indica que el programada de Trabajo ha sido revisado y cumple con el formato establecido. Dicho estado, solo será utilizado por el perfil de Sectorialista.';

                                    echo $this->Form->input('message_type_id', array('options' => $messageTypes, 'class' => 'form-control', 'label' => __('Tipo Mensajes'), 'empty' => __('Seleccione una opción...'), 'after' => '(*) '.$info)); 
                                ?>
                            </div>
                        </div>  
                        <div class="col-md-4">
                            <div class="form-group"> <?php echo $this->Form->input('to', array('class' => 'form-control', 'label' => __('Para:'), 'options' => $to, 'required' => true, 'multiple' => 'multiple', 'after' => '(*) Presion CTRL para seleccionar mas de una opción.')); ?> </div>
                        </div> 
                        <div class="col-md-4">
                            <div class="form-group"> <?php echo $this->Form->input('Attachment.data.', array('class' => 'form-control', 'label' => __('¿Deseas adjuntar uno o más archivos?'), 'type' => 'file', 'multiple', 'required' => false, 'after' => __('(*) Para seleccionar más de un archivo, debes dejar presionada la tecla CTRL al momento de escogerlos. <br> (**) El peso máximo por archivo es de 10 MB.'))); ?> </div>
                        </div> 
                    </div>    
                    <!-- .form-group -->
                    <div class="row">      
                        <div class="col-md-3"></div>
                        <div class="col-md-6" id="technical">
                            <div class="box-header">
                                <h3 class="box-title"> <?php echo __('Ficha Asistencia Técnica'); ?> </h3>
                            </div>
                            <div class="box box-warning">
                                <div class="box-body">
                                    <div class="form-group">
                                        <?php 
                                            echo $this->Form->input('TechnicalAssistance.meet_date', array('type' => 'text', 'class' => 'form-control dateform', 'label' => __('Fecha Reunión'), 'required' => false, 'readonly' => true, 'value' => (@$technicalAssistance['TechnicalAssistance']['meet_date']) ? : NULL)); 
                                        ?> 
                                    </div>
                                    <div class="form-group">
                                        <?php echo $this->Form->input('TechnicalAssistance.assistants', array('class' => 'form-control', 'label' => __('Asistentes'), 'required' => false, 'type' => 'textarea', 'value' => (@$technicalAssistance['TechnicalAssistance']['assistants']) ? : NULL)); ?> 
                                    </div>
                                    <div class="form-group">
                                        <?php echo $this->Form->input('TechnicalAssistance.target', array('class' => 'form-control', 'label' => __('Objetivo Reunión'), 'required' => false, 'type' => 'textarea', 'value' => (@$technicalAssistance['TechnicalAssistance']['target']) ? : NULL)); ?> 
                                    </div>
                                    <div class="form-group">
                                        <?php //echo $this->Form->input('TechnicalAssistance.technical_assistance', array('class' => 'form-control', 'label' => __('Asistencia Técnica'), 'required' => false, 'type' => 'textarea', 'value' => (@$technicalAssistance['TechnicalAssistance']['technical_assistance']) ? : NULL)); ?> 
                                        
                                        <?php //LIMITE DE 6000 CARACTERES -> CORRECTA GENERACIÓN DE PDF
                                        echo $this->Form->input('TechnicalAssistance.technical_assistance', array('class' => 'form-control', 'label' => __('Asistencia Técnica'), 'required' => false, 'type' => 'textarea', 'maxlength' => '6000', 'value' => (@$technicalAssistance['TechnicalAssistance']['technical_assistance']) ? : NULL)); ?>
                                    </div>
                                    <div class="form-group">
                                        <?php echo $this->Form->input('TechnicalAssistance.observation', array('class' => 'form-control', 'label' => __('Observaciones y Acuerdos'), 'required' => false, 'type' => 'textarea', 'maxlength' => '6000', 'value' => (@$technicalAssistance['TechnicalAssistance']['observation']) ? : NULL)); ?> 
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                    <div class="form-group">
                        
                        <?php echo $this->Form->input('message', array('class' => 'form-control', 'label' => __('Mensaje'), 'required' => true)); ?> 
                    </div>
                    <!-- .form-group -->
                <div class="box-tools pull-right">
                    <?php echo $this->Form->submit('Enviar', array('class' => 'btn btn-large btn-primary')); ?>
                </div>    
                </fieldset> <?php echo $this->Form->end(); ?> </div>
            <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>
    <!-- /#page-container .row-fluid -->
</div>
<?php 
    $url = Router::url('/', true);
    
	echo $this->Html->script('../js/plugins/datepicker/locales/bootstrap-datepicker.es');
?>
<script>
    
    $("#message_box").animate({ scrollTop: $('#message_box').prop("scrollHeight")}, 1000);
    
    $('input[type="file"]').on('change', function(){
        
        var size = 0;
        
        for (let i = 0; i < this.files.length; i++) { 
            size += this.files[i].size;
        }
        
        size = size / Math.pow(1024,2);
        
        if ($( this ).val() != '') {
            if(size < 10){
         
            }else{
                $('.modal-title').text('<?php echo __('Alerta'); ?>');
                $('.modal-body').html("<?php echo __('Este archivo supera el peso máximo permitido (10 MB)'); ?>");
                $("#myModalFrame").modal();    
                $( this ).val('');
            }
        }
    });
    
    $('#PersonMessageMessageTypeId').change(function() {
        
        var id = $(this).val();
        
        if(id == '62a9f96e-f970-48c8-8957-4ac485ff8141'){
            $('#technical').css('display','block');
        }else{
            //CKEDITOR.instances['PersonMessageMessage'].setData('');
            $('#technical').css('display','none');
        }
    });
    
    // Editor
    
    $(function () {   
        editor = CKEDITOR.replace('PersonMessageMessage')
        editor.addCommand("mySimpleCommand", {
            exec: function(edt) {
                editor.setData('');
            }
        });
        editor.ui.addButton('DeleteButton', {
            command: 'mySimpleCommand',
            toolbar: 'delete',
            label: 'Eliminar Contenido',
        });
    });

    $(function(){
      $('#PersonMessageServices').on('change', function () {
          var url = <?php echo json_encode($url.'person_messages/add_implementation/'.$period.'/')?>;
          var id = $( "#PersonMessageServices option:selected" ).val();
          if (url) { // require a URL
              window.location = url+id; // redirect
          }
          return false;
      });
    });

    // Fecha
    
    $('body').on('keypress keyup blur focus', '.dateform', function(e){
        $(this).datepicker(
            { 
                language: 'es', 
                format: 'yyyy-mm-dd', 
                weekStart:'1' 
            }
        );
    });

    // Ficha Asistencia Técnica

    $( document ).ready(function() {
        $('#technical').css('display','none');
    });
    
</script>