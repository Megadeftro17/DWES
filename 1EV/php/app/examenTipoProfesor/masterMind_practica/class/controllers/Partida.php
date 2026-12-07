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
}