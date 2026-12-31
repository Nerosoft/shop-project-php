<?php
require 'pis_of_page/view.php';
class MyView extends ModelJson implements InterfaceDataView{
    function getKeysTable(){
        return array('TableProductImage', ...array_keys($this->getModel2()[$this->getUrlName2()]['TableHead']));
    }
    function getTableHead(){
        return $this->getModelPage()['TableHead'];
    }
    function getView(){
        if(isset($this->getObj()[$this->getUrlName2()]))
            foreach (array_reverse($this->getObj()[$this->getUrlName2()]) as $index => $myObject) {
                include 'pis_of_page/flextable_part.php';
                include 'pis_of_page/button_edit.php';
            }
        echo '</tbody></table></div>';
    }
    function getLabel(){
        return $this->getModelPage()['Label'];
    }
    function getHint(){
        return $this->getModelPage()['Hint'];
    }
    function callForm($title, $button, $idModel = 'createModel', $index = null, $myObject = null){
        $action = 'FlexTablesCreatePost?id='.$this->getUrlName2();
        include('all_modal/modal_flex.php');
    }
}
(new MyView())->showPage();