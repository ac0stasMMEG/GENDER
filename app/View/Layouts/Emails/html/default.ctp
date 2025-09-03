<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       app.View.Layouts.Email.html
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01//EN">
<html>
<head>
	<title><?php echo $this->fetch('title'); ?></title>
</head>
<body>
	<?php echo $this->fetch('content'); ?>

	<?php echo $this->Html->image("footer_email.png", ['fullBase' => true]); ?><br>
	<b><?php echo __('RED DE EXPERTAS DE GÉNERO MMEG'); ?></b><br>
	<?php echo __('División de Políticas de Igualdad'); ?><br>
	<?php echo __('Ministerio de la Mujer y la Equidad de Género | Gobierno de Chile'); ?><br>
	<?php echo __('Catedral 1401, 2° piso'); ?><br>
    <a href="https://minmujeryeg.gob.cl/">https://minmujeryeg.gob.cl</a>

</body>
</html>