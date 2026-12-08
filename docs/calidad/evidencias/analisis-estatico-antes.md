# Análisis estático "Antes" — Persona 2, semana 2

Ejecución de la medición inicial con el protocolo fijado por la Persona 1 en `docs/calidad/F26-estatico.md` (commit `7f353900b7dad9e93c660557d947cd49b2c8b35e`). No se modificó el código de producción.

## 1. Ancla y alcance

- Commit analizado: `ac64f7db25ede445590e80436ed139768cd610c6` (`ac64f7d`), el commit base de F22 indicado por el protocolo.
- Archivo analizado: `app/Controllers/CarritoController.php`, 375 líneas.
- SHA-256 del contenido Git del archivo: `1733064a99d1a416bc1f7ac6f91a7e25758b7050a013acaf2b3a242b812bfbb6`. Coincide con la línea base manual de la semana 1.
- El análisis se ejecutó en un worktree aislado y desechable creado desde `ac64f7d`; se copió `phpstan.neon` desde el commit del protocolo y se usó el `vendor/` del clon local. El checkout de Git convirtió los saltos de línea a CRLF (`core.autocrlf=true`), así que se restauró el blob original con `git cat-file` antes de ejecutar las herramientas para que el SHA-256 medido sea exactamente el de la línea base.
- Comparación aplicada: **Comparación A** (mismo alcance en "Antes" y "Después"). La Comparación B queda reservada para el cierre de la Persona 5, porque en `ac64f7d` aún no existe `CarritoService`.

## 2. Entorno real de ejecución

| Componente | Valor fijado por Persona 1 | Valor usado en esta ejecución |
| :--- | :--- | :--- |
| PHP CLI | 8.3.33 | **8.2.12** (`E:\XAAMP\php\php.exe`) |
| Framework | CodeIgniter 4.5.1 | CodeIgniter 4.5.1 |
| Composer | 2.10.3 | **2.9.8** |
| PHPStan | 2.3.7 | 2.3.7 |
| PHPMD | 3.0.0 | 3.0.0 |
| PHPUnit | 11.5.56 | 11.5.56 (solo referencia; no se corrió en este paso) |

No se dispuso de PHP 8.3.33 ni de Composer 2.10.3 en el puesto de trabajo. Las versiones de PHPStan y PHPMD sí coinciden con las fijadas. La diferencia de PHP/Composer debe tenerse en cuenta al comparar: si la Persona 5 ejecuta el "Después" en un entorno distinto, debe repetir también el "Antes" en ese entorno antes de publicar la comparación final.

No se rehízo la instalación de Persona 1: no se cambiaron `composer.json`, `composer.lock` ni `phpstan.neon`. Los binarios ya declarados en el lock se materializaron en `vendor/` únicamente en el clon local para poder ejecutarlos; `vendor/` no se versiona ni se incluye en los commits.

## 3. Comandos ejecutados

Los comandos canónicos del protocolo se ejecutaron en Windows con el intérprete PHP explícito, equivalente a invocar directamente `vendor/bin/phpstan` y `vendor/bin/phpmd`:

```powershell
php vendor/bin/phpstan analyse app/Controllers/CarritoController.php -c phpstan.neon --level=1 --no-progress
php vendor/bin/phpmd analyze app/Controllers/CarritoController.php --format text --ruleset codesize --ruleset design --ruleset unusedcode
```

Salidas guardadas en `phpstan-antes.txt` y `phpmd-antes.txt` en esta misma carpeta. De la salida de PHPStan se retiraron los espacios de relleno y la barra de progreso; se conservó el mensaje `[OK] No errors`, que es el resultado relevante. `phpmd-antes.txt` conserva la salida completa de la herramienta.

## 4. Resultados

| Herramienta | Código de salida | Hallazgos | Detalle |
| :--- | :--- | :--- | :--- |
| PHPStan `--level=1` | `0` | **0** | `[OK] No errors` sobre el archivo analizado. |
| PHPMD `codesize,design,unusedcode` | `2` | **6** | 1 `ExcessiveClassComplexity`, 1 `CyclomaticComplexity` y 4 `UnusedLocalVariable`. |

Desglose de PHPMD:

| Línea | Regla | Hallazgo |
| :--- | :--- | :--- |
| 11 | `ExcessiveClassComplexity` | `CarritoController` tiene complejidad global 53; umbral configurado 50. |
| 98 | `CyclomaticComplexity` | `actualizar()` tiene complejidad ciclomática 11; umbral configurado 10. Coincide con el conteo manual de la semana 1. |
| 171 | `UnusedLocalVariable` | `$error` se asigna en `checkout()` pero no se usa. |
| 235 | `UnusedLocalVariable` | `$error` se asigna en `procesar_pago()` pero no se usa. |
| 309 | `UnusedLocalVariable` | `$error` se asigna en `cancelar_pago()` pero no se usa. |
| 372 | `UnusedLocalVariable` | `$error` se asigna en `exito()` pero no se usa. |

El código de salida `2` de PHPMD indica hallazgos, no fallo de ejecución, según la nota del protocolo.

## 5. Lectura para la comparación

- PHPStan nivel 1 no agrega alertas en la línea base; por sí solo no distingue el estado antes/después.
- PHPMD sí entrega una línea base cuantificable: 6 hallazgos, con dos de complejidad y cuatro de variables sin uso.
- El hallazgo de `actualizar()` (complejidad 11) confirma de forma automática el indicador manual que motivó R2.
- El hallazgo de complejidad global de la clase (53 > 50) es consistente con un controlador de 375 líneas y con los cinco hallazgos DT-01 a DT-05.
- Los cuatro `$error` sin uso son un hallazgo real de `unusedcode`; no se corrigen en este turno porque la persona 2 solo mide la línea base y cualquier cambio debe ir en su propio commit con su prueba.

Los valores "Final" y la interpretación comparativa los completó la Persona 5 el 2026-11-27 en `analisis-estatico-despues.md` y en `docs/calidad/F26-estatico.md`: PHPStan 0/0 y PHPMD 6 → 1 en la comparación A.
