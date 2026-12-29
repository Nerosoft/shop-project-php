<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson();
if(!isset($_POST['choices']))
    $MyModal->saveModel($MyModal->changeLangStylePost($MyModal->getObj()));
$MyModal->showMessage($MyModal->getObj()[$_POST['state'] !== "Style"?$MyModal->keyId:$MyModal->getLanguage()][$MyModal->getBackPage()][$_POST['state'] === 'Style'?'MessageStyleLang2':'MessageStyleLang'].$MyModal->getObj()[$_POST['state'] !== "Style"?$MyModal->keyId:$MyModal->getLanguage()][$_POST['state']][$_POST['id']]);
