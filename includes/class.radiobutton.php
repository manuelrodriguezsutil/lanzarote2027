<?php

class RadioButton extends Elemento
{
    function __construct($datos = [])
    {
        $datos['type'] = 'radio';

        parent::__construct($datos);
    }

    function validar()
    {
        if (empty(Campo::val($this->nombre))) {
            $this->error = true;
            Formulario::$numero_errores++;
        }
    }

    function pintar()
    {
        $this->previo_pintar();
        $salida = "";

        $valor = Campo::val($this->nombre);

        // $salida .= "
        //     {$this->previo_envoltorio}
        //     <select id=\"id{$this->nombre}\" name=\"{$this->nombre}\" class=\"form-control {$this->style_error}\">
        // ";

        $salida .= "{$this->previo_envoltorio}";

        foreach ($this->options as $opcion) {
            $selected = '';
            if ($valor === $opcion['value'])
                $selected = 'checked';

            $salida .= "

            <label for=\"id{$this->nombre}\" class=\"form-check-label\">
                <input {$this->disabled} value=\"{$opcion['value']}\" {$selected} type=\"{$this->type}\" class=\"{$this->style} form-check-input\" id=\"id{$this->nombre}\" />

                {$opcion['texto']}
            </label>
            ";

            // $salida .= "
            //     <option value=\"{$opcion['value']}\" {$selected}>
            //         {$opcion['texto']} 
            //     </option>
            // ";
        }

        $salida .= "
            {$this->literal_error}
            {$this->post_envoltorio}
        ";

        return $salida;
    }
}
