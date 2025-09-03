
<div class="row">
    <div class="col-xs-6 col-xs-offset-3">
		<div class="box box-primary">
			<div class="box-header">
			<h3 class="box-title"><?php echo __('Edit Ministry'); ?></h3>
			</div>
			<div class="box-body table-responsive">
		
			<?php echo $this->Form->create('Ministry', array('role' => 'form')); ?>

				<fieldset>

					<div class="form-group">
						<?php echo $this->Form->input('id', array('class' => 'form-control')); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('parent_id', array('class' => 'form-control', 'empty' => '', 'label' => __('Ministerio'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('name', array('class' => 'form-control', 'label' => __('Servicio'))); ?>
					</div><!-- .form-group -->
                    <div class="form-group">
						<?php echo $this->Form->input('code', array('class' => 'form-control', 'label' => __('Código Indicador'))); ?>
					</div><!-- .form-group -->
                    <div class="form-group">
						<?php echo $this->Form->input('regional', array('class' => 'form-control', 'options' => $regional)); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('actived', array('class' => 'form-control', 'options' => $regional, 'label' => __('Activo'))); ?>
					</div><!-- .form-group -->

					<?php echo $this->Form->submit('Submit', array('class' => 'btn btn-large btn-primary')); ?>

				</fieldset>

						<?php echo $this->Form->end(); ?>

		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->