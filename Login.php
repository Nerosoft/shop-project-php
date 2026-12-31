<?php
require 'pis_of_page/view.php';
class MyView extends ModelJson implements InterfaceDataView{
        //for register
        function getLabelConfirmPassword(){
            return $this->getModelPage()['LabelConfirmPassword'];
        }
        function getHintConfirmPassword(){
            return $this->getModelPage()['HintConfirmPassword'];
        }
        function getButtonForgetPassword2(){
            return $this->getModelPage()['ButtonForgetPassword'];
        }
        //for login
        function getButtonForgetPassword(){
            return $this->getModelPage()['ButtonForgetPassword'];
        }
        function getModalForgetPasswordTitle(){
            return $this->getModelPage()['ModalForgetPasswordTitle'];
        }
        function getModalForgetPasswordButton(){
            return $this->getModelPage()['ModalForgetPasswordButton'];
        }
        function getPageLogin(){
            echo <<<HTML
            <button onclick="openForm('#forgetpasswordmodal')" type="button" class="btn btn-success" >{$this->getButtonForgetPassword()}</button>
            HTML;
            $title = $this->getModalForgetPasswordTitle();
            $button = $this->getModalForgetPasswordButton();
            $idModel = "forgetpasswordmodal";
            $action = 'LoginForgetPasswordPost.php';
            include('all_modal/modal_setting_users_table.php');
            return "register";
        }
        function getPageRegister(){
            echo <<<HTML
            <button onclick="showMessageProg()" type="button" class="btn btn-success btinfo">{$this->getButtonForgetPassword2()}</button>
            HTML;
            return "login";
        }
        function getView(){
            echo<<<HTML
                <link href="./asset/css/login_register.css" rel="stylesheet"></head><body>
                <div class="container">
                    <div id="createModel" class="register">
                        <h4>
            HTML;
            include 'pis_of_page/button_langstylebranch.php';
            $actionUrl = $this->getUrlName2() === "Login"?"LoginPost":"RegisterPost";
            echo<<<HTML
                <a href="./site" class="navbar-brand fa fa-truck fa-2x pointer icon_modal"></a>
                </h4>
                    <h4>{$this->getTitleForm()}</h4>
                <form method='POST' action="{$actionUrl}">
            HTML;
            include "all_modal/login_register_input.php";
            if($this->getUrlName2() === "Register"){
                echo<<<HTML
                    <div class="form-group">
                        <i class="fa fa-lock fa-2x"></i>
                        <label for="password_confirmation">{$this->getLabelConfirmPassword()}</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                        placeholder="{$this->getHintConfirmPassword()}"
                        title="{$this->getHintConfirmPassword()}"
                        oninput="handleInputPassConfirmPass(this, '{$this->getRequiredConfirmPassword()}', '{$this->getInvalidConfirmPassword()}', 'password')"
                        oninvalid="handleInputPassConfirmPass(this, '{$this->getRequiredConfirmPassword()}', '{$this->getInvalidConfirmPassword()}', 'password')"
                        minlength="8" 
                        required>
                    </div>
                    <script>
                        function handleInputPassConfirmPass(event, req, inv, id){
                            if (event.validity.valueMissing)
                                event.setCustomValidity(req);
                            else if (event.validity.tooShort)
                                event.setCustomValidity(inv);
                            else if(event.value === $('#'+id).val()){
                                event.setCustomValidity('');
                                $('#'+id)[0].setCustomValidity('');
                            }
                            else if($(event).attr('id') === 'password' && event.value !== $('#'+id).val() && $('#'+id).val().length >=8){
                                event.setCustomValidity('');
                                $('#'+id)[0].setCustomValidity('{$this->getPasswordDosNotMatch()}');
                            }
                            else if(event.value !== $('#'+id).val() && $('#'+id).val().length >=8)
                                event.setCustomValidity('{$this->getPasswordDosNotMatch()}');
                            else if($(event).attr('id') === 'password')
                                event.setCustomValidity('');
                        }
                    </script>
                HTML;
                include('all_modal/setting_users_iput.php');
            }
            $button = $this->getButtonName();
            include 'pis_of_page/button_valid.php';
            echo '</form>';
            $url = $this->getUrlName2() === "Login"?$this->getPageLogin():$this->getPageRegister();
            echo<<<HTML
                <button type="button" onclick="openForm('#branch_modal2')" class="btn btn-info">{$this->getDbKeyLabel()}</button>
                <button onclick="openForm('#setupprojectmodal')" type="button" class="btn btn-danger" >{$this->getButtonSetupProject()}</button>
                <a href="{$url}" class="navbutton btn btn-info mt-2">{$this->getRegisterLoginPage()}</a>
                </div>
                </div>
            HTML;
            $title = $this->getModalTitleProject();
            $button = $this->getModalButtonProject();
            $action = 'SetupProject?id='.$this->getUrlName2();
            $idModel = "setupprojectmodal";   
            include 'all_modal/show_password.php';
            include 'all_modal/model_branch_inputs.php';
            echo '</div></div>';
            include('all_modal/end_model.php');
            foreach ($this->getFile() as $key => $obj)
                if(isset($obj['Branches'])){
                    $data[$key] = new Branch($obj['Branches'][$key]['Name']);
                    if(isset($obj['Branches'][$this->getId()]))
                        $style_lang = $key;
                }
            $idModel = 'branch_modal2';
            $error = $this->getActiveBranchProject();
            $title = $this->getBranchProjectTitle();
            $button = $this->getBranchProjectButton();
            $state = 'branch2';
            $action = 'ChangeLangPost?id='.$this->getUrlName2();
            include "all_modal/style_lang_form.php";
        }
    }
new MyView(ModelJson::getFileName())->showPage2();