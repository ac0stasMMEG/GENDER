<?php echo $this->Html->css('../js/plugins/select2/select2.min'); ?>
<div class="row">
    <div class="col-xs-6 col-xs-offset-3">
		<div class="box box-primary">
			<div class="box-header">
			<h3 class="box-title"><?php echo __('Editar'); ?></h3>
			</div>
			<div class="box-body table-responsive">
		
			<?php echo $this->Form->create('Person', array('role' => 'form')); ?>
                <legend><?php echo __('Datos de la Persona'); ?></legend>
				<fieldset>
					<div class="form-group">
						<?php echo $this->Form->input('id', array('class' => 'form-control')); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('charge_id', array('class' => 'form-control select2', 'label' => __('Cargo'), 'empty' => __('Selecciona un dato, si corresponde ...'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('ministry_id', array('class' => 'form-control select2', 'label' => __('Servicio'), 'empty' => __('Selecciona un dato, si corresponde ...'), 'required' => true)); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('parent_id', array('class' => 'form-control select2', 'label' => __('Sectorialista'), 'empty' => __('Selecciona un dato, si corresponde ...'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('name', array('class' => 'form-control', 'label' => __('Nombres'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('lastname', array('class' => 'form-control', 'label' => __('Apellidos'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('email', array('class' => 'form-control', 'label' => __('E-mail'))); ?>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('phone', array('class' => 'form-control', 'label' => __('Teléfono'))); ?>
					</div><!-- .form-group -->  
				</fieldset>
                <legend><?php echo __('Datos del Usuario'); ?></legend>
                <fieldset>
                    <div class="form-group">
                        <?php 
                            echo $this->Form->hidden('User.id', array('class' => 'form-control', 'type' => 'text', 'value' => $this->request->data['User'][0]['id'])); 
                        
                            echo $this->Form->hidden('User.person_id', array('class' => 'form-control', 'type' => 'text', 'value' => $this->request->data['Person']['id'])); 
                        
                            echo $this->Form->input('User.group_id', array('class' => 'form-control', 'label' => __('Grupo'), 'empty' => 'Seleecione una opción...', 'required' => true, 'default' => $this->request->data['User'][0]['group_id'])); 
                        ?>
                    </div><!-- .form-group -->
                    <div class="form-group">
                        <?php echo $this->Form->input('User.username', array('class' => 'form-control', 'label' => __('Nombre de Usuario'), 'readonly' => true, 'value' => $this->request->data['Person']['email'])); ?>
                    </div><!-- .form-group -->
                    <div class="form-group">
                        <?php echo $this->Form->input('User.password', array('class' => 'form-control', 'label' => __('Clave'), 'value' => 'mmeg.2025', 'readonly' => false, 'after' => __('(*) La clave por defecto es <b>mmeg.2025</b>'))); ?>
                    </div><!-- .form-group -->
  
					<?php echo $this->Form->submit('Editar', array('class' => 'btn btn-large btn-primary')); ?>
                </fieldset>

						<?php echo $this->Form->end(); ?>

		</div><!-- /.form -->
			
	</div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->
<?php
	echo $this->Html->script('../js/plugins/select2/select2.full.min');
?>
<script>
    
    $(".select2").select2();

    $('#PersonEmail').on('blur', function() {
        $("#UserUsername").val($(this).val());
    });
    
</script>