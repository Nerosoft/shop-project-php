<?php
require 'pis_of_page/view.php';
class MyView extends ModelJson implements InterfaceDataView{
    function getKeysTable(){
        return MyLanguage::getKeysObject();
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