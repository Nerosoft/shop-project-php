<?php
require 'class_object/ModelJson.php';
interface InterfaceDataView{
    function getView();
}
abstract class Controller extends ModelJson implements InterfaceDataView{
    private $StyleFile;
    private $MyMessageServer;
    private $MyMessageType;
    private $MyDirection;
    public $myMenuApp;
    public $count = 1;
    public $keys;
    function getCount(){
        return $this->count;
    }
    function plusCount(){
        $this->count+=1;
    }
    function getMyMenuApp(){
        return $this->myMenuApp;
    }
    function getMyMessageServer(){
        return $this->MyMessageServer;
    }
    function getMyMessageType(){
        return $this->MyMessageType;
    }
    function getStyleFile(){
        return $this->StyleFile;
    }
    function getMyDirection(){
        return $this->MyDirection;
    }
    function getKeysTable(){
        return $this->keys;
    }
    function __construct($myId = null, $keys = null){
        parent::__construct($myId);
        if(ModelJson::getFileName() !== "Login" && ModelJson::getFileName() !== "Register")
            $this->keys = $keys;
        $this->StyleFile = isset($_COOKIE[$this->getId().'Style']) && !isset($_SESSION['userId'])?$_COOKIE[$this->getId().'Style']:$this->getObj()['Style'];
        $this->MyDirection = $this->getModel2()['direction']['dir'];
        $this->MyMessageServer = $_SESSION['error']??($_SESSION['message']??$this->getModelPage()['LoadMessage']);
        $this->MyMessageType = isset($_SESSION['error'])?'danger':'success';
        if(isset($_SESSION['message']) || isset($_SESSION['error']))
            unset($_SESSION['message'], $_SESSION['error']);
        else if(!isset($_SESSION['userId']) && isset($_GET['id']))
            setcookie('branchId', $_GET['id'], time()+2628000);
        echo<<<HTML
        <html lang="en" dir="{$this->MyDirection}">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>{$this->getTitle()}</title>
            <link href="./asset/css/style.css" rel="stylesheet">
            <link href="./asset/lib/bootstrap.min.css" rel="stylesheet">
            <script src="./asset/lib/jquery.min.js" type="text/javascript"></script>
            <script src="./asset/lib/bootstrap.bundle.min.js" type="text/javascript"></script>
            <script src="./asset/js/script.js" type="text/javascript" defer></script>
            <link href="./asset/css/{$this->getStyleFile()}.css" rel="stylesheet">
            <link rel="stylesheet" href="./asset/css/font-awesome.min.css">
        HTML;
    }
    function initMenuSettingLang(){
        $this->myMenuApp = array();
        foreach ($this->getModel2()['AllNamesLanguage'] as $key => $value){
            $this->myMenuApp[$key] = array($value);
            foreach (array_keys($this->getModel2()) as $key2 => $table) 
                $this->myMenuApp[$key][$table] = $this?->getModel2()[$table]['MYTITLE']??$this->getModelPage()[$table];
        }
        $this->myMenuApp['Logout'] = $this->getModelPage()['Logout'];
    }
    function showPage(){
        $this->initMenu();
        echo <<<HTML
            <div class="start-page container">';
            <button onclick="openForm('#createModel')" class="btn btn-primary">{$this->getButtonModelCreate()}</button>
        HTML;
        if(ModelJson::getFileName() === "Users" || ModelJson::getFileName() === "Product" || ModelJson::getFileName() === "MyFlexTables"){
            $this->callForm($this->getScreenModelCreate(), $this->getButtonModelAdd());
            include 'pis_of_page/table_colume.php';
        }
        $this->showPage2();
    }
    function initMenu(){
        $this->Table = $this->getModel2()['Table'];
        foreach (array_keys($this->getModel2()) as $key2 => $table)
            if(ModelJson::getFileName() === 'Site' && $table === 'Site' && isset($this->getModel2()['MyFlexTables']))
                foreach ($this->getModel2()['MyFlexTables'] as $key => $value){
                    if(isset($this->getObj()[$key]))
                        $this->myMenuApp[$key] = $value;
                }
            else if(isset($_SESSION['userId']) && ModelJson::getFileName() !== 'ChangeLanguage' && ModelJson::getFileName() !== 'SystemLang' && $table === 'MyFlexTables' && isset($this->getModel2()['MyFlexTables']))
                $this->myMenuApp['MyFlexTables'] = array($this->getModelPage()['MyFlexTables'], ...$this->getModel2()['MyFlexTables']);
            else if(isset($_SESSION['userId']) && $table === 'Home'||
                isset($_SESSION['userId']) && $table === 'SystemLang'||
                ModelJson::getFileName() !== 'Site' && $table === 'Site'||
                ModelJson::getFileName() === 'SystemLang' && $table === 'ChangeLanguage'||
                ModelJson::getFileName() === 'ChangeLanguage' && $table === 'ChangeLanguage'||
                
                !isset($_SESSION['userId']) && $table === 'Login'||
                !isset($_SESSION['userId']) && $table === 'Register'||

                isset($_SESSION['userId']) && 
                ModelJson::getFileName() !== 'ChangeLanguage' && 
                ModelJson::getFileName() !== 'SystemLang'&&
                !isset($this->getModel2()['MyFlexTables'][$table])&&
                $table !== 'Style' && 
                $table !== 'Table' &&
                $table !== 'MyFlexTables' && 
                $table !== 'direction' && 
                $table !== 'Login' && 
                $table !== 'Register' && 
                $table !== 'ChangeLanguage' && 
                $table !== 'AllNamesLanguage')
                $this->myMenuApp[$table] = $this->getModel2()[$table]['MYTITLE'];

            if(isset($_SESSION['userId']))
                $this->myMenuApp['Logout'] = $this->getModelPage()['Logout'];
            echo'<link href="./asset/lib/dataTables.bootstrap5.css" rel="stylesheet">'
            .($this->getMyDirection() === 'rtl'?'<link href="./asset/css/arabic.css" rel="stylesheet">':'').
            '<script src="./asset/lib/dataTables.js" type="text/javascript"></script>
            <script src="./asset/lib/dataTables.bootstrap5.js" type="text/javascript"></script></head><body>';
            echo<<<HTML
            <nav class="navbar fixed-top">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">{$this->getAdminDashboard()}</a>
            HTML;
            include 'pis_of_page/button_langstylebranch.php';
            $dir = $this->getMyDirection() === 'rtl'?'end':'start';
            echo<<<HTML
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                    <div class="offcanvas offcanvas-{$dir} text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">
                            <img src="./asset/img/female-avatar.png" class="img-menu" alt="office">    
                            {$this->getOffcanvas()}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            HTML;
            
            foreach ($this->getMyMenuApp() as $key => $item) {
                if(is_array($item)){
                    $classActive = isset($_GET['lang']) && $_GET['lang'] === $key || isset($_GET['id']) && isset($this->getModel2()['MyFlexTables'][$_GET['id']]) ? 'my_active':'';
                    $name = array_shift($item);
                    echo <<<HTML
                        <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle icon_font {$this->getIconByKey($key)} {$classActive}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="span-link">{$name}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                    HTML;
                    foreach ($item as $keyItem=>$myItem){
                        $loc = $this->getUrlName2() === 'SystemLang' || $this->getUrlName2() === 'ChangeLanguage'? 'SystemLang?lang='.$key.'&table='.$keyItem : 'MyFlexTables?id='.$keyItem;
                        $classActive = isset($_GET['table']) && $_GET['table'] === $keyItem && isset($_GET['lang']) && $_GET['lang'] === $key || isset($_GET['id']) && $keyItem === $_GET['id'] && $key === 'MyFlexTables' ? 'my_active':'';
                        echo <<<HTML
                            <li>
                            <a class="dropdown-item icon_font {$this->getIconByKey($keyItem)} {$classActive}" href="{$loc}">
                                <span class="span-link">{$myItem}</span>
                            </a>
                            </li>
                        HTML;
                    }
                    echo '</ul></li>';
                }else{
                    $classActive = $this->getUrlName2() === $key && !isset($_GET['table']) && !isset($_GET['table']) ? 'my_active':'';
                    $loc = (isset($this->getModel2()['MyFlexTables'][$key])||$key==='product'||$key==='about'||$key==='contact'||$key==='project'?'#':'./').$key;
                    echo <<<HTML
                    <li class="nav-item"><a class="nav-link icon_font {$this->getIconByKey($key)} {$classActive}" aria-current="page" href="{$loc}">
                            <span class="span-link">{$item}</span>
                        </a>
                        </li>
                    HTML;
                }    
                
            }

        echo'</ul></div></div></div></nav>';
    }
    function showPage2(){
        $this->getView();
        include 'pis_of_page/end_html.php';
    }
}
require 'class_object/MyLanguage.php';
require 'class_object/BranchClass.php';