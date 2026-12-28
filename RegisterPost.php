<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Register");
$MyModal->initErrorsRegister2();
$MyModal->saveModel($MyModal->initErrorsKeyPassword2($MyModal->getObj()));
$MyModal->loginAdmin('RegisterMessage');