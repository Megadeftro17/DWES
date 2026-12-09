<?php
namespace Utils\Controllers;

class Partida
{
    static public function get_historico_jugadas_html(): string
    {
        if (empty($_SESSION['jugadas'])) {
            return "";
        }

        $html = "";
        foreach ($_SESSION['jugadas'] as $indice => $jugadaHtml) {
            $html .= "<div class='mb-4'>";
            $html .= "<span class='text-sm text-base-content/70'>$indice</span>";
            $html .= $jugadaHtml;
            $html .= "</div>";
        }
        return $html;
    }

    // a
    static public function get_html_porcentajes(): string
    {
        $conteos = $_SESSION['conteo_colores'] ?? [];

        $html = "<h3 class='font-bold mb-4'>Total de colores usados hasta ahora</h3>";
        $html .= "<div class='flex justify-center gap-3 my-4'>";

        $maxUsos = 0;
        foreach (Clave::COLORES as $color) {
            $cantidad = $conteos[$color] ?? 0;
            if ($cantidad > $maxUsos) {
                $maxUsos = $cantidad;
            }
            $html .= "<span class='ficha $color flex items-center justify-center font-bold text-white'>$cantidad</span>";
        }
        $html .= "</div>";

        if ($maxUsos > 0) {
            $masUsados = [];
            foreach (Clave::COLORES as $color) {
                if (($conteos[$color] ?? 0) === $maxUsos) {
                    $masUsados[] = $color;
                }
            }
            $textoColores = implode(", ", $masUsados);
            $html .= "<p class='text-sm mt-2'>Color más utilizado: <strong>$textoColores</strong> ($maxUsos veces)</p>";
        } else {
            $html .= "<p class='text-sm mt-2'>Todavía no se ha utilizado ningún color.</p>";
        }

        return $html;
    }
}