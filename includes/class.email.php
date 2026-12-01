<?php

class Email extends Elemento
{
    function __construct($datos = [])
    {
        $datos['type'] = 'email';
        parent::__construct($datos);
    }

    function validar()
    {
        if (!filter_var(Campo::val($this->nombre), FILTER_VALIDATE_EMAIL)) {
            $this->error = True;

            Formulario::$numero_errores++;
        }
    }
}
