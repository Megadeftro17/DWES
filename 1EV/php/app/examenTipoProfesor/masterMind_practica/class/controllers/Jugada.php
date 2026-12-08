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

    public function validar_jugar(): bool
    {
        if(count($_SESSION["jugadas"] ?? []) >= 14){
            $this->error = "Has alcanzado el límite de 14 intentos";
            return false;
        }
        if(count($this->combinacion) !== 4 || count(array_unique($this->combinacion)) !== 4){
            $this->error = "Debes seleccionar 4 colores diferentes";
            return false;
        }
        return true;
    }

    public function getError() : string
    {
        return $this->error;
    }

    public function jugar(): void
    {
        $claveSecreta = Clave::get_clave();

        for ($i = 0; $i < 4; $i++) {
            if ($this->combinacion[$i] === $claveSecreta[$i]) {
                $this->posiciones++;
            } elseif (in_array($this->combinacion[$i], $claveSecreta)) {
                $this->colores++;
            }
        }

        // Array de los colores usados
        $_SESSION['usados'] = array_unique(array_merge($_SESSION['usados'] ?? [], $this->combinacion));
    }

    public function save_jugada(): string
    {
        $html = "<div class='flex items-center justify-between bg-base-200 rounded-xl p-4 mb-3'>";
        $html .= "<div class='flex gap-2'>";
        foreach ($this->combinacion as $color) {
            $html .= "<span class='ficha $color'></span>";
        }
        $html .= "</div>";

        if ($this->posiciones === 4) {
            $html .= "<span class='font-bold text-success'>¡HAS GANADO!</span>";
        } else {
            $html .= "<div class='text-sm'>";
            $html .= "<p>Posiciones: <strong>{$this->posiciones}</strong></p>";
            $html .= "<p>Colores: <strong>{$this->colores}</strong></p>";
            $html .= "</div>";
        }
        $html .= "</div>";

        if (!isset($_SESSION['jugadas'])) {
            $_SESSION['jugadas'] = [];
        }
        $_SESSION['jugadas'][] = $html;

        if(count($_SESSION['jugadas']) === 13){
            $html .= "<p class='text-warning font-bold mt-2'>CUIDADO ES EL ÚLTIMO INTENTO</p>";
        }

        return $html;
    }

    public function esGanador(): bool
    {
        return $this->posiciones === 4;
    }
}