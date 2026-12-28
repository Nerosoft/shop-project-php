<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson();
if(!isset($_POST['choices'])){
    $MyModal->initErrorFlexTable2();
    $MyModal->saveModel($MyModal->saveFlexTable($MyModal->getObj(), $MyModal->getErrorsMessageReq(), $MyModal->getId()));
}
$MyModal->showMessage($MyModal->getModelPage()[isset($_POST['id'])?'MessageModelEdit':'MessageModelCreate']);