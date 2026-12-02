<?php
declare(strict_types=1);

class ConexionBD {
    private string $host;

    public function __construct(string $host) {
        $this->host = $host;
        echo "[CONEXIÓN] Conectado a {$this->host}\n";
    }

    public function __destruct() {
        echo "[DESTRUCTOR] Liberando recurso y cerrando conexión con {$this->host}\n";
    }
}

function procesarTransaccion(): void {
    $db = new ConexionBD('localhost');
    // Realizar operaciones...
}
//Al terminar la función, $db pierde sus referencias y el Garbage Collector de PHP ejecuta __destruct()

procesarTransaccion();
echo "[SISTEMA] Fin del script.\n";
?>