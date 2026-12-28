<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson("SystemLang");
function saveWord($myKeyWord, $MyModal){
    if(isset($_GET['array']))
        $MyModal->file[$myKeyWord][$_GET['table']][$_GET['key']][$_GET['array']] = $_POST['word'];
    else
        $MyModal->file[$myKeyWord][$_GET['table']][$_GET['key']] = $_POST['word'];
}
$MyModal->file = $MyModal->getObj();
if(!isset($_POST['word']) || $_POST['word'] === '')
    $MyModal->showError($MyModal->getTextRequired());
else if(strlen($_POST['word']) < 3 )
    $MyModal->showError($MyModal->getTextLenght());
else if(!isset($_GET['lang']) || !isset($_GET['table']) || !isset($_GET['key']) || !isset($MyModal->getObj()[$_GET['lang']][$_GET['table']][$_GET['key']]) && !isset($_GET['array']) || isset($_GET['array']) && !isset($MyModal->getObj()[$_GET['lang']][$_GET['table']][$_GET['key']][$_GET['array']]))
    $MyModal->showError($MyModal->getModelPage()['ErrorFormInput']);
//check isset all language or name language
else if(isset($_POST['choices'])){
    foreach (is_array($_POST['choices'])?array(...$_POST['choices'], $_GET['lang']=>$_GET['lang']):$MyModal->getModel2()['AllNamesLanguage'] as $key => $value)
        if(is_array($_POST['choices']) && !isset($MyModal->getModel2()['AllNamesLanguage'][$key]))
            $MyModal->showError($MyModal->getModelPage()['ErrorFormInput']);
        else  
            saveWord($key, $MyModal);
}
else
    saveWord($_GET['lang'], $MyModal);
$MyModal->saveModel($MyModal->file);
$MyModal->showMessage($MyModal->getModelPage()['AllLanguageEdit']);
