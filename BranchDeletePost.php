<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Branches");
$file = $MyModal->getFile();
unset($file[$MyModal->getFixedId()]['Branches'][$MyModal->keyId]);
unset($file[$MyModal->keyId]);
$MyModal->saveFile($file);
if(is_dir('asset/product/'.$MyModal->keyId)){
    $dir = opendir('asset/product/'.$MyModal->keyId);
    while (false !== ($myFile=readdir($dir)))
        if($myFile != '.' && $myFile != '..')
            unlink('asset/product/'.$MyModal->keyId.'/'.$myFile);
    closedir($dir);
    rmdir('asset/product/'.$MyModal->keyId);
}
$MyModal->showMessage($MyModal->getModelPage()['Delete']);