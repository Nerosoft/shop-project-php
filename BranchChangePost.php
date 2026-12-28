<?php
require 'class_object/ModelJson.php';
$MyModal = new ModelJson();
$_SESSION['userId'] = $MyModal->keyId;
$MyModal->showMessage($MyModal->getFile()[$MyModal->keyId][$MyModal->getFile()[$MyModal->keyId]['AllNamesLanguage']][$MyModal->getBackPage()]['SuccessfullyChangeBranch']);