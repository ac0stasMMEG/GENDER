<style>
    .title{
        text-align: center;
        font-size: 30px;
    }
    .sub-title{
        text-align: center;
        font-size: 20px;
        font-weight: bold;
    }
    .sub-title2{
        text-align: center;
        font-weight: bold;
        color: #000;
        background-color: #e2e2e2;
    }
    .sub-title-color{
        color: #000;
        background-color: #e2e2e2;
    }
    .space{
        width:40%;
    }
    .space2{
        width:20%;
    }
    .space3{
        width:10%;
    }
    .space4{
        width:5%;
    }
    .space5{
        width:800px; 
    }
    .text-center{
        text-align: center;
    }
    .text-left{
        text-align: left;
    }
    table {
        width: 100%;
    }
    th, td{
        border: 1px solid black;
    }
    .right{
        position: absolute;
        top: 10px;
        right: 10px;
    }
    .content-top{
        vertical-align:top;
    }

</style>
<html style="margin: 15px;">
    <head>
        <?php
            
            
            $imageHead = $this->Html->assetUrl('logo.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $imageFooter = $this->Html->assetUrl('footer.jpg', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $stampApproval = $this->Html->assetUrl('timbre_aprobado.png', array('fullBase'   => true, 'pathPrefix' => IMAGES_URL));
            $withOut = null;
        
            echo $this->Html->image($imageHead, array('width'=>'120px'));
         
            if($approvalPersonSectorialist):
                echo $this->Html->image($stampApproval, array('width'=>'120px', 'class' => 'right')); 
            endif;
        ?>
    </head>
    <body>
        <div class="title"><h4><?php echo __('Programa de Trabajo Género ').$period; ?></h4></div>
        <table>
            <tr>
                <th class="sub-title2 space2"><?php echo __('Ministerio/Servicio'); ?></th>
                <td class="text-center" colspan="3"><?php echo $ministry['Parent']['name'].' - '.$ministry['Ministry']['name']; ?></td>
            </tr>
            <tr>
                <th class="sub-title2"><?php echo __('Nombre Jefatura de Servicio'); ?></th>
                <td class="text-center"><?php echo (!empty($personLeadership)) ? $personLeadership['Person']['name'].' '.$personLeadership['Person']['lastname'] : $approvalPersonLeadership[0]['Person']['name'].' '.$approvalPersonLeadership[0]['Person']['lastname']; ?></td>
            </tr>
            <tr>
                <th class="sub-title2"><?php echo __('Fecha de Aprobación por Jefatura de Servicio'); ?></th>
                <td class="text-center">
                    <?php
                        $orgDate = $approvalPersonLeadership[0]['PersonMessage']['created'] ;  
                        $newDate = date("d-m-Y H:i:s", strtotime($orgDate));  

                        echo (!empty($approvalPersonLeadership)) ? $newDate : __('Pendiente'); 
                    ?>
                </td>
            </tr>
            <tr>
                <th class="sub-title2 "><?php echo __('Nombre Encargada/o de Género'); ?></th>
                <td class="text-center"><?php echo $personPMG['Person']['name'].' '.$personPMG['Person']['lastname']; ?></td>
            </tr>
        </table>
        
        <?php if(@$workPrograms2): ?>
            <div class="sub-title2"><h4><?php echo $workPrograms2[0]['Section']['name']; ?></h4></div>
            <table>
                <tr>
                    <th class="space5 sub-title2"><?php echo __('Medidas'); ?></th>
                    <th class="sub-title2"><?php echo __('Compromete'); ?></th>
                    <th class="sub-title2"><?php echo __('En Indicador Género PMG'); ?></th>
                </tr>
                <?php foreach($workPrograms2 as $num => $question): ?>
                    <?php if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): //indicador ?>
                        <tr>
                            <th class="text-left"><?php echo $question['WorkProgram']['question']; ?></th>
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
                                <th class="sub-title-color"><?php echo $question['WorkProgram']['question']; ?></th>
                                <td colspan="2" class="text-center">
                                    <?php echo $question['AnswerWorkProgram']['answer']; ?>
                                </td>
                            </tr>
                        <?php endif;?>
                <?php endforeach; ?>
            </table><br>
        <?php endif; ?>
        <?php if(@$workPrograms2): ?>
            <div class="sub-title2"><h4><?php echo __('Medidas para la Igualdad de Género.'); ?></h4></div>
            <?php 
                foreach($workPrograms2 as $data): 
                    if ($data['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'): //indicador 
                        $tableSection = null;
            ?>
                        <table>
                            <tr>
                                <th class="space sub-title2">
                                    <?php
                                        $num = round($data['AnswerWorkProgram']['section']);
                                        echo 'Medida N° '.$num; 
                                    ?>
                                </th>
                                <th class="sub-title2 text-left"><?php echo $data['WorkProgram']['question']; ?></th>
                            </tr>
                        </table><br>
                        
                        <?php if(!empty($workPrograms3_1)): ?>
                            <table>
                                <?php foreach($workPrograms3_1 as $count => $question):
                                    $action = false;
                                    if(@$indicators[$question['AnswerWorkProgram']['section']] == 'action'): 
                                        
                                        unset($results[$question['AnswerWorkProgram']['section']]); 
                                        
                                        if($question['TypeQuestion']['id'] == '63ebce5e-6e54-4d3e-8acc-2e5c3438719f'):
                                            if($num.'.' == substr($question['AnswerWorkProgram']['section'], 0, 2)): 

                                                if($tableSection <> $question['AnswerWorkProgram']['section']):
                                                    echo "<tr><td colspan='3' class='sub-title-color'>&nbsp;</td></tr>";
                                                    $tableSection = $question['AnswerWorkProgram']['section'];
                                                endif; 
                                ?>
                                                <tr>
                                                    <td colspan="3">
                                                        <b><?php echo $question['WorkProgram']['question']; ?></b><br><br>
                                                        <?php echo $question['AnswerWorkProgram']['answer']; ?> 
                                                    </td>
                                                </tr>
                                    <?php 
                                                $action = true;     
                                            endif;
                                        endif;
                                    ?>
                                        <?php if($question['TypeQuestion']['id'] == '63ebce64-359c-4267-bc27-2e5c3438719f'): ?>
                                            <?php 
                                                $action = false;
                                                if($num.'.' == substr($question['AnswerWorkProgram']['section'], 0, 2)): 
                                            ?>
                                                    <td class="content-top">
                                                        <?php 
                                                            $section = $question['AnswerWorkProgram']['section']; 
                                                            $withOut[$section] = $section; 
                                                        ?>
                                                        <b><?php echo $question['WorkProgram']['question']; ?></b><br><br>
                                                        <?php echo $question['AnswerWorkProgram']['answer']; ?> 
                                                    </td>
                                            <?php
                                                    $action = true;     
                                                endif;
                                            endif;
                                        ?>
                                        <?php if($question['TypeQuestion']['id'] == '63ebce6a-34d4-433a-8fc5-2e5c3438719f'): ?>
                                            <?php 
                                                $action = false;
                                                if($num.'.' == substr($question['AnswerWorkProgram']['section'], 0, 2)): 
                                            ?>
                                                <tr>
                                                    <td colspan="3">
                                                        <b><?php echo $question['WorkProgram']['question']; ?></b><br><br>
                                                        <?php echo $question['AnswerWorkProgram']['answer']; ?> 
                                                    </td>
                                                </tr>
                                            <?php 
                                                    $action = true;     
                                                endif;
                                            endif;
                                        endif;   
                                    endforeach; 
                                ?>
                            </table>
                        <?php endif; ?>
                        <?php if(!empty($workPrograms3_2)): ?>
                            <table>
                                <?php 
                                    foreach($workPrograms3_2 as $count => $question):
                                        $indicator = false; 
                                        if(@$indicators[$question['AnswerWorkProgram']['section']] == 'indicator'): 

                                            unset($results[$question['AnswerWorkProgram']['section']]);
                                        
                                            if($num.'.' == substr($question['AnswerWorkProgram']['section'], 0, 2)): 
                                ?>
                                                <tr>
                                                    <td>
                                                        <b><?php echo $question['WorkProgram']['question']; ?></b><br><br>
                                                        <?php 
                                                            if($question['WorkProgram']['id'] == '6183e006-c8b0-4fd7-b98c-391085ff8141'):

                                                                $separate = array_filter(explode("/", $question['AnswerWorkProgram']['answer']));

                                                                echo @$separate[0].'<br>';

                                                                echo @$separate[1].'<br>';

                                                                echo @$separate[2];
                                                
                                                            else:
                                                                echo $question['AnswerWorkProgram']['answer'];
                                                            endif; 
                                                        ?>
                                                    </td>
                                                </tr>
                                <?php 
                                                if($question['WorkProgram']['id'] == '624b4deb-ba1c-4f1e-b69b-0cb40a220051'):
                                                    echo '<tr class="sub-title2"><td><br></td></tr>';
                                                endif;
                                                $indicator = true;
                                            endif;
                                        endif;
                                    endforeach; 
                                ?>
                            </table>
                        <?php endif; ?>
                        <?php 
                            $section = $num.'.00'; 
                            if((!$action) AND (!$indicator) AND !empty($results[$section])): ?>
                            <table>
                                <tr>
                                    <th><?php echo __('Tipo Medida'); ?></th>
                                    <th><?php echo __('Nombre'); ?></th>
                                </tr>
                                <?php foreach($results[$section]  as $data): ?>
                                        <tr>
                                            <td class="text-center"><?php echo $options[$data['AnswerWorkProgram']['answer']]; ?></td>
                                            <td class="text-center">
                                                <?php 
                                                    $name = $this->requestAction(array('action' => 'find_field'), array($section, $personId, $periodId, 'name')); 
                                                    
                                                    echo $name; 
                                                ?>
                                            </td>
                                        </tr>
                                <?php endforeach; ?>
                            </table>
                        <?php endif; ?>
            <br>
            <?php
                    endif;
                endforeach; 
            ?>
        <?php endif; ?>
        <?php if(@$workPrograms4): ?>
            <div class="sub-title2"><h4><?php echo __('Relación de Medidas con Ejes Estrategia Transversalización.'); ?></h4></div>
            <table>
                <tr>
                    <th class="space4 sub-title-color"><?php echo __('Nro'); ?></th>
                    <th class="sub-title-color"><?php echo __('Medida'); ?></th>
                    <th class="sub-title-color"><?php echo $workPrograms4[0]['WorkProgram']['question']; ?></th>
                    <th class="sub-title-color"><?php echo $workPrograms4[1]['WorkProgram']['question']; ?></th>
                    <th class="sub-title-color"><?php echo $workPrograms4[2]['WorkProgram']['question']; ?></th>
                    <th class="sub-title-color"><?php echo $workPrograms4[3]['WorkProgram']['question']; ?></th>
                </tr>
                <?php $count = $i = 0; ?>
                <?php foreach($workPrograms4 as $num => $question): ?>
                    <?php if($question['WorkProgram']['info']): ?>
                        <tr>
                            <td class="space4 text-center sub-title-color"><?php echo ++$i; ?></td>
                            <td><?php echo $workPrograms4[$num]['WorkProgram']['info']; ?></td>
                            <td>
                                <?php echo @$workPrograms4[$num]['AnswerWorkProgram']['answer']; ?>
                            </td>
                            <td>
                                <?php echo @$workPrograms4[$num + 1]['AnswerWorkProgram']['answer']; ?>
                            </td>
                            <td>
                                <?php echo @$workPrograms4[$num + 2]['AnswerWorkProgram']['answer']; ?>
                            </td>
                            <td>
                                <?php echo @$workPrograms4[$num + 3]['AnswerWorkProgram']['answer']; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body><br><br>
    <footer>
        <?php echo $this->Html->image($imageFooter, array('width'=>'120px')); ?>
    </footer>
</html>