<?php
 
        $action = (isset($_SESSION['userId'])?'ChangeLanguagePost':'ChangeLangPost').'?id='.$this->getUrlName2();
        $idModel = 'lang_modal';
        $style_lang = $this->getLanguage();
        $error = $this->getChangeLang();
        $title = $this->getModelTitle();
        $button = $this->getModelButton();
        $state = 'AllNamesLanguage';
        $data = $this->getMyLanguage();
        include 'all_modal/style_lang_form.php';

        $idModel = 'style_modal';
        $style_lang = $this->getStyleFile();
        $error = $this->getChangeStyle();
        $title = $this->getModalTitleStyle();
        $button = $this->getModalButtonStyle();
        $state = 'Style';
        $data = $this->getStyle();  
        include 'all_modal/style_lang_form.php';

        $idModel = 'branch_modal';
        $style_lang = $this->getId();
        $error = $this->getActiveBranch();
        $title = $this->getChangeTitleBranch();
        $button = $this->getChangeButtonBranch();
        $state = 'branch';
        $data = $this->getMyBranch();
        if(isset($_SESSION['userId']))
            $action = ('BranchChangePost?id='.$this->getUrlName2());
        include 'all_modal/style_lang_form.php';
?>
        <script type="text/javascript">
            function changeLangStyle(el, style_lang, idModal, error){
                validForm2(idModal);
                if(el.value !== style_lang)
                    $(idModal).find('.flexCheck')[0].setCustomValidity('');
                else
                    el.setCustomValidity(error);
                
                if(idModal === '#lang_modal'){
                    $(idModal).find('#allbranchbox').empty();
                    allKeyBranch = JSON.parse('<?php echo json_encode($this->getBranchLanguage())?>');
                    for (const key in allKeyBranch) {
                        if(allKeyBranch[key]['lang'][el.value] && key != '<?php echo$this->getId()?>')
                            $(idModal).find('#allbranchbox').append(`
                                <div class="col-md-auto">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <input onchange="optionBranch('all_branch2')" type="checkbox" id="choices[]" class="all_branch form-check-input branch-check" name="choices[${key}]" value="${key}">
                                            <label class="form-check-label" for="choices[]">
                                            ${allKeyBranch[key]['Name']}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            `);
                    }
                    if(($(idModal).find('#allbranchbox').children().length+1) == '<?php echo count($this->getBranch())?>'){
                        $(idModal).find('#allbranchbox').prepend(`
                            <div class="col-lg-auto pt-2">
                                <div class="form-group">
                                    <input onchange="optionBranch()" name="choices"  class="all_branch2 form-check-input branch-check" type="checkbox">
                                    <label class="form-check-label"><?php echo $this->getUrlName2()!== "Login" && $this->getUrlName2()!== "Register"? $this->getAllBranches():""?></label>
                                </div>
                            </div>
                        `);
                    }
                }
                else if(idModal === '#style_modal' && $(idModal).find('#allbranchbox').hasClass('hidden_style'))
                    $(idModal).find('#allbranchbox').removeClass('hidden_style');
            }
            $('#lang_modal,#style_modal,#branch_modal,#branch_modal2').find('#click_button').on('click', function(){
                let idmodal = $(this).parent().parent().parent().parent().parent().attr('id');
                restLangStyleBranch(idmodal);
                if(idmodal === 'lang_modal' && $('#lang_modal').find('input[name="id"]:checked').val() === '<?php echo$this->getLanguage()?>'||
                    idmodal === 'branch_modal' && $('#branch_modal').find('input[name="id"]:checked').val() === '<?php echo$this->getId()?>'||
                    idmodal === 'branch_modal2' && $('#branch_modal2').find('input[name="id"]:checked').val() === '<?php echo$this->getId()?>'||
                    idmodal === 'style_modal' && $('#style_modal').find('input[name="id"]:checked').val() === '<?php echo$this->getStyleFile()?>')
                    $('#'+idmodal).find('input[name="id"]:checked')[0].setCustomValidity(idmodal==='branch_modal2'?'<?php echo(isset($_SESSION['userId'])||$this->getUrlName2() === 'Site'?'':$this->getActiveBranchProject())?>':(idmodal==='branch_modal'?'<?php echo$this->getActiveBranch()?>':(idmodal==='lang_modal'?'<?php echo$this->getChangeLang()?>':'<?php echo$this->getChangeStyle()?>')));
            });
        </script>


<div style="position: fixed; top: 0; right: 10px; z-index: 9999; max-height: 90vh; overflow-y: auto;">
    <?php
        echo<<<HTML
            <div id="toastId" class="toast text-bg-{$this->getMyMessageType()} mt-2">
                <script>
                    (new bootstrap.Toast($('#toastId').on("hidden.bs.toast", function () {
                    $(this).remove();
                    }), { delay: 9000 })).show();
                </script>
                <div class="tost-message">
                    <div class="toast-body">{$this->getMyMessageServer()}</div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
            </div>
        HTML;
    ?>
</div>

</body>
</html>