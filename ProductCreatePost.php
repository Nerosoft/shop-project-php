<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Product");
if(!isset($_POST['choices'])){
    $MyModal->validProductInput();
    $MyModal->saveModel($MyModal->saveProduct($MyModal->getObj(), $MyModal->getId()));
}
$MyModal->showMessage($MyModal->getModelPage()[isset($_POST['id'])?'MessageModelEdit':'MessageModelCreate']);