# Semana 2 — F26. Protocolo de análisis estático (PHPStan y PHPMD)

Definición fija de herramientas, alcance, reglas y comandos canónicos para garantizar que la medición "Antes" (Persona 2) y la medición "Después" (Persona 5) se ejecuten bajo exactamente las mismas condiciones. La Persona 3 clasificó y priorizó las alertas, y la Persona 4 aplicó tres correcciones. Ambas columnas están completas.

## 1. Entorno y versiones fijadas

| Componente | Valor fijado |
| :--- | :--- |
| Versión de PHP | PHP 8.3.33 (CLI) |
| Framework | CodeIgniter 4.5.1 |
| Composer | Composer 2.10.3 |
| PHPUnit | PHPUnit 11.5.56 (22 pruebas, 45 aserciones en verde) |
| PHPStan | PHPStan 2.3.7 (`phpstan/phpstan: ^2.3`) |
| PHPMD | PHPMD 3.0.0 (`phpmd/phpmd: ^3.0`) |
| Archivo de configuración PHPStan | `phpstan.neon` (solo `scanDirectories` y `scanFiles` de CodeIgniter para resolver clases y helpers; sin reglas ni exclusiones personalizadas) |

## 2. Alcance, nivel, reglas y commits de referencia

| Decisión | Valor fijado |
| :--- | :--- |
| Comparación A (mismo alcance) | `app/Controllers/CarritoController.php` en el "Antes" y en el "Después". |
| Comparación B (módulo completo) | "Antes": `app/Controllers/CarritoController.php`. "Después": `app/Controllers/CarritoController.php` + `app/Services/CarritoService.php`. |
| Nivel de PHPStan | `--level=1` (fijo en todas las ejecuciones, con `-c phpstan.neon`). |
| Reglas de PHPMD | `codesize`, `design`, `unusedcode` (fijas en todas las ejecuciones). |
| Commit "Antes" | `ac64f7d` (commit base de F22, controlador original sin refactorizar). |
| Commit "Después" | `3e9c610` (`3e9c6106a8ddc41b231d204936cc101dc3128364`), último commit de corrección de la Persona 4. |
| Ejecución "Antes" | Persona 2, 2026-11-25, sobre un worktree aislado de `ac64f7d`; salidas en `docs/calidad/evidencias/phpstan-antes.txt`, `phpmd-antes.txt` y resumen en `analisis-estatico-antes.md`. |
| Ejecución "Después" | Persona 5, 2026-11-27, sobre `3e9c610`; salidas en `phpstan-despues.txt`, `phpmd-despues.txt`, `phpstan-modulo-despues.txt`, `phpmd-modulo-despues.txt` y resumen en `analisis-estatico-despues.md`. |

## 3. Comandos canónicos exactos

* **PHPStan (Comparación A):**
  `vendor/bin/phpstan analyse app/Controllers/CarritoController.php -c phpstan.neon --level=1 --no-progress`
* **PHPMD (Comparación A):**
  `vendor/bin/phpmd analyze app/Controllers/CarritoController.php --format text --ruleset codesize --ruleset design --ruleset unusedcode`
* **PHPStan (Comparación B — módulo completo en el "Después"):**
  `vendor/bin/phpstan analyse app/Controllers/CarritoController.php app/Services/CarritoService.php -c phpstan.neon --level=1 --no-progress`
* **PHPMD (Comparación B — módulo completo en el "Después"):**
  `vendor/bin/phpmd analyze app/Controllers/CarritoController.php,app/Services/CarritoService.php --format text --ruleset codesize --ruleset design --ruleset unusedcode`

> **Nota sobre códigos de salida:** Un código de salida distinto de `0` (`1` en PHPStan o `2` en PHPMD) indica que la herramienta detectó hallazgos en el código analizado, no un fallo de ejecución.

## 4. Tabla comparativa F26 — Semana 2 (Comparación A: `CarritoController.php`)

