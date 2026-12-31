<?php
$MyModal = new MyView(ModelJson::getFileName());
if(ModelJson::getFileName() === "Site" || ModelJson::getFileName() === "SystemLang" || ModelJson::getFileName() === "MyStyle"){
    $MyModal->initMenu();
    $MyModal->showPage2();
}
else
    $MyModal->showPage();