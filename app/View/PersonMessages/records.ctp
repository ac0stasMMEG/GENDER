
<div class="row">
    <div class="col-md-9 col-md-offset-1">
        <div class="box-header text-center">
            <h1 class="box-title"> <?php echo __('Historial de Comunicados'); ?> </h1>
        </div>
        <ul class="timeline">
            <?php foreach($messages as $message): ?>
                    <!-- timeline time label -->
                    <?php $bgColor = 'bg-blue'; ?>
                    <li class="time-label">
                        <span class="<?php echo $bgColor; ?>"><?php echo $message['MessageType']['name']; ?></span>
                    </li>
                    <!-- /.timeline-label -->
                    <?php
                        $datetime1 = new DateTime("now");
                        $datetime2 = new DateTime($message['PersonMessage']['created']);
                        $interval = $datetime1->diff($datetime2);
                    ?>  
                    <!-- timeline item -->
                    <li>
                        <i class="fa fa-volume-up bg-green"></i>
                        <div class="timeline-item">
                            <span class="time">
                                <i class="fa fa-clock-o"></i><?php echo $interval->format('%R%a días , %h horas y %i minutos'); ?></span>
                            <h3 class="timeline-header"><a href="#">Comunicador</a> envio un email</h3>
                            
                            <h3 class="timeline-header no-border">
                                <b><?php echo $message['Person']['name'].' '.$message['Person']['lastname']; ?></b>
                            </h3>
                        </div>
                    </li>
                    <!-- END timeline item -->
                    <!-- timeline item -->
                    <li>
                        <i class="fa fa-users bg-aqua"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header no-border">
                                <a href="#">Destinatario</a><br>
                                <b>
                                    <?php 
                                        $tos= str_replace(',', '<br>', $message['PersonMessage']['to']);
                                        echo $tos; 
                                    ?>
                                </b>
                            </h3>
                        </div>
                    </li>
                    <!-- END timeline item -->
                    <!-- timeline item -->
                    <li>
                        <i class="fa fa-envelope bg-yellow"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header no-border">
                                <a href="#">Mensaje: </a><?php echo $message['PersonMessage']['message']; ?>
                            </h3>
                        </div>
                    </li>
                    <!-- END timeline item -->
                    <!-- timeline item -->
                    <?php if(!empty($message['Attachment'][0]['name'])): ?>
                        <li>
                            <i class="fa fa-paperclip bg-purple"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header">
                                    <a href="#"><?php echo __('Incluye '.count($message['Attachment']).' archivo(s) adjunto(s)'); ?></a>
                                </h3>
                                <?php foreach($message['Attachment'] as $attachment): ?>
                                    <div class="timeline-body"><?php echo __('Nombre del archivo: ').'<b>'.$attachment['name'].'</b>'; ?></div>
                                    <div class="timeline-footer">
                                        <a class="btn btn-warning btn-flat btn-xs"target="_blank" href="<?php echo $this->Html->url('/files/'.$attachment['id'].'/'.$attachment['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                    </div>
                                <?php endforeach;?>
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
    </div>
    <!-- /#page-container .row-fluid -->
</div><?php //debug($messages); ?>