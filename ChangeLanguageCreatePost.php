<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("ChangeLanguage");
if(!isset($_POST['choices'])){
    $myData = $MyModal->saveNameLanguage($MyModal->getallNames(), 'AllNamesLanguage', $MyModal->getObj());
    $myData[$MyModal->keyId] = $myData[$_POST['selectedLanguage']];
    $MyModal->saveModel($myData);
}
$MyModal->showMessage($MyModal->getModelPage()['MessageModelCreate']);