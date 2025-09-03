<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Historial de Mensajes'); ?></h3>
                <div class="box-tools pull-right">
                    <?php //echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> New Person Message'), array('action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
            </div>
            <div class="box-body table-responsive">
                <table id="PersonMessages" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><?php echo __('Nro'); ?></th>
                            <th class="text-center"><?php echo __('De'); ?></th>
                            <th class="text-center"><?php echo __('Asunto'); ?></th>
                            <th class="text-center"><?php echo _('Destinatario'); ?></th>
                            <th class="text-center"><?php echo _('Mensaje'); ?></th>
                            <th class="text-center"><?php echo _('Enviado'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($personMessages as $num => $personMessage): ?>
                        <tr>
                            <td><?php echo ++$num; ?></td>
                            <td class="text-center">
                                <?php echo $personMessage['Person']['name'].' '.$personMessage['Person']['lastname']; ?>
                            </td>
                            <td class="text-center">
                                <?php echo $this->Html->link($personMessage['MessageType']['name'], array('controller' => 'message_types', 'action' => 'view', $personMessage['MessageType']['id'])); ?>
                            </td>
                            <td class="text-center">
                                <?php echo mb_strimwidth($personMessage['PersonMessage']['to'], 0, 50, ' ...'); ?>
                                <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo str_replace(',', ' ', $personMessage['PersonMessage']['to']); ?>" data-widget="chat-pane-toggle">
                                    <i class="fa fa-commenting"></i>
                                </button>
                            </td>
                            <td class="text-center">
                                <?php echo mb_strimwidth(html_entity_decode($personMessage['PersonMessage']['message']), 0, 100, ' ...'); ?>
                                <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="<?php echo html_entity_decode($personMessage['PersonMessage']['message']); ?>" data-widget="chat-pane-toggle">
                                    <i class="fa fa-commenting"></i>
                                </button>
                            </td>
                            <td class="text-center"><?php echo h($personMessage['PersonMessage']['created']); ?>&nbsp;
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div><!-- /.table-responsive -->


        </div><!-- /.index -->

    </div><!-- /#page-content .col-sm-9 -->

</div><!-- /#page-container .row-fluid -->

<?php
	echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
$(function() {
    $("#PersonMessages").dataTable({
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