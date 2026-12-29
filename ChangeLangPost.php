<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson();
if($_POST['state'] === 'branch' || $_POST['state'] === 'branch2'){
    setcookie('branchId', $MyModal->keyId, time()+2628000);
    $_COOKIE['branchId'] = $MyModal->keyId;
}
else{
    setcookie($MyModal->getId().$_POST['state'], $MyModal->keyId, time()+2628000);
    $_COOKIE[$MyModal->getId().$_POST['state']] = $MyModal->keyId;
}
if($_POST['state'] === "AllNamesLanguage")
    $MyModal->showMessage($MyModal->getObj()[$_POST['id']][$MyModal->getUrlName2()]['MessageStyleLang'].$MyModal->getObj()[$_POST['id']]["AllNamesLanguage"][$_POST['id']]);
else if($_POST['state'] === "Style")
    $MyModal->showMessage($MyModal->getModelPage()['MessageStyleLang2'].$MyModal->getModel2()['Style'][$_POST['id']]);
else
    $MyModal->showMessage($MyModal->getFile()[$_POST['id']][isset($_COOKIE[$_POST['id'].'AllNamesLanguage'])?$_COOKIE[$_POST['id'].'AllNamesLanguage']:$MyModal->getFile()[$_POST['id']]['AllNamesLanguage']][$_GET['id']]['SuccessfullyChangeBranch']);
