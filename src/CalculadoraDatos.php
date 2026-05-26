<?php
declare(strict_types=1);

/**
 * Clase básica para cálculos sobre un conjunto de datos numéricos.
 * Recibe un array de números en el constructor y ofrece métodos
 * para obtener el máximo, el mínimo y el promedio.
 */
class CalculadoraDatos
{
    /** @var array<float|int> */
    private array $datos;

    /**
     * CalculadoraDatos constructor.
     * @param array<int|float> $datos
     */
    public function __construct(array $datos)
    {
        $this->datos = array_values($datos);
    }

    /**
     * Retorna el valor máximo del array o null si está vacío.
     * @return float|null
     */
    public function obtenerMaximo(): ?float
    {
        if (empty($this->datos)) {
            return null;
        }
        return (float) max($this->datos);
    }

    /**
     * Retorna el valor mínimo del array o null si está vacío.
     * @return float|null
     */
    public function obtenerMinimo(): ?float
    {
        if (empty($this->datos)) {
            return null;
        }
        return (float) min($this->datos);
    }

    /**
     * Calcula y retorna el promedio del array o null si está vacío.
     * @return float|null
     */
    public function obtenerPromedio(): ?float
    {
        if (empty($this->datos)) {
            return null;
        }
        $suma = array_sum($this->datos);
        return $suma / count($this->datos);
    }
}
