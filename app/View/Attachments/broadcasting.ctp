<?php
    echo $this->Html->css('../js/plugins/tag-it/jquery.tagit');
    echo $this->Html->css('../js/plugins/tag-it/tagit.ui-zendesk');
?>
<div class="row">
    <div class="col-md-9 col-md-offset-1">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Enviar Difusión'); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link(__('Historial'), array('controller' => 'person_messages', 'action' => 'index'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
            </div>
            <div class="box-body table-responsive">

                <?php echo $this->Form->create('Attachment', array('role' => 'form', 'type' => 'file')); ?>

                <fieldset>

                    <div class="form-group">
                        <?php echo $this->Form->input('recipients', array('class' => 'form-control tag-it-one', 'label' => __('Destinatarios'), 'required' => true)); ?>
                    </div><!-- .form-group -->
                    <div class="form-group">
                        <?php echo $this->Form->input('Attachment.data.attachment_type_id', array('class' => 'form-control', 'label' => __('Tipo de Adjunto'), 'empty' => __('Seleccione una opción ...'), 'required' => true)); ?>
                    </div><!-- .form-group -->
                    <div class="form-group">
                        <?php echo $this->Form->input('description', array('class' => 'form-control', 'cols' => 2, 'label' => __('Mensaje'), 'required' => true)); ?>
                    </div><!-- .form-group -->

                    <div class="form-group">
                        <?php echo $this->Form->input('data', array('class' => 'form-control', 'label' => __('Seleccione un archivo'), 'after' => __('(*) Peso maximo del archivo es de 10 MB.'))); ?>
                    </div><!-- .form-group -->
                    <div class="box-tools pull-right">
                        <?php echo $this->Form->submit('Enviar', array('class' => 'btn btn-large btn-primary')); ?>
                    </div>
                </fieldset>

                <?php echo $this->Form->end(); ?>

            </div><!-- /.form -->

        </div><!-- /#page-content .col-sm-9 -->

    </div><!-- /#page-container .row-fluid -->
    <?php
    echo $this->Html->script('plugins/tag-it/tag-it');
    echo $this->Html->script('plugins/tag-it/tag-it.min');
?>
    <script>
    $('.tag-it-one').tagit({
        singleField: true,
        autocomplete: {
            minLength: 3,
            source: '<?php echo $this->Html->webroot("ministries/find"); ?>',
        }
    });

    $('input[type="file"]').on('change', function() {

        var size = this.files[0].size / Math.pow(1024, 2);

        if ($(this).val() != '') {
            if (size < 10) {

            } else {
                $('.modal-title').text('<?php echo __('Alerta'); ?>');
                $('.modal-body').html(
                    "<?php echo __('Este archivo supera el peso máximo permitido (10 MB)'); ?>");
                $("#myModalFrame").modal();
                $(this).val('');
            }
        }
    });

    $('#AttachmentBroadcastingForm').submit(function() {
        $('#loader').modal({
            show: 'true',
            backdrop: 'static',
            keyboard: false
        });
    });
    </script>