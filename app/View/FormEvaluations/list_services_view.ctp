<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Listado de Servicios'); ?></h3>
            </div>
            <div class="box-body table-responsive">
                <table id="FormEvaluations" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><?php echo __('Nro'); ?></th>
                            <th class="text-center"><?php echo __('Periodo'); ?></th>
                            <th class="text-center"><?php echo __('Servicios'); ?></th>
                            <th class="text-center"><?php echo __('Encargado'); ?></th>
                            <th class="text-center"><?php echo __('Cargo'); ?></th>
                            <th class="text-center"><?php echo __('Sectorialista'); ?></th>
                            <th class="text-center"><?php echo __('Acciones'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $count => $service) : ?>
                            <tr>
                                <td class="text-center">
                                    <?php echo ($count + 1); ?>
                                </td>
                                <td class="text-center">
                                    <?php echo h($year); ?>
                                </td>
                                <td class="text-center">
                                    <?php echo h($service['Ministry']['name']); ?>
                                </td>
                                <td class="text-center">
                                    <?php echo h(@$service['Person'][0]['name'] . ' ' . @$service['Person'][0]['lastname']); ?>
                                </td>
                                <td class="text-center">
                                    <?php echo h(@$service['Person'][0]['Charge']['name']); ?>
                                </td>
                                <td class="text-center">
                                    <?php echo h(@$service['Person'][0]['ParentPerson']['name'] . ' ' . @$service['Person'][0]['ParentPerson']['lastname']); ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <?php
                                            echo $this->Html->link(__('Ver IOT'), array('action' => 'pdf', $service['Ministry']['id'], 'ext' => 'pdf'), array('class' => 'btn btn-primary', 'escape' => false, 'title' => __('Ver informe de opinión técnica - PDF'), 'data-toggle' => 'tooltip', 'target' => '_blank'));
                                            echo $this->Html->link('Historial', array('controller' => 'approvals', 'action' => 'view', $service['Ministry']['id'], $year), array('class' => 'btn btn-primary', 'escape' => false, 'title' => __('Historial de Aprobaciones'), 'data-toggle' => 'tooltip'));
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
<?php
    echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
    echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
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