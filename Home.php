<?php
require 'class_object/CustomTable.php';
require 'pis_of_page/view.php';
class MyView extends ModelJson implements InterfaceDataView{
    function __construct($idPage){
        parent::__construct($idPage, CustomTable::getKeysObject());
    }
    function getView(){
        $title = $this->getScreenModelCreate();
        $button = $this->getButtonModelAdd();
        $action = 'HomeCreatePost.php';
        include('all_modal/modal_custome_table.php');
        echo <<<HTML
                <div class="form-group">
                    <i class="fa fa-home fa-2x"></i>
                    <label for="lang_name" class="form-label">{$this->getLabelInputNumber()}</label>
                    <input 
                    title='{$this->getHintInputNumber()}'
                    min="1" 
                    max="8" 
                    required
                    type="number" name="input_number" id="input_number"  placeholder='{$this->getHintInputNumber()}' class="form-control">
                </div>
            HTML;
        include "pis_of_page/input_language.php";
        echo <<<HTML
                <option value="" selected>{$this->getModelPage()['ALLMyLangSystem']}</option>
                </select>
                </div>
            HTML;
        include('all_modal/end_model.php');

        include 'pis_of_page/table_colume.php';

        if(isset($this->getModel2()['MyFlexTables']))
            foreach (array_reverse(CustomTable::fromArray($this)) as $index => $myObject) {
                echo <<<HTML
                    <tr>
                        <td>{$this->getCount()}</td>
                        <td>{$myObject->getName()}</td>
                        <td>
                HTML;
                $title = $this->getScreenModelEdit();
                $button = $this->getButtonModelEdit();
                $action = 'HomeEditPost.php';
                $idModel = "editModel".$index;
                include('all_modal/modal_custome_table.php');
                include('all_modal/end_model.php');
                include 'pis_of_page/button_edit.php';
            }

            echo<<<HTML
            </tbody></table></div>
            <script type="text/javascript">
                $('#input_number').on('input invalid', function() {
                    if (this.validity.valueMissing)
                        this.setCustomValidity('{$this->getInputNumberTableIsReq()}');
                    else if (this.value < 1 || this.value > 8)
                        this.setCustomValidity('{$this->getInputNumberTableIsInv()}');
                    else
                        this.setCustomValidity('');
                });
            </script>
            HTML;
    }
    function getLabelName(){
        return $this->getModelPage()['LabelName'];
    }
    function getHintName(){
        return $this->getModelPage()['HintName'];
    }
    function getLabelInputNumber(){
        return $this->getModelPage()['LabelInputNumber'];
    }
    function getHintInputNumber(){
        return $this->getModelPage()['HintInputNumber'];
    }
    function makeCreateModal($title, $button){
           
            
    }
}
require 'pis_of_page/init.php';