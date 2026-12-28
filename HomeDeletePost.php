<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Home");
if(!isset($_POST['choices']))
    $MyModal->saveModel($MyModal->deleteHome($MyModal->getObj(), $MyModal->getId()));
$MyModal->showMessage($MyModal->getModelPage()['Delete']);