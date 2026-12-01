<?php

class Hidden extends Elemento
{
    function __construct($datos = [])
    {
        $datos['esqueleto'] = False;
        $datos['disabled']  = '';
        $datos['type']  = 'hidden';

        parent::__construct($datos);
    }

    function validar()
    {
        $this->error = True;
    }
}
