# Análisis estático "Después" — Persona 5, semana 2

Ejecución final con el protocolo de `docs/calidad/F26-estatico.md`, sobre el código resultante de las correcciones de la Persona 4. No se modifica código en este paso.

## 1. Ancla y alcance

- Commit "Después": `3e9c6106a8ddc41b231d204936cc101dc3128364` (`3e9c610`), último commit de corrección de la Persona 4.
- Correcciones incluidas: `adc4d3a` (`checkout`), `25ca8be` (`procesar_pago`) y `3e9c610` (`cancelar_pago`).
- Archivos medidos:
  - `app/Controllers/CarritoController.php`: 366 líneas, SHA-256 `b728437a3e251e0787d9f158c3ef6e49d8dadfeb9dfb6d141e65b2a48062ed62`.
  - `app/Services/CarritoService.php`: 64 líneas, SHA-256 `0d4dc6f0946e1d5742ff1aab50873f20b5cf50ad21867f0adaa7902bc9a08624`.
- Comparación A: solo `CarritoController.php`, igual que la medición "Antes" de la Persona 2.
- Comparación B: controlador + servicio; la línea base "Antes" no tenía servicio y por eso su alcance era solo el controlador.

## 2. Entorno real de ejecución

| Componente | Valor fijado | Valor usado |
| :--- | :--- | :--- |
| PHP CLI | 8.3.33 | **8.2.12** |
| Composer | 2.10.3 | **2.9.8** |
| PHPStan | 2.3.7 | 2.3.7 |
| PHPMD | 3.0.0 | 3.0.0 |
| PHPUnit | 11.5.56 | 11.5.56 |

Igual que en la medición inicial, no se dispuso de PHP 8.3.33 ni de Composer 2.10.3. Las versiones de PHPStan y PHPMD coinciden. Las dos mediciones estáticas se ejecutaron en el mismo puesto con PHP 8.2.12, por lo que la comparación A es internamente consistente. Si se ejecuta con PHP 8.3.33, debe repetirse también el "Antes".

## 3. Comandos ejecutados

Comparación A, idéntica a la medición inicial:

```powershell
php vendor/bin/phpstan analyse app/Controllers/CarritoController.php -c phpstan.neon --level=1 --no-progress
php vendor/bin/phpmd analyze app/Controllers/CarritoController.php --format text --ruleset codesize --ruleset design --ruleset unusedcode
```

Comparación B:

```powershell
php vendor/bin/phpstan analyse app/Controllers/CarritoController.php app/Services/CarritoService.php -c phpstan.neon --level=1 --no-progress
php vendor/bin/phpmd analyze app/Controllers/CarritoController.php app/Services/CarritoService.php --format text --ruleset codesize --ruleset design --ruleset unusedcode
```

**Desviación documentada del comando canónico B de PHPMD:** el protocolo escribió las dos rutas separadas por coma (`archivo1,archivo2`), pero PHPMD 3.0.0 las interpreta como un único nombre de archivo y responde `The given file ... does not exist.` Se ejecutó la misma medición pasando las dos rutas como argumentos separados, que es la forma aceptada por la herramienta. El alcance es exactamente el mismo: controlador + servicio.

## 4. Resultados

### Comparación A — `CarritoController.php`

| Herramienta | Antes (`ac64f7d`) | Después (`3e9c610`) | Código de salida final |
| :--- | :--- | :--- | :--- |
| PHPStan `--level=1` | 0 | **0** (`[OK] No errors`) | `0` |
| PHPMD `codesize,design,unusedcode` | 6 | **3** (`UnusedLocalVariable` en `exito()`, línea 363) | `2` |

Los tres hallazgos desaparecidos son:

- `ExcessiveClassComplexity` (complejidad global 53): ya mitigado por R1 y R2 de la Semana 1; el controlador final tiene 366 líneas y las reglas de consulta, total y stock viven en `CarritoService`.
- `CyclomaticComplexity` de `actualizar()` (11): R2 la dejó en 8, por debajo del umbral 10.
- Tres de los cuatro `$error` sin uso: los de `checkout()`, `procesar_pago()` y `cancelar_pago()` se eliminaron en `adc4d3a`, `25ca8be` y `3e9c610`.

Queda uno, el de `exito()`, deliberadamente fuera de las tres correcciones elegidas por la Persona 3 por ser una vista informativa de baja prioridad.

### Comparación B — módulo completo

| Herramienta | Final (`3e9c610`) | Código de salida |
| :--- | :--- | :--- |
| PHPStan `--level=1` sobre controlador + servicio | **0** (`[OK] No errors`) | `0` |
| PHPMD sobre controlador + servicio | **3**, todos en `CarritoController.php:363`; `CarritoService.php` aporta 0 | `2` |

### Pruebas

- Antes de las correcciones: 25 pruebas, 51 aserciones, 0 fallos (`phpunit-semana2-antes.txt`).
- Después de las correcciones: **25 pruebas, 51 aserciones, 0 fallos** (`phpunit-semana2-despues.txt`).
- Las 2 deprecaciones siguen viniendo de `DatabaseTestTrait`, no del código nuevo.
- Las tres pruebas de sesión expirada agregadas en `25b8b69` pasaron antes y después; no se cambió ninguna expectativa.

## 5. Interpretación

- PHPStan nivel 1 no reporta errores en ningún extremo; no sirve para distinguir estados, pero confirma que no se introdujeron símbolos o variables indefinidas.
- PHPMD baja de 6 a 3 hallazgos en la comparación A. La reducción se explica por la refactorización de Semana 1 más las tres correcciones de Semana 2, sin cambios de comportamiento.
- Al incluir `CarritoService` en la comparación B no aparecen hallazgos nuevos: el servicio no agrega deuda estática bajo las reglas fijadas.
- El único hallazgo restante está documentado y se recomienda para un commit separado; no se corrige aquí para respetar el límite de tres alertas elegidas y no mezclarlo con el cierre de la medición.
- Evidencias: `phpstan-despues.txt`, `phpmd-despues.txt`, `phpstan-modulo-despues.txt`, `phpmd-modulo-despues.txt` y `phpunit-semana2-despues.txt` en esta carpeta.
