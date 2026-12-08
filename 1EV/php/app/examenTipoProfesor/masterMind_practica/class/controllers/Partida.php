<?php
namespace Utils\Controllers;
class Partida {
    static public function get_historico_jugadas_html() : string
    {
        if(empty($_SESSION['jugadas'])){
            return "";
        }
        $html = "";
        foreach (array_reverse($_SESSION['jugadas']) as $jugadaHtml) {
            $html .= $jugadaHtml;
        }
        return $html;
    }

    static public function get_html_intentos(): string
    {
        $total = count($_SESSION['jugadas'] ?? []);
        return "<p class='font-bold'>Intentos realizados: $total / 14</p>";
    }

    static public function get_html_sin_probar() :string
    {
        $faltan = array_diff(Clave::COLORES, $_SESSION['usados'] ?? []);

        if(empty($faltan)){
            return "<p class='text-sm'>Ya has probado todos los colores</p>";
        }

        $html = "";

        foreach ($faltan as $color){
            $html .= "<span class='ficha $color'></span>";
        }

        return $html;
    }

    static public function deshacer_ultima() : void
    {
        if(!empty($_SESSION['jugadas'])){
            array_pop($_SESSION['jugadas']);
        }
    }

    static public function get_html_marcador() :string
    {
        $victorias = $_SESSION['victorias'] ?? 0;
        $derrotas = $_SESSION['derrotas'] ?? 0;
        $totales = $victorias + $derrotas;
        $record = $_SESSION['record'] ?? '-';

        return "<p>Partidas: $totales  | Ganadas: $victorias  | Derrotas: $derrotas  | Record: $record </p>";

    }
}