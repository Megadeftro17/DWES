<?php
namespace Utilidades\Controllers;
class E
{
    public function __toString(): string
    {
        return "Estoy en la clase" . __CLASS__;
    }
}