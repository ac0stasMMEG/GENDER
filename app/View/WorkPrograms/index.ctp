<?php echo $this->Html->css('../js/plugins/datatables/dataTables.bootstrap'); ?> <div class="row">
<div class="col-xs-12">
    <div class="box box-primary">
        <div class="box-header">
            <h3 class="box-title"> <?php echo __('Work Programs'); ?> </h3>
            <div class="box-tools pull-right"> <?php echo $this->Html->link(__('
                <i class="glyphicon glyphicon-plus"></i> New Work Program'), array('action' => 'add'), array('class' => 'btn btn-primary', 'escape' => false)); ?> </div>
        </div>
        <div class="box-body table-responsive">
            <table id="WorkPrograms" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th class="text-center"> <?php echo $this->Paginator->sort('section_id'); ?> </th>
                        <th class="text-center"> <?php echo $this->Paginator->sort('type_question_id'); ?> </th>
                        <th class="text-center"> <?php echo $this->Paginator->sort('question'); ?> </th>
                        <th class="text-center"> <?php echo $this->Paginator->sort('order'); ?> </th>
                        <th class="text-center"> <?php echo $this->Paginator->sort('period'); ?> </th>
                        <th class="text-center"> <?php echo $this->Paginator->sort('created'); ?> </th>
                        <th class="text-center"> <?php echo $this->Paginator->sort('modified'); ?> </th>
                        <th class="text-center"> <?php echo __('Actions'); ?> </th>
                    </tr>
                </thead>
                <tbody> 
                    <?php foreach ($workPrograms as $workProgram): ?> 
                        <tr>
                            <td class="text-center"> <?php echo $this->Html->link($workProgram['Section']['name'], array('controller' => 'sections', 'action' => 'view', $workProgram['Section']['id'])); ?> </td>
                            <td class="text-center"> <?php echo $this->Html->link($workProgram['TypeQuestion']['name'], array('controller' => 'type_questions', 'action' => 'view', $workProgram['TypeQuestion']['id'])); ?> </td>
                            <td class="text-center"> <?php echo h($workProgram['WorkProgram']['question']); ?>&nbsp; </td>
                            <td class="text-center"> <?php echo h($workProgram['WorkProgram']['order']); ?>&nbsp; </td>
                            <td class="text-center"> <?php echo h($workProgram['WorkProgram']['period']); ?>&nbsp; </td>
                            <td class="text-center"> <?php echo h($workProgram['WorkProgram']['created']); ?>&nbsp; </td>
                            <td class="text-center"> <?php echo h($workProgram['WorkProgram']['modified']); ?>&nbsp; </td>
                            <td class="text-center" nowrap> <?php echo $this->Html->link(__('
                                <i class="glyphicon glyphicon-eye-open"></i>'), array('action' => 'view', $workProgram['WorkProgram']['id']), array('class' => 'btn btn-primary btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'view')); ?> <?php echo $this->Html->link(__('
                                <i class="glyphicon glyphicon-pencil"></i>'), array('action' => 'edit', $workProgram['WorkProgram']['id']), array('class' => 'btn btn-warning btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'edit')); ?> <?php echo $this->Form->postLink(__('
                                <i class="glyphicon glyphicon-trash"></i>'), array('action' => 'delete', $workProgram['WorkProgram']['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false, 'data-toggle'=>'tooltip', 'title' => 'delete'), __('Are you sure you want to delete # %s?', $workProgram['WorkProgram']['id'])); ?> </td>
                        </tr> 
                    <?php endforeach; ?> 
                </tbody>
            </table>
        </div>
        <!-- /.table-responsive -->
    </div>
    <!-- /.index -->
</div>
<!-- /#page-content .col-sm-9 -->
<?php
	echo $this->Html->script('../js/plugins/datatables/jquery.dataTables');
	echo $this->Html->script('../js/plugins/datatables/dataTables.bootstrap');
?>
<script type="text/javascript">
    $(function() {
        $("#WorkPrograms").dataTable({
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