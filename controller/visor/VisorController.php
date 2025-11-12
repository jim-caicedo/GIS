<?php
class VisorController{
    public function comuna13() {
        $modo=isset($_GET['modo'])?$_GET['modo']:'ciudadano';
        include '../view/visor/VisorComuna13View.php';
    }
}

