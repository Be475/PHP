<?php

declare(strict_types=1);

/**
 * Representa un automóvil con marca y modelo.
 *
 * Las propiedades son privadas: solo se leen y se cambian
 * mediante los getters y setters.
 */
class Automovil
{
    private string $marca = '';
    private string $modelo = '';

    /**
     * Devuelve la marca del automóvil.
     *
     * @return string
     */
    public function getMarca(): string
    {
        return $this->marca;
    }

    /**
     * Asigna la marca del automóvil.
     *
     * @param string $marca Marca del automóvil.
     *
     * @throws InvalidArgumentException Si la marca está vacía.
     *
     * @return void
     */
    public function setMarca(string $marca): void
    {
        $marca = trim($marca);

        if ($marca === '') {
            throw new InvalidArgumentException('La marca no puede estar vacía.');
        }

        $this->marca = $marca;
    }

    /**
     * Devuelve el modelo del automóvil.
     *
     * @return string
     */
    public function getModelo(): string
    {
        return $this->modelo;
    }

    /**
     * Asigna el modelo del automóvil.
     *
     * @param string $modelo Modelo del automóvil.
     *
     * @throws InvalidArgumentException Si el modelo está vacío.
     *
     * @return void
     */
    public function setModelo(string $modelo): void
    {
        $modelo = trim($modelo);

        if ($modelo === '') {
            throw new InvalidArgumentException('El modelo no puede estar vacío.');
        }

        $this->modelo = $modelo;
    }

    /**
     * Muestra la presentación del automóvil.
     *
     * htmlspecialchars() evita que un texto con etiquetas HTML
     * o JavaScript se ejecute en la página (ataque XSS).
     *
     * @return void
     */
    public function mostrar(): void
    {
        $marca = htmlspecialchars($this->marca);
        $modelo = htmlspecialchars($this->modelo);

        echo "<p>Hola, soy un {$marca} modelo {$modelo}</p>";
    }
}
?>