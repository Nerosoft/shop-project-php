<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson();
if(!isset($_POST['choices'])){
    $MyModal->saveModel($MyModal->deleteItem($MyModal->getObj()));
    if($MyModal->getUrlName2() !== 'Users')
        array_map('unlink', glob('asset/product/'.$MyModal->getId().'/'.$MyModal->keyId.'.*'));
}
$MyModal->showMessage($MyModal->getModelPage()['Delete']);
