<?php
/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.View.Layouts
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

$cakeDescription = __d('cake_dev', 'Programa de Género');
?>
<?php echo $this->Html->docType('html5'); ?> 
<html>
	<head>
		<?php echo $this->Html->charset(); ?>

		<title>
			<?php echo $cakeDescription ?>
			<?php //echo $title_for_layout; ?>
		</title>

		<?php 
			echo $this->Html->meta('icon');
			echo $this->Html->meta(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no']);
			echo $this->fetch('meta');

			echo $this->Html->css('bootstrap.min.css');
            echo $this->Html->css('bootstrap-toggle.min.css');
			echo $this->Html->css('https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css');
			echo $this->Html->css('ionicons.min.css');
			//echo $this->Html->css('//fonts.googleapis.com/css?family=Droid+Serif:400,700,700italic,400italic');
			echo $this->Html->css('../dist/css/AdminLTE.min.css');
            //echo $this->Html->css('CakeAdminLTE.css');
            echo $this->Html->css('skins/_all-skins.min.css');
            //echo $this->Html->css('../js/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css');
			//echo $this->Html->script('libs/jquery-1.10.2.min');
			//echo $this->Html->script('libs/bootstrap.min');
			echo $this->Html->css('../js/plugins/datepicker/datepicker3.css');
		?>
        <?php 
        
            echo $this->Html->script('plugins/jQuery/jQuery-2.1.4.min.js');
            echo $this->Html->script('bootstrap.min');
            echo $this->Html->script('bootstrap-toggle.min');
            //echo $this->Html->script('BootstrapMenu.min');
            echo $this->Html->script('plugins/slimScroll/jquery.slimscroll.min.js');
            //echo $this->Html->script('plugins/fastclick/fastclick.js');
            echo $this->Html->script('../dist/js/app.min.js');
            echo $this->Html->script('../dist/js/demo.js');
            echo $this->Html->script('plugins/jQueryUI/jquery-ui.min.js');
            echo $this->Html->script('../js/plugins/datepicker/bootstrap-datepicker.js');
            //echo $this->Html->script('plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js');
            echo $this->Html->script('../js/plugins/ckeditor/ckeditor.js');
			//echo $this->Html->script('CakeAdminLTE/app');
        
			echo $this->fetch('script');
        ?>
	</head>

	<body>

		<div class="wrapper row-offcanvas row-offcanvas-left">
			<?php echo $this->element('menu/top_left_sidebar'); ?>
		</div><!-- ./wrapper -->
        
	</body>
    <!-- Modal Start-->
    <div class="modal modal-warning" id="myModalFrame" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline pull-right" data-dismiss="modal"><?php echo __('Cerrar'); ?></button>
                </div>
            </div>
        <!-- /.modal-content -->
        </div>
      <!-- /.modal-dialog -->
    </div>
    <!-- Modal End -->
</html>
<script>
    $(document).on('click', '.dropdown-menu', function (e) {
        e.stopPropagation();
    });
</script>