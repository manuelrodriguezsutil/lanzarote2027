<?php

require_once "includes/general.php";


echo Template::header('Lanzarote');

$usuario = new Usuario();

switch (Campo::val('seccion')) {
    case 'usuarios':
        //Cargamos la sección usuarios
        $url_form = '/usuarios/' . Campo::val('oper');

        switch (Campo::val('oper')) {
            case 'baja':
                $operacion = Idioma::lit('eliminacion');
                $id = Campo::val('pagina');

            case 'modi':
                $operacion = empty($operacion) ? Idioma::lit('modificacion') : $operacion;
                $id = Campo::val('pagina');
                $url_form .= '/' . $id;

            case 'alta':
                $operacion = empty($operacion) ? Idioma::lit('alta') : $operacion;

                define("OPERACION", $operacion);

                $boton_alta = "<input type=\"submit\" class=\"theme-primary btn-solid btn-styled\" value=\"" . OPERACION . " de usuario\" />";

                $errores = false;
                $disabled = Campo::val('oper') == 'baja' ?  " readonly=\"readonly\" " : '';

                $paso               = new Hidden(['nombre' => 'paso']);
                $identificador      = new Hidden(['nombre' => 'id']);
                $nombre             = new Text(['nombre' => 'nombre']);
                $apellido1          = new Text(['nombre' => 'apellido1']);
                $apellido2          = new Text(['nombre' => 'apellido2']);
                $email              = new Email(['nombre' => 'email']);
                $fecha_nacimiento   = new Date(['nombre' => 'fecha_nacimiento']);

                $datos_select = [
                    'nombre' => 'municipio',
                    'options' => [
                        ['value' => 'arrecife', 'texto' => 'Arrecife'],
                        ['value' => 'teguise', 'texto' => 'Teguise'],
                        ['value' => 'tias', 'texto' => 'Tías'],
                        ['value' => 'yaiza', 'texto' => 'Yaiza'],
                        ['value' => 'haria', 'texto' => 'Haría'],
                        ['value' => 'san-bartolome', 'texto' => 'San Bartolomé'],
                        ['value' => 'tinajo', 'texto' => 'Tinajo'],
                    ]
                ];

                $select_municipio = new Select($datos_select);

                Formulario::cargar_elemento($paso);
                Formulario::cargar_elemento($identificador);
                Formulario::cargar_elemento($nombre);
                Formulario::cargar_elemento($apellido1);
                Formulario::cargar_elemento($apellido2);
                Formulario::cargar_elemento($email);
                Formulario::cargar_elemento($fecha_nacimiento);
                Formulario::cargar_elemento($select_municipio);

                if (Campo::val('paso') == '1') {
                    if (!Formulario::validacion()) {
                        $mensaje_exito = "
                                <div class=\"alert theme-success  mb-5 mt-5\" role=\"alert\">
                                    <p>" . Idioma::lit('operacion_exito') . "</p>
                                </div>
                            ";
                        $boton_alta = '';

                        $disabled = " disabled=\"disabled\" ";

                        switch (Campo::val('oper')) {
                            case 'alta':
                                $datos_insertar = array();
                                $datos_insertar['nombre']           = Campo::val('nombre');
                                $datos_insertar['apellido1']        = Campo::val('apellido1');
                                $datos_insertar['apellido2']        = Campo::val('apellido2');
                                $datos_insertar['fecha_nacimiento'] = Campo::val('fecha_nacimiento');
                                $datos_insertar['email']            = Campo::val('email');

                                $usuario->insertar($datos_insertar);
                                break;
                            case 'modi':
                                $datos_modificar = array();
                                $datos_modificar['nombre']           = Campo::val('nombre');
                                $datos_modificar['apellido1']        = Campo::val('apellido1');
                                $datos_modificar['apellido2']        = Campo::val('apellido2');
                                $datos_modificar['fecha_nacimiento'] = Campo::val('fecha_nacimiento');
                                $datos_modificar['email']            = Campo::val('email');

                                $usuario->modificar($datos_modificar, $id);
                                break;
                            case 'baja':
                                $usuario->eliminar(Campo::val('id'));

                                ob_clean();
                                header("Location: /usuarios/listado/0");
                                exit;
                                break;
                        }
                    }
                } elseif (!empty($id)) {
                    $usuario->sincronizar_con_campo($id);
                }

                /*
                            $this->nombre          = empty($datos['nombre'])         ? ''    : $datos['nombre'];
                            $this->type            = empty($datos['type'])           ? 'text': $datos['type'];
                            $this->literal_error   = empty($datos['literal_error'])  ? ''    : $datos['literal_error'];
                            $this->style_error     = empty($datos['style_error'])    ? ''    : $datos['style_error'];
                            $this->disabled        = empty($datos['disabled'])       ? ''    : $datos['disabled'];
                            $this->esqueleto       = empty($datos['esqueleto'])      ? True  : $datos['esqueleto'];
                            $this->options         = empty($datos['options'])        ? False : $datos['options'];
                */

                Campo::val('paso', 1);

                echo "
                        <a href=\"/usuarios/listado/0\" class=\"btn-solid theme-info mb-5\">Volver <i class=\"bi bi-arrow-return-left\"></i></a>
                        <h1>" . OPERACION . " de usuarios</h1>

                    " . Formulario::pintar($url_form, $boton_alta, $mensaje_exito);
                break;

            default:
                $datos_usuarios = $usuario->listado([
                    'limit'  => TOTAL_PAGINAS_LISTADO,
                    'offset' => Campo::val('pagina') * TOTAL_PAGINAS_LISTADO

                ]);

                $registros       = $datos_usuarios['registros'];
                $total_registros = $datos_usuarios['total_registros'];

                echo "
                    <a href=\"/usuarios/alta\" class=\"theme-primary btn-solid btn-styled\">
                        " . Idioma::lit('alta_usuario') . " <i class=\"bi bi-plus-lg\"></i>
                    </a>
                    
                    <table style=\"margin-top:15px\" class=\"table\">
                        <thead>
                            <tr>
                                <th scope=\"col\">#</th>
                                <th scope=\"col\">ID</th>
                                <th scope=\"col\">" . Idioma::lit('nombre') . "</th>
                                <th scope=\"col\">" . Idioma::lit('apellido1') . "</th>
                                <th scope=\"col\">" . Idioma::lit('apellido2') . "</th>
                                <th scope=\"col\">" . Idioma::lit('fecha_nacimiento') . "</th>
                                <th scope=\"col\">" . Idioma::lit('email') . "</th>
                            </tr>
                        </thead>
                        <tbody>
                    ";

                foreach ($registros as $id => $registro) {
                    $modificacion = "<a class=\"btn-solid theme-primary\" href=\"/usuarios/modi/{$registro['id']}\"><i class=\"bi bi-pencil-square\"></i></a>";
                    $baja         = "<a class=\"btn-solid theme-danger\" href=\"/usuarios/baja/{$registro['id']}\"><i class=\"bi bi-trash\"></i></a>";

                    echo "
                        <tr>
                            <td>{$modificacion} {$baja}</td>
                            <td>" . $registro['id'] . "</td>
                            <td>" . $registro['nombre'] . "</td>
                            <td>" . $registro['apellido1'] . "</td>
                            <td>" . $registro['apellido2'] . "</td>
                            <td>" . formato_DDMMAAAA($registro['fecha_nacimiento']) . "</td>
                            <td>" . $registro['email'] . "</td>
                        </tr>
                    ";
                }

                $url_anterior = '';
                if (Campo::val('pagina') != "0") {
                    $pagina_anterior = Campo::val('pagina') - 1;
                    $url_anterior = "<li class=\"page-item\"><a class=\"page-link\" href=\"/usuarios/listado/{$pagina_anterior}\">" . Idioma::lit('anterior') . "</a></li>";
                }

                $url_siguiente = '';

                if ($total_registros > ((Campo::val('pagina') + 1) * TOTAL_PAGINAS_LISTADO)) {
                    $pagina_siguiente = Campo::val('pagina') + 1;
                    $url_siguiente = "<li class=\"page-item\"><a class=\"page-link\" href=\"/usuarios/listado/{$pagina_siguiente}\">" . Idioma::lit('siguiente') . "</a></li>";
                }
                break;
        }

        echo "
                    </tbody>
                </table>
                <nav aria-label=\"Page navigation example\">
                <ul class=\"pagination\">
                    {$url_anterior}
                    {$url_siguiente}
                    
                </ul>
                </nav>


            ";


        break;

    default:
        echo "
                <div id=\"carouselStacked\" class=\"carousel slide\">
                    <div class=\"d-flex justify-content-between align-items-center\">
                        <h5 class=\"mb-0\">Top controls</h5>
                        <div>
                        <button class=\"btn-icon btn-sm\" type=\"button\" data-bs-target=\"#carouselStacked\" data-bs-slide=\"prev\">
                            <span class=\"carousel-icon-prev\" aria-hidden=\"true\"></span>
                            <span class=\"visually-hidden\">Previous</span>
                        </button>
                        <button class=\"btn-icon btn-sm\" type=\"button\" data-bs-target=\"#carouselStacked\" data-bs-slide=\"next\">
                            <span class=\"carousel-icon-next\" aria-hidden=\"true\"></span>
                            <span class=\"visually-hidden\">Next</span>
                        </button>
                        </div>
                    </div>
                    <div class=\"carousel-inner rounded-5\">
                        <div class=\"carousel-item active\">
                        <img src=\"/img/fondo1.jpeg\" class=\"d-block w-100\" alt=\"...\">
                        </div>
                        <div class=\"carousel-item\">
                        <img src=\"/img/fondo2.avif\" class=\"d-block w-100\" alt=\"...\">
                        </div>
                        <div class=\"carousel-item\">
                        <img src=\"/img/fondo3.avif\" class=\"d-block w-100\" alt=\"...\">
                        </div>
                    </div>
                </div>
            ";
        break;
}

echo Template::footer();
