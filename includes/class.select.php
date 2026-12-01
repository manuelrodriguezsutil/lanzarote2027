<?php

class Select extends Elemento
{
    function __construct($datos = [])
    {
        $datos['esqueleto'] = True;
        $datos['disabled']  = '';
        $datos['type']  = 'select';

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

        $salida .= "
            {$this->previo_envoltorio}
            <select id=\"id{$this->nombre}\" name=\"{$this->nombre}\" class=\"form-control {$this->style_error}\">
        ";

        foreach ($this->options as $opcion) {
            $selected = '';
            if ($valor === $opcion['value'])
                $selected = 'selected';

            $salida .= "
                <option value=\"{$opcion['value']}\" {$selected}>
                    {$opcion['texto']} 
                </option>
            ";
        }

        $salida .= "
            </select>
            {$this->literal_error}
            {$this->post_envoltorio}
        ";

        return $salida;
    }
}

// datos = [
//     'nombre' => 'x',
//     'options' => [
//         ['value' => 'y', 'texto' => 'z'],
//         ['value' => 'y', 'texto' => 'z'],
//         ...
//     ]
// ]

// {$this->previo_envoltorio}
// <select id=\"id{$this->nombre}\" name=\"{$this->nombre}\">

// <label for="ciudad">Elige una ciudad:</label>
// <select id="ciudad" name="ciudad" required>
//   <option value="" disabled selected>Selecciona una opción</option>
//   <option value="madrid">Madrid</option>
//   <option value="sevilla">Sevilla</option>
//   <option value="las-palmas">Las Palmas de Gran Canaria</option>
// </select>

// return "
//     {$this->previo_envoltorio}
//     <input {$this->disabled} value=\"" . Campo::val($this->nombre) . "\" name=\"{$this->nombre}\" type=\"{$this->type}\" class=\"{$this->style} form-control\" id=\"id{$this->nombre}\" placeholder=\"" . Idioma::lit('placeholder_' . $this->nombre) . "\" >
//     {$this->literal_error}
//     {$this->post_envoltorio}
// ";