<div class="row">
	<div class="col-xs-6 col-xs-offset-3">
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php echo __('Editar Ficha Asistencia Técnica'); ?></h3>
			</div>
			<div class="box-body table-responsive">

				<?php echo $this->Form->create('TechnicalAssistance', array('role' => 'form')); ?>

				<fieldset>

					<div class="form-group">
						<?php echo $this->Form->input('id', array('class' => 'form-control')); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('meet_date', array('class' => 'form-control', 'label' => __('Fecha Reunión'), 'type' => 'text')); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('assistants', array('class' => 'form-control', 'label' => __('Asistentes'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('target', array('class' => 'form-control', 'label' => __('Objetivo Reunión'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('technical_assistance', array('class' => 'form-control', 'label' => __('Asistencia Técnica'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('observation', array('class' => 'form-control', 'label' => __('Observación'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('created', array('class' => 'form-control', 'label' => __('Fecha Creación'), 'type' => 'text')); ?>
					</div><!-- .form-group -->

					<?php echo $this->Form->submit('Editar', array('class' => 'btn btn-large btn-primary')); ?>

				</fieldset>

				<?php echo $this->Form->end(); ?>

			</div><!-- /.form -->

		</div><!-- /#page-content .col-sm-9 -->

	</div><!-- /#page-container .row-fluid -->