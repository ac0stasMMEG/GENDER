<!DOCTYPE html>
<style>
    
    html *{
        font-family: myFirstFont;
        font-family: 'Roboto', sans-serif;
        font-size: 0.9em;
    }
    
    h3{
        text-align:center;
        text-transform: uppercase;
    }
    
    h4{
        text-align:center;
        text-transform: uppercase;
    }
    
    table, th, td{
        border: 1px solid black;
        margin-left: auto;
        margin-right: auto;
        border-collapse: collapse;
        width: 100%;
    }
    
    .center{
        text-align:center;
    }
    
    th{
        text-align:left;
    }
    
    .sub-title{
        color: #122A59;
        background-color: #D0D0D0;
        padding-top: 20px;
    }
    
</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
<html>
    <head>
        <?php echo $this->Html->charset(); ?>
        <title>
            <?php echo $this->fetch('title'); ?>
        </title>
        <?php
            echo $this->Html->css('style');
        ?>
    </head>
    <body>
        <?php echo $this->fetch('content'); ?>
    </body>
</html>