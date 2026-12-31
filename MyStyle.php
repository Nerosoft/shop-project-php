<?php
require 'pis_of_page/view.php';
class MyView extends ModelJson implements InterfaceDataView{
    function __construct($idPage){
        parent::__construct($idPage, MyLanguage::getKeysObject());
    }
    function getView(){
        echo '<div class="start-page container">';
        include 'pis_of_page/table_colume.php';
        $myStateStyleLang = 'Style';
        $valueDataView = $this->getStyle();
        include 'pis_of_page/style_lang_view.php';
        echo '</tbody></table></div>';
    }
}
require 'pis_of_page/init.php';