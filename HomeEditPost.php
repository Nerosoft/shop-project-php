<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Home");
if(!isset($_POST['choices']))
    $MyModal->saveModel($MyModal->editHome($MyModal->getObj(), $MyModal->getModel2()['AllNamesLanguage']));
$MyModal->showMessage($MyModal->getModelPage()['MessageModelEdit']);