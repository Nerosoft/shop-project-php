<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("Branches");
function copyImageFolder($arr, $MyModal){
    if(!is_dir('asset/product/'.$MyModal->keyId))
        mkdir('asset/product/'.$MyModal->keyId);
    $dir = opendir('asset/product/'.$_POST['selectedBranch']);
    while (false !== ($myFile=readdir($dir)))
        if($myFile != '.' && $myFile != '..' && isset($arr[pathinfo($myFile, PATHINFO_FILENAME)]))
            copy('asset/product/'.$_POST['selectedBranch'].'/'.$myFile, 'asset/product/'.$MyModal->keyId.'/'.$myFile);
    closedir($dir);
}
$obj = $MyModal->getFile()[$_POST['selectedBranch']];
unset($obj['Branches']);
if(!isset($_POST['Users']) && isset($obj['Users']))
    unset($obj['Users']);
if(isset($_POST['Product']) && isset($obj['Product']))
    copyImageFolder($obj['Product'], $MyModal);
else if(isset($obj['Product']))
    unset($obj['Product']);
//check exist table and user select table
if(isset($_POST['flextable']) && isset($obj[$obj['AllNamesLanguage']]['MyFlexTables'])){
    foreach ($obj[$obj['AllNamesLanguage']]['MyFlexTables'] as $keyTable => $value)
        if(isset($obj[$keyTable]))
            copyImageFolder($obj[$keyTable], $MyModal);
}//check exist table and delete all table
else if(isset($obj[$obj['AllNamesLanguage']]['MyFlexTables']))
    foreach ($obj[$obj['AllNamesLanguage']]['MyFlexTables'] as $key => $value){   
        if(isset($obj[$key]))                
            unset($obj[$key]);
        foreach ($obj[$obj['AllNamesLanguage']]['AllNamesLanguage'] as $keylang => $valuelang){
            unset($obj[$keylang][$key]);
            if(isset($obj[$keylang]['MyFlexTables']))
                unset($obj[$keylang]['MyFlexTables']);
        }
        
    }
$myBranch = $MyModal->getFile();
$myBranch[$MyModal->keyId] = $obj;
$MyModal->saveFile($myBranch);
$MyModal->showMessage($MyModal->getModelPage()['MessageModelCreate']);