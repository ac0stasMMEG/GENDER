<html>
    <head>
        <?php
            $imageHead = $this->Html->assetUrl('logo.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            echo $this->Html->image($imageHead, array('width'=>'100px'));
        ?>
        <div style="text-align: right;">
            <?php
                $mark = $this->Html->assetUrl('timbre_aprobado.png', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL)); 
                echo $this->Html->image($mark, array('width'=>'100px')); 
            ?>
        </div>
        <h3><?php echo __('CERTIFICADO RECEPCIÓN DE MEDIOS DE VERIFICACIÓN.'); ?></h3>
    </head>
    <body>
        <span>Datos del Servicio:</span><br>
            <table>
                <tr>
                    <th>Ministerio</th>
                    <td><?php echo $ministry['Parent']['name']; ?></td>
                </tr>
                <tr>
                    <th>Servicio</th>
                    <td><?php echo $ministry['Ministry']['name']; ?></td>
                </tr>
                <tr>
                    <th><?php echo $personPMG['Charge']['name']; ?></th>
                    <td><?php echo $personPMG['Person']['name'].' '.$personPMG['Person']['lastname']; ?></td>
                </tr>
                <tr>
                    <th><?php echo __('Sectorislista'); ?></th>
                    <td><?php echo $personPMG['ParentPerson']['name'].' '.$personPMG['ParentPerson']['lastname']; ?></td>
                </tr>
                <tr>
                    <th>Fecha Emisión</th>
                    <td><?php echo date('Y-m-d'); ?></td>
                </tr>
            </table><br><br>
        <span>Tabla de Verificadores:</span><br>
            <table>
                <tr>
                    <th><?php echo __('Nro'); ?></th>
                    <th><?php echo __('Nombre Acción/Indicador'); ?></th>
                    <th><?php echo __('Nombre Archivo'); ?></th>
                    <th><?php echo __('Fecha Ingreso'); ?></th>
                </tr>
                <?php $num = 0; ?>
                <?php foreach($workPrograms as $attachs): ?>
                    <?php if($attachs): ?>
                        <?php foreach($attachs['Attachment'] as $attach): ?>
                            <?php if($attach['view']): ?>
                                <tr>
                                    <td width="10"><?php echo ++$num; ?></td>
                                    <td width="70">
                                        <?php 
                                            $number = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($attachs['AnswerWorkProgram']['section'], $attachs['AnswerWorkProgram']['person_id'], $attachs['AnswerWorkProgram']['period_id'], 'number'));
                                            $name = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($attachs['AnswerWorkProgram']['section'], $attachs['AnswerWorkProgram']['person_id'], $attachs['AnswerWorkProgram']['period_id'], 'name'));

                                            echo $number.': '.$name;
                                        ?>
                                    </td>
                                    <td width="10"><?php echo $attach['name']; ?></td>
                                    <td width="10"><?php echo $attach['created']; ?></td>
                                </tr>
                                <?php endif; ?> 
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </table><br><br>
    </body>
    <footer>
        <?php 
            $imageFooter = $this->Html->assetUrl('footer.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            echo $this->Html->image($imageFooter, array('width'=>'100px'));
        ?>
    </footer>
</html>