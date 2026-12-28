<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("ChangeLanguage");
if(!isset($_POST['choices']))
    $MyModal->saveModel($MyModal->deleteLanguage($MyModal->getObj()));
$MyModal->showMessage($MyModal->getModelPage()['Delete']);
