<?php

class Date extends Elemento
{
    function __construct($datos = [])
    {
        $datos['type'] = 'date';
        parent::__construct($datos);
    }

    function validar()
    {
        if (!fecha_valida(Campo::val($this->nombre))) {
            $this->error = True;

            Formulario::$numero_errores++;
        }
    }
}
