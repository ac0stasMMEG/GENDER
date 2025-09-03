
    <div class="col-md-12">
        <?php $actionId = $item['AnswerWorkProgram']['id']; ?>
        <div class="box-body table-responsive"> <?php echo $this->Form->create('FormProgress', array('role' => 'form', 'type' => 'file')); ?>
            <fieldset>
                <div class="form-group">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <?php if ($action) : ?>
                                <?php foreach ($progresses as $count => $progress) : ?>
                                    <tr>
                                        <th>
                                            <?php echo $progress['Progress']['name']; ?>:
                                        </th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <?php

                                            $value = null;

                                            if (@$progress['FormProgress']['id']) :

                                                $value = $progress['FormProgress']['name'];
                                            endif;

                                            echo $value;
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <?php $minus = 3; ?>
                                    <?php foreach ($progresses as $count => $progress) : ?>
                                        <th>
                                            <?php

                                            $year = (($count < 6) and ($count > 1)) ? (date('Y') - $minus--) : '';

                                            echo $progress['Progress']['name'] . ' ' . $year;
                                            ?>
                                        </th>
                                        <?php if ($count == 6) : break;
                                        endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <?php foreach ($progresses as $count => $progress) : ?>
                                        <th>
                                            <?php

                                            $value = null;

                                            if (@$progress['FormProgress']['id']) :

                                                $value = $progress['FormProgress']['name'];

                                            endif;

                                            echo $value;
                                            ?>
                                        </th>
                                        <?php if ($count == 6) : break;
                                        endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                                <?php foreach ($progresses as $count => $progress) : ?>
                                    <?php if ($count > 6) : ?>
                                        <tr>
                                            <th colspan="7">
                                                <?php echo $progress['Progress']['name']; ?>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="7">
                                                <?php

                                                if (@$progress['FormProgress']['id']) :

                                                    $value = $progress['FormProgress']['name'];

                                                endif;

                                                echo $value;
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($dataAttach) : ?>
                    <div class="form-group">
                        <section>
                            <legend><?php echo __('Adjuntos'); ?></legend>
                            <table class="table table-striped">
                                <thead>
                                    <th> <?php echo __('N°'); ?> </th>
                                    <th> <?php echo __('Archivo'); ?> </th>
                                    <th> <?php echo __('Descripción'); ?> </th>
                                    <th> <?php echo __('Acciones'); ?> </th>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataAttach as $num => $attach) : ?>
                                        <tr>
                                            <td><?php echo ($num + 1); ?></td>
                                            <td><?php echo $attach['Attachment']['name']; ?></td>
                                            <td><?php echo $attach['Attachment']['description']; ?></td>
                                            <td>
                                                <a class="btn btn-linkedin" target="_blank" href="<?php echo $this->Html->url('/files/' . $attach['Attachment']['id'] . '/' . $attach['Attachment']['name']); ?>"><?php echo __('Ver / Descargar'); ?></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </section>
                    </div>
                <?php endif; ?>
                <!-- .form-group -->

                <!-- /.form -->
        </div>
        <!-- /#page-content .col-sm-9 -->
    </div>