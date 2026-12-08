<?php

namespace Tests\Unit;

use App\Models\ProductoModel;
use App\Models\SolicitudServicioModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class RendimientoModelosTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $refresh = true;
    protected $namespace = 'App';

    public function testRendimientoConsultasModelosEnSqlite(): void
    {
        $productoModel  = new ProductoModel();
        $solicitudModel = new SolicitudServicioModel();
        $iteraciones    = 100;

        $inicio = microtime(true);

        for ($i = 0; $i < $iteraciones; $i++) {
            $productoModel->findAll(50);
            $solicitudModel->findAll(50);
        }

        $duracionMs = (microtime(true) - $inicio) * 1000;
        $picoMb     = memory_get_peak_usage(true) / 1024 / 1024;

        fwrite(
            STDERR,
            sprintf(
                "\n[Rendimiento SQLite3] %d ciclos (ProductoModel + SolicitudServicioModel): %.2f ms | Pico memoria: %.2f MB\n",
                $iteraciones,
                $duracionMs,
                $picoMb
            )
        );

        $this->assertLessThan(5000, $duracionMs, 'Las consultas repetitivas tardaron demasiado en SQLite3');
        $this->assertLessThan(128, $picoMb, 'El pico de memoria excedió el umbral esperado');
    }
}