| Indicador (mismo alcance) | Inicial (`ac64f7d`) | Final (`3e9c610`, tras correcciones P4) | Interpretación |
| :--- | :--- | :--- | :--- |
| Alertas PHPStan (`--level=1`) | **0** (`[OK] No errors`, código de salida `0`) | **0** (`[OK] No errors`, código de salida `0`) | Sin cambios en nivel 1. No se introdujeron variables o símbolos indefinidos. |
| Hallazgos PHPMD (`codesize,design,unusedcode`) | **6** (1 `ExcessiveClassComplexity`, 1 `CyclomaticComplexity`, 4 `UnusedLocalVariable`; código de salida `2`) | **3** (1 `UnusedLocalVariable` en `exito():363`; código de salida `2`) | Bajó 3. Desaparecieron las dos alertas de complejidad por R1/R2 y tres `$error` sin uso por las correcciones `adc4d3a`, `25ca8be` y `3e9c610`. Queda `exito()`, fuera de las tres elegidas por prioridad baja. |
| Complejidad del método seleccionado (`procesar_pago` / `actualizar`) | `procesar_pago`: 73 líneas, compl. 8 / `actualizar`: 44 líneas, compl. 11 (conteo manual base) | `procesar_pago`: 67 líneas, compl. 7 / `actualizar`: 36 líneas, compl. 8 (conteo manual final) | PHPMD ya no reporta `actualizar()` sobre el umbral 10. Las correcciones de semana 2 no alteraron la complejidad; solo quitaron asignaciones muertas. |
| Pruebas aprobadas y fallidas | OK: 12 pruebas, 26 aserciones, 0 fallos (línea base) / 25 pruebas, 51 aserciones, 0 fallos (entrada Semana 2) | **OK: 25 pruebas, 51 aserciones, 0 fallos** | Las 3 pruebas de sesión expirada pasaron antes y después; ninguna expectativa cambió. 2 deprecaciones de `DatabaseTestTrait`, no del código nuevo. |

## 5. Medición inicial ejecutada (Persona 2)

- Fecha: 2026-11-25. Commit analizado: `ac64f7d`. Archivo: `app/Controllers/CarritoController.php`, 375 líneas, SHA-256 `1733064a99d1a416bc1f7ac6f91a7e25758b7050a013acaf2b3a242b812bfbb6` (idéntico al de la línea base manual).
- Se usó un worktree aislado desde `ac64f7d` para no tocar el código refactorizado de la rama. Se restauró el blob original del controlador antes de analizarlo porque `core.autocrlf=true` convirtió los saltos de línea en el checkout; el contenido medido conserva el SHA-256 de la línea base.
- PHPStan 2.3.7: **0** errores, código de salida `0`. PHPMD 3.0.0: **6** hallazgos, código de salida `2`.
- Los cuatro `$error` sin uso están en `checkout()` (171), `procesar_pago()` (235), `cancelar_pago()` (309) y `exito()` (372). No se corrigen en este turno: la Persona 2 solo fija la línea base y cualquier cambio debe ir en su propio commit con su prueba.
- PHPMD confirma automáticamente la complejidad 11 de `actualizar()` que ya se había contado a mano en la semana 1, y marca la complejidad global de la clase en 53 frente al umbral 50.
- Entorno real: PHP 8.2.12 y Composer 2.9.8, no los valores fijados de 8.3.33 y 2.10.3. PHPStan y PHPMD sí están en las versiones fijadas. La Persona 5 ejecutó el "Después" en el mismo entorno, por lo que la comparación es consistente.
- Evidencias: `docs/calidad/evidencias/phpstan-antes.txt`, `docs/calidad/evidencias/phpmd-antes.txt` y `docs/calidad/evidencias/analisis-estatico-antes.md`.

## 6. Medición final ejecutada (Persona 5)

- Fecha: 2026-11-27. Commit: `3e9c610`. Controlador: 366 líneas, SHA-256 `b728437a3e251e0787d9f158c3ef6e49d8dadfeb9dfb6d141e65b2a48062ed62`. Servicio: 64 líneas, SHA-256 `0d4dc6f0946e1d5742ff1aab50873f20b5cf50ad21867f0adaa7902bc9a08624`.
- Comparación A: PHPStan **0** (salida `0`) y PHPMD **3** (salida `2`). Los 3 hallazgos restantes son el `$error` sin uso de `exito():363`; las dos alertas de complejidad ya estaban resueltas por R1/R2 y tres `$error` se eliminaron en `adc4d3a`, `25ca8be` y `3e9c610`.
- Comparación B: PHPStan **0** y PHPMD **3**, todos en el controlador; `CarritoService` no agrega hallazgos.
- El comando canónico B de PHPMD con rutas separadas por coma no funciona en PHPMD 3.0.0: interpreta la lista como un único archivo. Se ejecutó con las dos rutas como argumentos separados, cubriendo exactamente el mismo alcance. Queda documentado en `analisis-estatico-despues.md`.
- Pruebas: 25 pruebas / 51 aserciones / 0 fallos antes y después de las correcciones; ninguna expectativa cambió.
- Evidencias: `docs/calidad/evidencias/analisis-estatico-despues.md`, `phpstan-despues.txt`, `phpmd-despues.txt`, `phpstan-modulo-despues.txt`, `phpmd-modulo-despues.txt`, `phpunit-semana2-antes.txt` y `phpunit-semana2-despues.txt`.
