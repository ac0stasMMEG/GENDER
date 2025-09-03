
<div class="row">
    <div class="col-xs-6 col-xs-offset-3">
		<div class="box box-primary">
			<div class="box-header">
			<h3 class="box-title"><?php echo __('Editar Periodo de la Fase'); ?></h3>
			</div>
			<div class="box-body table-responsive">
		
			<?php echo $this->Form->create('PeriodPhase', array('role' => 'form')); ?>

				<fieldset>

				    <div class="form-group">
						<?php echo $this->Form->input('id', array('class' => 'form-control')); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('phase_id', array('class' => 'form-control', 'disabled' => true, 'label' => 'Fase')); ?>
					</div><!-- .form-group -->
					<div class="form-group">
                        <div class="row">
                            <div class="col-lg-6 col-xs-6">
                                <?php 
                                    echo $this->Form->input('start.month', array('class' => 'form-control', 'label' => __('Inicio'), 'dateFormat' => 'M', 'options' => $months, 'default' => $monthStart));
                                    
                                    echo $this->Form->input('start', array('class' => 'form-control', 'label' => '-', 'dateFormat' => 'D'));
                                    
                                    echo $this->Form->input('start', array('class' => 'form-control', 'label' => '-', 'dateFormat' => 'Y', 'minYear' => '2021', 'maxYear' => date('Y') + 3)); 
                                ?>
                            </div><!-- .form-group -->
                            <div class="col-lg-6 col-xs-6">
                              <?php 
                                    echo $this->Form->input('end.month', array('class' => 'form-control', 'label' => __('Termino'), 'dateFormat' => 'M', 'options' => $months, 'default' => $monthEnd));
                                    
                                    echo $this->Form->input('end', array('class' => 'form-control', 'label' => '-', 'dateFormat' => 'D'));
                                    
                                    echo $this->Form->input('end', array('class' => 'form-control', 'label' => '-', 'dateFormat' => 'Y', 'minYear' => '2021', 'maxYear' => date('Y') + 3)); 
                                ?>
                           </div><!-- .form-group -->
                        </div>    
                    </div>

					<?php echo $this->Form->submit('Enviar', array('class' => 'btn btn-large btn-primary')); ?>

				</fieldset>

						<?php echo $this->Form->end(); ?>

		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->