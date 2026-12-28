<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Branches");
$MyModal->saveFile();
$MyModal->showMessage($MyModal->getModelPage()['MessageModelEdit']);