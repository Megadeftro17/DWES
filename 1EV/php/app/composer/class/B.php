<?php
namespace Utilidades;
class B
{
    public function __toString(): string
    {
        return "Estoy en la clase".__CLASS__;
    }
}