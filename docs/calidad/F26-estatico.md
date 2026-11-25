# Semana 2 — F26. Protocolo de análisis estático (PHPStan y PHPMD)

Definición fija de herramientas, alcance, reglas y comandos canónicos para garantizar que la medición "Antes" (Persona 2) y la medición "Después" (Persona 5) se ejecuten bajo exactamente las mismas condiciones.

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
| Commit "Después" | *(Pendiente: hash del último commit de corrección de Persona 4)*. |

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
| Alertas PHPStan (`--level=1`) | *(lo mide Persona 2)* | *(lo mide Persona 5)* | *(lo interpreta Persona 5)* |
| Hallazgos PHPMD (`codesize,design,unusedcode`) | *(lo mide Persona 2)* | *(lo mide Persona 5)* | *(lo interpreta Persona 5)* |
| Complejidad del método seleccionado (`procesar_pago` / `actualizar`) | `procesar_pago`: 73 líneas, compl. 8 / `actualizar`: 44 líneas, compl. 11 (conteo manual base) | *(lo verifica Persona 5)* | *(lo interpreta Persona 5)* |
| Pruebas aprobadas y fallidas | OK: 12 pruebas, 26 aserciones, 0 fallos (línea base) / 22 pruebas, 45 aserciones, 0 fallos (entrada Semana 2) | *(lo mide Persona 5)* | *(lo interpreta Persona 5)* |
