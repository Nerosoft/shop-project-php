<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson();
if(!isset($_POST['choices']))
    $MyModal->saveModel($MyModal->changeLangStylePost($MyModal->getObj()));
$MyModal->showMessage($MyModal->getObj()[$MyModal->keyId][$MyModal->getBackPage()][isset($_POST['state']) && $_POST['state'] === 'Style'?'MessageStyleLang2':'MessageStyleLang']);
