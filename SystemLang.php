<?php
require 'auth/view.php';
class MyView extends Controller{
    function __construct($MyId){
        parent::__construct($MyId, !(isset($_GET['lang']) && isset($_GET['table']))?array('LanguageName', 'LanguageValue'):array('LanguageValue'));
        $this->initMenuSettingLang();
    }
    function getMyDataView(){
        if(isset($_GET['lang']) && isset($_GET['table']))
            return $this->getObj()[$_GET['lang']][$_GET['table']];
        else{
            $tableData = array();
            foreach ($this->getModel2()['AllNamesLanguage'] as $key=>$value)
                $tableData[$key] = $this->getObj()[$key];
            return $tableData;
        }
    }
    function getView(){
        echo '<div class="start-page container">';
        include 'pis_of_page/table_colume.php';
        if(!(isset($_GET['lang']) && isset($_GET['table'])))
            foreach ($this->getMyDataView() as $keyLanguage => $myValue)
                foreach ($myValue as $keyPage => $table)
                    foreach ($table as $keyabc => $myValue)
                        if(is_array($myValue))
                            foreach ($myValue as $key2 => $myValue)
                            {
                                echo <<<HTML
                                    <tr>
                                        <td>{$this->getCount()}</td>
                                        <td>{$this->getModel2()['AllNamesLanguage'][$keyLanguage]}</td>
                                        <td>{$myValue}</td>
                                        <td>
                                HTML;
                                
                                $title = $this->getScreenModelEdit();
                                $button = $this->getButtonModelEdit();
                                $idModel = "editModel".$this->getCount();
                                $action = 'SystemLangEditPost.php?lang='.$keyLanguage.'&table='.$keyPage.'&key='.$keyabc.'&array='.$key2;
                                include('all_modal/modal_lang_page.php');
                            }
                        else{
                            echo <<<HTML
                                <tr>
                                    <td>{$this->getCount()}</td>
                                    <td>{$this->getModel2()['AllNamesLanguage'][$keyLanguage]}</td>
                                    <td>{$myValue}</td>
                                    <td>
                            HTML;
                            
                            $title = $this->getScreenModelEdit();
                            $button = $this->getButtonModelEdit();
                            $idModel = "editModel".$this->getCount();
                            $action = 'SystemLangEditPost.php?lang='.$keyLanguage.'&table='.$keyPage.'&key='.$keyabc;
                            include('all_modal/modal_lang_page.php');
                        }    
        else
            foreach ($this->getMyDataView() as $keyLanguage => $myValue) {
                if(is_array($myValue))
                    foreach ($myValue as $key => $myValue){
                        echo <<<HTML
                            <tr>
                                <td>{$this->getCount()}</td>
                                <td>{$myValue}</td>
                                <td>
                        HTML;
                        
                        $title = $this->getScreenModelEdit();
                        $button = $this->getButtonModelEdit();
                        $idModel = "editModel".$this->getCount();
                        $action = 'SystemLangEditPost.php?lang='.$_GET['lang'].'&table='.$_GET['table'].'&key='.$keyLanguage.'&array='.$key;
                        include('all_modal/modal_lang_page.php');
                    }
                else{
                    echo <<<HTML
                        <tr>
                            <td>{$this->getCount()}</td>
                            <td>{$myValue}</td>
                            <td>
                    HTML;
                    $title = $this->getScreenModelEdit();
                    $button = $this->getButtonModelEdit();
                    $idModel = "editModel".$this->getCount();
                    $action = 'SystemLangEditPost.php?lang='.$_GET['lang'].'&table='.$_GET['table'].'&key='.$keyLanguage;
                    include('all_modal/modal_lang_page.php');
                }
            }
        echo '</tbody></table></div>';

    }
    function getSelectAll(){
        return $this->getModelPage()['LanguageSelectAll'];
    }
    function getText(){
        return $this->getModelPage()['Text'];
    }
    function getWordHint(){
        return $this->getModelPage()['WordHint'];
    }
}
require 'auth/init.php';