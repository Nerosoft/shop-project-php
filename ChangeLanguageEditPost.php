<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson();
if(!isset($_POST['choices']))
    $MyModal->saveModel($MyModal->saveNameLanguage($MyModal->getallNames(), $MyModal->getUrlName2() === 'MyStyle'?'Style':'AllNamesLanguage', $MyModal->getObj()));
$MyModal->showMessage($MyModal->getModelPage()['MessageModelEdit']);
