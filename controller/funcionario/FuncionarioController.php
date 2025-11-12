<?php
include_once "../model/funcionario/FuncionarioModel.php";
include_once "../model/MasterModel.php";

class FuncionarioController {
    public function panel() {
        $objeto = new MasterModel(); // Instancia del modelo

        // Contar registros de diferentes tablas
        $totalSenales = $this->contarRegistros($objeto, 'solicitud_senales');
        $totalReductores = $this->contarRegistros($objeto, 'solicitud_reductores');
        $totalAccidentes = $this->contarRegistros($objeto, 'registro_accidentes');

        // Incluir la vista del panel de funcionarios y pasar los datos
        include '../view/funcionario/PanelFuncionarioView.php';

        // Cerrar conexión
        $objeto->close();
    }

    public function contarRegistros($objeto, $tabla, $condicion = null) {
        // Llama al método cantidadRegistros del modelo
        $cantidad = $objeto->cantidadRegistros($tabla, $condicion);

        // Devuelve la cantidad de registros
        return $cantidad;
    }
}