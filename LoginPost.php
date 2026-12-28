<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Login");
if(isset($MyModal->getObj()['Users']))
    foreach ($MyModal->getObj()['Users'] as $key => $value)
        if($value['Email'] === $_POST['Email'] && $value['Password'] === $_POST['Password'])
            $MyModal->loginAdmin('LoginMessage');
$MyModal->showError($MyModal->getModelPage()['EmailPassword']);
