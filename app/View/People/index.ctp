<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?>
<div class="row">
    <div class="col-xs-12">

        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><?php echo __('Personas'); ?></h3>
                <div class="box-tools pull-right">
                    <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-plus"></i> Nueva Persona'), array('action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?>
                </div>
            </div>
            <div class="box-body table-responsive">
                <table id="People" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><?php echo __('Cargo'); ?></th>
                            <th class="text-center"><?php echo __('Ministerio/Servicio'); ?></th>
                            <th class="text-center"><?php echo __('Nombres'); ?></th>
                            <th class="text-center"><?php echo __('Apellidos'); ?></th>
                            <th class="text-center"><?php echo __('Sectorialista'); ?></th>
                            <th class="text-center"><?php echo __('E-mail'); ?></th>
                            <th class="text-center"><?php echo __('Teléfono'); ?></th>
                            <th class="text-center"><?php echo __('Creado'); ?></th>
                            <th class="text-center"><?php echo __('Modificado'); ?></th>
                            <th class="text-center"><?php echo __('Actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($people as $person): ?>
                        <tr>
                            <td class="text-center">
                                <?php echo $this->Html->link($person['Charge']['name'], array('controller' => 'charges', 'action' => 'view', $person['Charge']['id'])); ?>
                            </td>
                            <td class="text-center">
                                <?php echo $this->Html->link($person['Ministry']['name'], array('controller' => 'ministries', 'action' => 'view', $person['Ministry']['id'])); ?>
                            </td>
                            <td class="text-center"><?php echo h($person['Person']['name']); ?>&nbsp;</td>
                            <td class="text-center"><?php echo h($person['Person']['lastname']); ?>&nbsp;</td>
                            <td class="text-center">
                                <?php echo $this->Html->link($person['ParentPerson']['name'].' '.$person['ParentPerson']['lastname'], array('controller' => 'people', 'action' => 'view', $person['ParentPerson']['id'])); ?>
                            </td>
                            <td class="text-center"><?php echo h($person['Person']['email']); ?>&nbsp;</td>
                            <td class="text-center"><?php echo h($person['Person']['phone']); ?>&nbsp;</td>
                            <td class="text-center"><?php echo h($person['Person']['created']); ?>&nbsp;</td>
                            <td class="text-center"><?php echo h($person['Person']['modified']); ?>&nbsp;</td>
                            <td class="text-center">
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-eye-open"></i>'), array('action' => 'view', $person['Person']['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'ver')); ?>
                                <?php echo $this->Html->link(__('<i class="glyphicon glyphicon-pencil"></i>'), array('action' => 'edit', $person['Person']['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'editar')); ?>
                                <?php echo $this->Form->postLink(__('<i class="glyphicon glyphicon-trash"></i>'), array('action' => 'delete', $person['Person']['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'eliminar'), __('Are you sure you want to delete # %s?', $person['Person']['id'])); ?>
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
        $("#People").dataTable({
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
