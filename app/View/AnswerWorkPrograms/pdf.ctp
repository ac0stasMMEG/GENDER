<style>
    @media print {
        @page { margin: 0.5cm; }
            body { margin: 0.5cm; }
    }
    .title{
        text-align: center;
        font-size: 30px;
    }
    .sub-title{
        text-align: center;
        font-size: 20px;
        font-weight: bold;
    }
    body{
        margin: 0;
    }
    .space{
        width:40%
    }
    .space2{
        width:20%
    }
    .text-center{
        text-align: center;
    }
    table, th, td {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
    }
    .right{
        position: absolute;
        top: 10px;
        right: 10px;
    }

</style>
<html>
    <head>
        <?php 
            $imageHead = $this->Html->assetUrl('logo.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $imageFooter = $this->Html->assetUrl('footer.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $stampApproval = $this->Html->assetUrl('timbre_aprobado.png', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
        
            echo $this->Html->image($imageHead, array('width'=>'100px'));

            if($approvalPersonSectorialist):
                echo $this->Html->image($stampApproval, array('width'=>'100px', 'class' => 'right')); 
            endif;
        ?>
    </head>
    <body>
        <p class="title"><?php echo __('Formulario Programa de Trabajo Género'); ?></p>
        <?php if(@$workPrograms): ?>
            <p class="sub-title"><?php echo $workPrograms[0]['Section']['name']; ?></p>
            <table>
                <?php foreach($workPrograms as $count => $question): ?>
                    <tr>
                        <th class="space"><?php echo $question['WorkProgram']['question']; ?></th>
                        <td class="text-center" colspan="3"><?php echo $question['AnswerWorkProgram']['answer']; ?> </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th class="space"><?php echo __('Nombre y Cargo'); ?></th>
                    <td class="text-center space2"><?php echo $personPMG['Person']['name'].' '.$personPMG['Person']['lastname'].' ('.$personPMG['Charge']['name'].')'; ?></td>
                    <th class="space2"><?php echo __('Fecha Aprobación'); ?></th>
                    <td class="text-center"><?php echo (!empty($approvalPersonPMG)) ? $approvalPersonPMG[0]['PersonMessage']['created'] : __('Pendiente'); ?></td>
                </tr>
                <tr>
                    <th class="space"><?php echo __('Nombre y Cargo'); ?></th>
                    <td class="text-center space2"><?php echo $personLeadership['Person']['name'].' '.$personLeadership['Person']['lastname'].' ('.$personLeadership['Charge']['name'].')'; ?></td>
                    <th class="space2"><?php echo __('Fecha Aprobación'); ?></th>
                    <td class="text-center"><?php echo (!empty($approvalPersonLeadership)) ? $approvalPersonLeadership[0]['PersonMessage']['created'] : __('Pendiente'); ?></td>
                </tr>
            </table> 
        <?php endif; ?>
        
        <?php if(@$workPrograms2): ?>
            <div class="sub-title"><h4><?php echo $workPrograms2[0]['Section']['name']; ?></h4></div>
            <table>
                <tr>
                    <th class="space"><?php echo __('Medidas'); ?></th>
                    <th><?php echo __('Compromete'); ?></th>
                    <th><?php echo __('En Indicador Género PMG'); ?></th>
                </tr>
                <?php foreach($workPrograms2 as $num => $question): ?>
                    <?php if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): //indicador ?>
                        <tr>
                            <th><?php echo $question['WorkProgram']['question']; ?></th>
                            <td class="text-center">
                                <?php echo ($question['AnswerWorkProgram']['answer']) ? 'Si' : 'No'; ?>
                            </td>
                            <td class="text-center">
                                <?php echo ($workPrograms2[($num + 1)]['AnswerWorkProgram']['answer']) ? 'Si' : (is_null($workPrograms2[($num + 1)]['AnswerWorkProgram']['answer']) ? '-' : 'No'); ?>
                            </td>
                        </tr>    
                    <?php endif;?>
                <?php endforeach; ?>
                <?php foreach($workPrograms2 as $question): ?>
                        <?php if ( $question['WorkProgram']['type_question_id'] == '6183cb97-66a0-4226-abe5-391085ff8141'): ?>
                            <tr>
                                <th><?php echo $question['WorkProgram']['question']; ?></th>
                                <td colspan="2" class="text-center">
                                    <?php echo $question['AnswerWorkProgram']['answer']; ?>
                                </td>
                            </tr>
                        <?php endif;?>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        
        <?php if(@$workPrograms3): ?>
            <div class="sub-title"><h4><?php echo $workPrograms3[0]['Section']['name']; ?></h4></div>
            <?php foreach($workPrograms3 as $count => $question): ?>
                <?php 
                    $countQuery = (count($workPrograms3) / 3);

                    if($question['WorkProgram']['order'] == 1): 
            ?>
                    <table>
                        <tr>
                            <th class="space"><?php echo $question['WorkProgram']['question']; ?></th>
                            <td class="text-center"><?php echo $question['AnswerWorkProgram']['answer']; ?></td>
                        </tr>    
                        <tr>
                            <th class="space"><?php echo $workPrograms3[($count + $countQuery)]['WorkProgram']['question']; ?></th>
                            <td class="text-center"><?php echo @$options[$workPrograms3[($count + $countQuery)]['AnswerWorkProgram']['answer']]; ?></td>
                        </tr>
                        <?php 
                            $separate = array_filter(explode("/", @$workPrograms3[(2 * $countQuery) + $count]['AnswerWorkProgram']['answer']));
                        ?>
                        <tr>
                            <th class="space"><?php echo $workPrograms3[(2 * $countQuery) + $count]['WorkProgram']['question'];?></th>
                            <td class="text-center">
                                <?php foreach($separate as $num => $value): ?>
                                    <?php echo $value; ?><br>
                                <?php endforeach;?>
                            </td>    
                        </tr> 
                    </table>
                    <div class="sub-title"><br></div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if(@$workPrograms4): ?>
            <div class="sub-title">
                <h4>
                    <?php echo $workPrograms4[0]['Section']['name']; ?>
                </h4>
            </div>
            <table>
                <?php 
                    foreach($workPrograms4 as $question): 
                        $section = $question['AnswerWorkProgram']['section'];
                        $type = $question['AnswerWorkProgram']['answer'];
                        $personId = $question['AnswerWorkProgram']['person_id'];
                        $periodId = $question['AnswerWorkProgram']['period_id'];
                ?>
                        <tr>
                            <td colspan="2" class="sub-title">
                                <h2><?php echo __('Medida: ').$measures[$section]; ?></h2>
                            </td>    
                        </tr>
                        <?php $data = $this->requestAction(array('action' => 'description_measure'), array($type, $personId, $periodId, $section)); //debug($data); ?>
                        <?php foreach($data as $info): ?>
                            <tr>
                                <th class="space">
                                    <?php echo $info['WorkProgram']['question']; ?>
                                </th>
                                <td>
                                    <?php
                                        $year = $periodName;
                                        if($info['AnswerWorkProgram']['work_program_id'] == '6183e006-c8b0-4fd7-b98c-391085ff8141'):
                                            $separate = array_filter(explode("/", $info['AnswerWorkProgram']['answer']));
                                            foreach($separate as $value):
                                                echo '<b>'.--$year.'</b>: '.$value.'<br>';
                                            endforeach;
                                        else:
                                            echo $info['AnswerWorkProgram']['answer'];
                                        endif;
                                    ?> 
                                </td>
                            </tr>
                        <?php endforeach; ?>    
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body><br><br>
    <footer>
        <?php echo $this->Html->image($imageFooter, array('width'=>'100px')); ?>
    </footer>
</html>