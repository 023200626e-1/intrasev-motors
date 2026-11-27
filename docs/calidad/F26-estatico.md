# Semana 2 — F26. Protocolo de análisis estático (PHPStan y PHPMD)

Definición fija de herramientas, alcance, reglas y comandos canónicos para garantizar que la medición "Antes" (Persona 2) y la medición "Después" (Persona 5) se ejecuten bajo exactamente las mismas condiciones. La columna "Inicial" ya fue ejecutada por la Persona 2; la columna "Final" sigue pendiente de la Persona 5.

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
| Commit "Después" | *(Pendiente: lo registra Persona 5 al cerrar la medición final).* |
| Ejecución "Antes" | Persona 2, 2026-11-25, sobre un worktree aislado de `ac64f7d`; salidas en `docs/calidad/evidencias/phpstan-antes.txt`, `phpmd-antes.txt` y resumen en `analisis-estatico-antes.md`. |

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

| Indicador (mismo alcance) | Inicial (`ac64f7d`) | Final (tras correcciones P4) | Interpretación |
| :--- | :--- | :--- | :--- |
| Alertas PHPStan (`--level=1`) | **0** (`[OK] No errors`, código de salida `0`) | *(lo mide Persona 5)* | *(lo interpreta Persona 5)* |
| Hallazgos PHPMD (`codesize,design,unusedcode`) | **6** (1 `ExcessiveClassComplexity`, 1 `CyclomaticComplexity`, 4 `UnusedLocalVariable`; código de salida `2`) | *(lo mide Persona 5)* | *(lo interpreta Persona 5)* |
| Complejidad del método seleccionado (`procesar_pago` / `actualizar`) | `procesar_pago`: 73 líneas, compl. 8 / `actualizar`: 44 líneas, compl. 11 (conteo manual base) | *(lo verifica Persona 5)* | *(lo interpreta Persona 5)* |
| Pruebas aprobadas y fallidas | OK: 12 pruebas, 26 aserciones, 0 fallos (línea base) / **25 pruebas, 51 aserciones, 0 fallos** (entrada Semana 2, con las 3 pruebas de sesión expirada) | *(lo mide Persona 5)* | *(lo interpreta Persona 5)* |

## 5. Medición inicial ejecutada (Persona 2)

- Fecha: 2026-11-25. Commit analizado: `ac64f7d`. Archivo: `app/Controllers/CarritoController.php`, 375 líneas, SHA-256 `1733064a99d1a416bc1f7ac6f91a7e25758b7050a013acaf2b3a242b812bfbb6` (idéntico al de la línea base manual).
- Se usó un worktree aislado desde `ac64f7d` para no tocar el código refactorizado de la rama. Se restauró el blob original del controlador antes de analizarlo porque `core.autocrlf=true` convirtió los saltos de línea en el checkout; el contenido medido conserva el SHA-256 de la línea base.
- PHPStan 2.3.7: **0** errores, código de salida `0`. PHPMD 3.0.0: **6** hallazgos, código de salida `2`.
- Los cuatro `$error` sin uso están en `checkout()` (171), `procesar_pago()` (235), `cancelar_pago()` (309) y `exito()` (372). No se corrigen en este turno: la Persona 2 solo fija la línea base y cualquier cambio debe ir en su propio commit con su prueba.
- PHPMD confirma automáticamente la complejidad 11 de `actualizar()` que ya se había contado a mano en la semana 1, y marca la complejidad global de la clase en 53 frente al umbral 50.
- Entorno real: PHP 8.2.12 y Composer 2.9.8, no los valores fijados de 8.3.33 y 2.10.3. PHPStan y PHPMD sí están en las versiones fijadas. Si la Persona 5 mide el "Después" con otro PHP/Composer, debe repetir el "Antes" en ese mismo entorno antes de comparar.
- Evidencias: `docs/calidad/evidencias/phpstan-antes.txt`, `docs/calidad/evidencias/phpmd-antes.txt` y `docs/calidad/evidencias/analisis-estatico-antes.md`.
