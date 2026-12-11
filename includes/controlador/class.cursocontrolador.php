<?php

class CursoControlador
{
    static function pintar()
    {
        $contenido = "";

        switch (Campo::val('oper')) {
            case 'cons':
                $contenido = self::cons();
                break;
            case 'modi':
                // $contenido = self::modi();
                break;
            case 'baja':
                $contenido = self::baja();
                break;
            case 'alta':
                $contenido = self::alta();
                break;
            default:
                $contenido = self::listado();
                break;
        }

        return $contenido;
    }

    static function inicializar_elementos()
    {
        $paso               = new Hidden(['nombre' => 'paso']);
        $identificador      = new Hidden(['nombre' => 'id']);
        $nombre             = new Text(['nombre' => 'nombre']);
        $tutor              = new Text(['nombre' => 'id_tutor']);
        $antiguedad         = new RadioButton([
            'nombre' => 'antiguedad',
            'options' => [
                ['value' => '2018', 'texto' => '2018'],
                ['value' => '2019', 'texto' => '2019'],
                ['value' => '2020', 'texto' => '2020'],
                ['value' => '2021', 'texto' => '2021'],
                ['value' => '2022', 'texto' => '2022'],
                ['value' => '2023', 'texto' => '2023'],
                ['value' => '2024', 'texto' => '2024'],
                ['value' => '2025', 'texto' => '2025'],
            ]
        ]);

        Formulario::cargar_elemento($paso);
        Formulario::cargar_elemento($identificador);
        Formulario::cargar_elemento($nombre);
        Formulario::cargar_elemento($tutor);
        Formulario::cargar_elemento($antiguedad);
    }

    // static function modi()
    // {
    //     define("OPERACION", "Modificar");

    //     $curso = new Curso();
    //     $registro = $curso->recuperar(Campo::val('id'));

    //     Formulario::sincro__form_bbdd($registro);
    // }

    static function cons()
    {
        define("OPERACION", 'Consulta');

        $curso = new Curso();
        $registro = $curso->recuperar(Campo::val('id'));

        var_dump($registro);

        Formulario::sincro__form_bbdd($registro);
        self::inicializar_elementos();

        Formulario::disabled(" readonly=\"readonly\" ");
        Formulario::cabecera(Template::volver('/cursos/listado/0', OPERACION . " de cursos"));

        return Formulario::pintar('/cursos/' . Campo::val('oper'));
    }

    static function baja()
    {
        define("OPERACION", "Eliminación");

        $curso = new Curso();

        if (Campo::val('paso') == '1') {
            $curso->eliminar(Campo::val('id'));

            ob_clean();
            header("Location: /usuarios/listado/0");
            exit;
        }

        $registro = $curso->recuperar(Campo::val('id'));
        Formulario::sincro__form_bbdd($registro);

        Campo::val('paso', 1);

        self::inicializar_elementos();

        Formulario::disabled(" readonly=\"readonly\" ");
        Formulario::cabecera(Template::volver('/cursos/listado/0', OPERACION . " de Curso"));

        $boton_baja = "
            <input type=\"submit\"
                class=\"theme-danger btn-solid btn-styled\"
                value=\"Eliminar curso\" />
        ";

        return Formulario::pintar('/cursos/baja', $boton_baja);
    }

    static function alta()
    {
        define("OPERACION", "Alta");

        $curso = new Curso();

        $boton_alta = "<input type=\"submit\" class=\"theme-primary btn-solid btn-styled\" value=\"" . OPERACION . " de curso\" />";

        $disabled = "";
        $mensaje_exito = "";

        self::inicializar_elementos();

        if (Campo::val('paso') == '1') {
            if (!Formulario::validacion()) {
                $datos_insertar               = array();
                $datos_insertar['nombre']     = Campo::val('nombre');
                $datos_insertar['tutor']      = Campo::val('tutor');
                $datos_insertar['antiguedad'] = Campo::val('antiguedad');

                $curso->insertar($datos_insertar);

                $registro = $curso->recuperar(Campo::val('id'));
                Formulario::sincro__form_bbdd($registro);

                $mensaje_exito = "
                    <div class=\"alert theme-success  mb-5 mt-5\" role=\"alert\">
                        <p>" . Idioma::lit('operacion_exito') . "</p>
                    </div>
                ";

                $boton_alta = '';
                $disabled = " disabled=\"disabled\" ";
            }
        }

        Campo::val('paso', 1);

        Formulario::disabled($disabled);
        Formulario::cabecera(Template::volver('/cursos/listado/0', OPERACION . " de cursos"));

        return Formulario::pintar('/cursos/alta', $boton_alta, $mensaje_exito);
    }


    static function listado()
    {
        $contenido = '';

        $curso = new Curso();
        $datos_cursos = $curso->listado([
            'limit' => TOTAL_PAGINAS_LISTADO,
            'offset' => Campo::val('pagina') * TOTAL_PAGINAS_LISTADO
        ]);

        $registros       = $datos_cursos['registros'];
        $total_registros = $datos_cursos['total_registros'];

        $contenido = "
            <a href=\"/cursos/alta\" class=\"theme-primary btn-solid btn-styled\">
                " . Idioma::lit('alta_curso') . " <i class=\"bi bi-plus-lg\"></i>
            </a>
            
            <table style=\"margin-top:15px\" class=\"table\">
                <thead>
                    <tr>
                        <th scope=\"col\">#</th>
                        <th scope=\"col\">ID</th>
                        <th scope=\"col\">" . Idioma::lit('nombre') . "</th>
                        <th scope=\"col\">" . Idioma::lit('tutor') . "</th>
                        <th scope=\"col\"> Antiguedad </th>
                    </tr>
                </thead>
                <tbody>
        ";

        foreach ($registros as $id => $registro) {
            $modificacion = "<a class=\"btn-solid theme-primary\" href=\"/cursos/modi/{$registro['id']}\"><i class=\"bi bi-pencil-square\"></i></a>";
            $baja         = "<a class=\"btn-solid theme-danger\" href=\"/cursos/baja/{$registro['id']}\"><i class=\"bi bi-trash\"></i></a>";
            $consultar    = "<a class=\"btn-solid theme-primary\" href=\"/cursos/cons/{$registro['id']}\"><i class=\"bi bi-search\"></i></a>";

            $contenido .= "
                <tr>
                    <td>{$consultar} {$modificacion} {$baja}</td>
                    <td>" . $registro['id'] . "</td>
                    <td>" . $registro['nombre'] . "</td>
                    <td>" . $registro['id_tutor'] . "</td>
                    <td>" . $registro['antiguedad'] . "</td>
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

        $contenido .= "
            </tbody>
        </table>
        <nav aria-label=\"Page navigation example\">
        <ul class=\"pagination\">
            {$url_anterior}
            {$url_siguiente}
            
        </ul>
        </nav>
        ";

        return $contenido;
    }
}
