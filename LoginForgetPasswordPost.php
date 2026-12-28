<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Login");
$myData = $MyModal->getObj();
if(isset($myData['Users']))
    //valid key email and email
    foreach ($myData['Users'] as $key => $user) 
        if($user['Email'] === $_POST['Email'] && $user['Key'] === $_POST['Key']){
            $myData['Users'][$key] = array("Email"=>$user['Email'], "Password"=>$_POST["Password"], "Key"=>$user['Key']);
            $MyModal->saveModel($myData);
            $MyModal->loginAdmin('ForgetMessage');
        }
$MyModal->showError($MyModal->getModelPage()['ForgetPasswordMessageInvlid']);