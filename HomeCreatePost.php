<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Home");
if(!isset($_POST['choices']))
    $MyModal->saveModel($MyModal->saveFelxTable($MyModal->getModel2()['AllNamesLanguage'], $MyModal->getObj()));
$MyModal->showMessage($MyModal->getModelPage()['MessageModelCreate']);