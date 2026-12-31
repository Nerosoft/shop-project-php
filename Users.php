<?php
require 'class_object/Users.php';
require 'pis_of_page/view.php';
class MyView extends ModelJson implements InterfaceDataView{
    function __construct($idPage){
        parent::__construct($idPage, Users::getKeysObject());
    }
    function callForm($title, $button, $idModel = 'createModel', $index = null, $myObject = null){
        $action = 'SettingUsersCreatePost.php';
        include('all_modal/modal_setting_users_table.php');
    }
    function getView(){
        if(isset($this->getObj()['Users']))
            foreach (array_reverse(Users::fromArray($this->getObj()['Users'])) as $index => $myObject) {
                echo <<<HTML
                    <tr>
                        <td>{$this->getCount()}</td>
                        <td>{$myObject->getName()}</td>
                        <td>***************</td>
                        <td>***************</td>
                        <td>
                    HTML;
                include 'pis_of_page/button_edit.php';
            }
        echo '</tbody></table></div>';
    }
}
require 'pis_of_page/init.php';