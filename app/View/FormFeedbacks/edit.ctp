<div class="row">
    <div class="col-md-12">
		<div class="box box-warning">
			<div class="box-header">
                 <h3 class="box-title"><?php echo $ministry['Ministry']['name']; ?></h3><br>
			     <h3 class="box-title"><?php echo __('Red de Expertas de Género - Retroalimentación Informe de avance Medidas de Género'); ?></h3>
			</div>
			<div class="box-body table-responsive">
            <?php if(!empty($measures)): ?>    
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th><?php echo __('N°'); ?></th>
                            <th><?php echo __('Medida'); ?></th>
                        <?php foreach($feedbacks as $id => $feedback): ?>
                            <th><?php echo $feedback['Feedback']['name']; ?></th>
                        <?php endforeach; ?>
                        </tr>    
                        <?php $j= 0; ?>
                        <?php foreach($measures as $num => $measure): ?>
                                <tr>
                                    <td><b><?php echo ++$num; ?></b></td>
                                    <td><b><?php echo $measure['WorkProgram']['question']; ?></b></td>
                                    <?php foreach($feedbacks as $i => $feedback): ?>
                                        <td>
                                            <?php
                                            
                                                $wpId = $measure['WorkProgram']['id'];
                                                $fbId = $feedback['Feedback']['id'];
                                            
                                                $options = ($i == 8) ? $criterions : $openings;
                                                $multiple = ($i == 8) ? true : false;
                                                $empty = ($i == 8) ? false : '...';
                                                $after = ($i == 8) ? '(*) Para seleccionar más de una opción, presione la tecla CTRL.' : null;
                                            
                                                ($i == 4) ? $options['No Aplica'] = 'No Aplica' : null;
                                                
                                                $id = @$values[$wpId][$fbId]['FormFeedback']['id'];
                                                $value = ($i == 8) ? explode('/', @$values[$wpId][$fbId]['FormFeedback']['name']) : @$values[$wpId][$fbId]['FormFeedback']['name'];
                                                $observation = @$values[$wpId][$fbId]['FormFeedback']['observation'];
                                            
                                                if($i < 6):
                                                    echo $openings[$value];	
												elseif(($i == 6) OR ($i == 7)):
													echo $value;	
                                                else:
                                                    $string=implode("<br>",$value);
													echo $string;
                                                endif;
                                            ?>
                                        </td>
                                        <?php $j++; ?>
                                    <?php endforeach;?>            
                                </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td class="text-center" colspan="11"><b><?php echo 'Apreciación general Sectorialista: informe de las medidas, notas metodológicas, medios de verificación si corresponde y recomendaciones.'; ?></b></td>
                        </tr>
                        <tr>
                            <td colspan="11">
                                <?php 
                                    echo $observation; 
                                ?>
                            </td>
                        </tr>
                    </table><br>
                    <div class="box-tools pull-left">
                        <?php echo $this->Html->link(__('Volver'), array('controller' => 'form_feedbacks', 'action' => 'index_feedback'), array('class' => 'btn btn-warning', 'escape' => false)); ?>
                    </div>     
                    <div class="box-tools pull-right">
					   <?php //echo $this->Form->submit('Guardar', array('class' => 'btn btn-large btn-warning')); ?>
                    </div>    
                <?php else: ?>
                    <table class="table table-bordered table-striped">
                        <tr>
                            <td class="text-center"><?php echo __('Sin Informacion'); ?></td>
                        </tr>
                <?php endif; ?>
		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->   