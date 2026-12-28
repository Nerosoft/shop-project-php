<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Users");
if(!isset($_POST['choices'])){
    $MyModal->initErrorsEmailPassword3();
    $MyModal->saveModel($MyModal->initErrorsKeyPassword2($MyModal->getObj()));
}
$MyModal->showMessage($MyModal->getModelPage()[isset($_POST['id'])?'MessageModelEdit':'MessageModelCreate']);