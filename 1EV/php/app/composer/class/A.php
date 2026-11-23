<?php
namespace Utilidades;
class A
{
    public function __toString(): string
    {
        return "Estoy en la clase".__CLASS__;
    }
}