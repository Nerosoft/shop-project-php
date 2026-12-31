<?php
require 'class_object/ProductValue.php';
require 'pis_of_page/view.php';
class MyView extends ModelJson implements InterfaceDataView{
    function __construct($idPage){
        parent::__construct($idPage, ProductValue::getKeysObject());
    }
    function callForm($title, $button, $idModel = 'createModel', $index = null, $myObject = null){
        $action = 'ProductCreatePost.php';
        include('all_modal/ProductModal.php');
    }
    function getView(){
        foreach ($this->getMyDataViewProduct() as $index => $myObject) {
            include 'pis_of_page/product_part.php';
            include 'pis_of_page/button_edit.php';
        }
        echo <<<HTML
        <script type="text/javascript">
            $('.mysalary').on('input invalid', function() {
                if (this.validity.valueMissing)
                    this.setCustomValidity('{$this->getRequiredSalary()}');
                else if (this.value < 1 || this.value >= 1000000)
                    this.setCustomValidity('{$this->getInvalidSalary()}');
                else
                    this.setCustomValidity('');
            });
        </script>
        HTML;
       echo '</tbody></table></div>';
    }
    function getLabelName(){
        return $this->getModelPage()['LabelName'];
    }
    function getHintName(){
        return $this->getModelPage()['HintName'];
    }
    function getLabelDescreption(){
        return $this->getModelPage()['LabelDescreption'];
    }
    function getHintDescreption(){
        return $this->getModelPage()['HintDescreption'];
    }
    function getLabelSalary(){
        return $this->getModelPage()['LabelSalary'];
    }
    function getHintSalary(){
        return $this->getModelPage()['HintSalary'];
    }
    function getLabelCategory(){
        return $this->getModelPage()['LabelCategory'];
    }
    function getHintCategory(){
        return $this->getModelPage()['HintCategory'];
    }
}
require 'pis_of_page/init.php';
