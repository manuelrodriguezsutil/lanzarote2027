<?php

class Elemento
{
    public $nombre;
    public $type;
    public $literal_error;
    public $style_error;
    public $disabled;
    public $esqueleto;
    public $options;
    public $error;
    public $previo_envoltorio;
    public $post_envoltorio;
    public $style;

    function __construct($datos = [])
    {
        $this->nombre          = empty($datos['nombre'])         ? ''    : $datos['nombre'];
        $this->type            = empty($datos['type'])           ? 'text' : $datos['type'];
        $this->literal_error   = empty($datos['literal_error'])  ? ''    : $datos['literal_error'];
        $this->style_error     = empty($datos['style_error'])    ? ''    : $datos['style_error'];
        $this->disabled        = empty($datos['disabled'])       ? ''    : $datos['disabled'];
        $this->esqueleto       = is_null($datos['esqueleto'])    ? True  : $datos['esqueleto'];
        $this->options         = empty($datos['options'])        ? False : $datos['options'];
    }


    protected function previo_pintar()
    {
        if ($this->error && $this->esqueleto) {
            $this->literal_error = '<span class="errorspan">' . Idioma::lit('valor_obligatorio') . '</span>';
            $this->style_error = 'error';
        }


        if ($this->disabled) {
            $this->disabled = ' readonly="readonly" ';
        }


        if ($this->esqueleto) {
            $this->previo_envoltorio = "
                <div class=\"form-field mb-4 {$this->style_error}\">
                    <label for=\"id{$this->nombre}\" class=\"form-label\">" . Idioma::lit($this->nombre) . "</label>
            
            ";

            $this->post_envoltorio = '</div>';
        }
    }


    function pintar()
    {
        $this->previo_pintar();

        return "
            {$this->previo_envoltorio}
            <input {$this->disabled} value=\"" . Campo::val($this->nombre) . "\" name=\"{$this->nombre}\" type=\"{$this->type}\" class=\"{$this->style} form-control\" id=\"id{$this->nombre}\" placeholder=\"" . Idioma::lit('placeholder_' . $this->nombre) . "\" >
            {$this->literal_error}
            {$this->post_envoltorio}
        ";
    }

    function validar() {}
}
