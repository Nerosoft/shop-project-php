<?php
require 'auth/view.php';
class MyView extends Controller{
    function __construct($MyId){
        parent::__construct($MyId, MyLanguage::getKeysObject());
        $this->initMenuSettingLang();
    }
    function getView(){
        $title = $this->getScreenModelCreate();
        $button = $this->getButtonModelAdd();
        $action = 'ChangeLanguageCreatePost.php';
        include('all_modal/modal_change_language.php');
        include "pis_of_page/input_language.php";
        echo '</select></div>';
        include('all_modal/end_model.php');
        include 'pis_of_page/table_colume.php';
        $myStateStyleLang ='AllNamesLanguage';
        include 'pis_of_page/style_lang_view.php';
        echo '</tbody></table></div>';
    }
}
require 'auth/init.php';