<?php
namespace Utils\Controllers;

class Jugada
{
    private array $combinacion;
    private int $posiciones = 0;
    private int $colores = 0;
    private string $error = "";

    public function __construct(array $combinacion)
    {
        $this->combinacion = $combinacion;
    }

    public function getError(): string
    {
        return $this->error;
    }

    public function getPosiciones(): int
    {
        return $this->posiciones;
    }

    public function esGanador(): bool
    {
        return $this->posiciones === 4;
    }

    public function validar_jugar(): bool
    {
        if (count($_SESSION['jugadas'] ?? []) >= 14) {
            $this->error = "Has agotado el límite de 14 intentos";
            return false;
        }

        if (count($this->combinacion) !== 4) {
            $this->error = "Debes seleccionar los 4 colores";
            return false;
        }

        // Validar en el servidor que cada color exista en Clave::COLORES
        foreach ($this->combinacion as $color) {
            if (!in_array($color, Clave::COLORES)) {
                $this->error = "Has seleccionado un color no válido";
                return false;
            }
        }

        // Validar que no haya colores repetidos
        if (count(array_unique($this->combinacion)) !== 4) {
            $this->error = "Debes seleccionar 4 colores diferentes";
            return false;
        }

        return true;
    }

    public function jugar(): void
    {
        $claveSecreta = Clave::get_clave();

        for ($i = 0; $i < 4; $i++) {
            if ($this->combinacion[$i] === $claveSecreta[$i]) {
                $this->posiciones++;
                $this->colores++;
            } elseif (in_array($this->combinacion[$i], $claveSecreta)) {
                $this->colores++;
            }
        }
    }

    public function save_jugada(): void
    {
        // 1. HTML compacto para el histórico (fichas + círculos de aciertos)
        $html = "<div class='flex gap-2 mt-1'>";
        foreach ($this->combinacion as $color) {
            $html .= "<span class='ficha $color'></span>";
        }
        $html .= "</div>";

        $html .= "<div class='flex gap-2 mt-2'>";
        $html .= "<span class='rounded-full flex items-center justify-center font-bold text-sm' style='background-color: darkgray; color: green;'>{$this->posiciones}</span>";
        $html .= "<span class='rounded-full flex items-center justify-center font-bold text-sm' style='background-color: darkgray; color: red;'>{$this->colores}</span>";
        $html .= "</div>";

        if (!isset($_SESSION['jugadas'])) {
            $_SESSION['jugadas'] = [];
        }
        $_SESSION['jugadas'][] = $html;

        if (!isset($_SESSION['conteo_colores'])) {
            $_SESSION['conteo_colores'] = [];
        }
        foreach ($this->combinacion as $color) {
            if (!isset($_SESSION['conteo_colores'][$color])) {
                $_SESSION['conteo_colores'][$color] = 0;
            }
            $_SESSION['conteo_colores'][$color]++;
        }
    }

    /**
     * Es un poco guarrada encadenar todos los html para que quede bonito
     * @return string
     */
    public function get_html_jugada_actual(): string
    {
        $numeroJugada = count($_SESSION['jugadas'] ?? []);

        $html = "<div class='bg-base-200 rounded-xl p-6 mb-6'>";
        $html .= "<h3 class='font-bold text-lg mb-4'>Resultado de la jugada Actual número $numeroJugada</h3>";

        $html .= "<div class='flex justify-center gap-3 my-4'>";
        foreach ($this->combinacion as $color) {
            $html .= "<span class='ficha $color'></span>";
        }
        $html .= "</div>";

        $html .= "<div class='divider'></div>";

        $html .= "<div class='grid grid-cols-2 text-center'>";
        $html .= "<div>";
        $html .= "<p class='text-2xl font-bold text-success'>{$this->posiciones}</p>";
        $html .= "<p class='text-sm text-base-content/70'>Posiciones correctas</p>";
        $html .= "</div>";
        $html .= "<div>";
        $html .= "<p class='text-2xl font-bold text-warning'>{$this->colores}</p>";
        $html .= "<p class='text-sm text-base-content/70'>Colores correctos</p>";
        $html .= "</div>";
        $html .= "</div>";

        $html .= "</div>";

        return $html;
    }
}