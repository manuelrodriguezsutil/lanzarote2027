<?php

class Curso extends Modelo
{
    public string $tabla;

    function __construct()
    {
        $this->tabla = 'cursos';
    }
}
