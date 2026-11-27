# Análisis y priorización de alertas estáticas — Semana 2 (Persona 3)

Análisis realizado sobre la línea base generada en `docs/calidad/evidencias/phpstan-antes.txt` y `docs/calidad/evidencias/phpmd-antes.txt` (commit base `ac64f7d`), contrastado con el estado actual del controlador `app/Controllers/CarritoController.php` en la rama `refactor/carrito` y con los hallazgos de la Semana 1 (`DT-01` a `DT-05` e `INC-01` a `INC-05`).

La medición inicial corresponde a la Persona 2; este documento es la lectura y priorización de la Persona 3. No se modifica código aquí: solo se clasifican hallazgos y se eligen como máximo tres para que la Persona 4 las corrija.

---

## 1. Tabla de clasificación de alertas

En `phpstan-antes.txt` (`--level=1`) se obtuvieron **0 errores** (`[OK] No errors`). En `phpmd-antes.txt` (`codesize,design,unusedcode`) se obtuvieron **6 hallazgos**.

| # | Herramienta | Regla / mensaje | Método y línea (`antes` / `actual`) | Clasificación | Impacto y justificación | Decisión |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | PHPStan | `[OK] No errors` (`--level=1`) | `CarritoController.php` (global) | Limitación de la herramienta | El nivel 1 verifica símbolos y variables definidas, sin inferencia estricta sobre los retornos dinámicos de CodeIgniter 4. No produce hallazgos accionables. | No corregir; documentar. |
| 2 | PHPMD | `ExcessiveClassComplexity`: complejidad global 53 (umbral 50) | `CarritoController` L11 / L12 | Decisión de diseño | Refleja la acumulación de responsabilidades del controlador original, ya documentada como `DT-03` y `DT-04`. En Semana 1 se mitigó con R1 (`CarritoService`) y R2 (`guardarCantidad`, `esItemDelUsuario`). | No corregir; ya abordado en Semana 1. |
| 3 | PHPMD | `CyclomaticComplexity`: complejidad 11 (umbral 10) | `actualizar()` L98 / L118 | Decisión de diseño | Coincide exactamente con `DT-04` (44 líneas, complejidad 11 en la línea base). R2 ya bajó la complejidad a 8; volver a tocar la lógica de stock arriesga `INC-05`. | No corregir; cubierto por R2. |
| 4 | PHPMD | `UnusedLocalVariable`: `$error` sin uso | `checkout()` L171 / L183 | **Fallo real** | Se asigna `$error = $this->checkAuth()`, pero el método devuelve `redirect()->to('login')` y nunca usa `$error`. El lector no puede saber si la respuesta de `checkAuth()` se reutiliza. | **Elegida #1**. |
| 5 | PHPMD | `UnusedLocalVariable`: `$error` sin uso | `procesar_pago()` L235 / L240 | **Fallo real** | La rama devuelve su propio JSON (`'Sesión expirada.'`) y descarta `$error`. Limpiar la asignación quita ruido del flujo crítico de pago sin tocar `INC-01` ni `INC-03`. | **Elegida #2**. |
| 6 | PHPMD | `UnusedLocalVariable`: `$error` sin uso | `cancelar_pago()` L309 / L308 | **Fallo real** | Mismo patrón que `procesar_pago()`: la rama devuelve `'Sesión expirada.'` y `$error` sobra. No altera transacciones ni `ESTADO_CANCELADO`. | **Elegida #3**. |
| 7 | PHPMD | `UnusedLocalVariable`: `$error` sin uso | `exito()` L372 / L363 | Fallo real, baja prioridad | Mismo patrón, pero es una vista informativa final de menor impacto operativo. Se deja fuera por el límite de tres correcciones. | No corregir en esta ronda; recomendado para un commit posterior. |

---

## 2. Detalle de las alertas elegidas para corrección

Se seleccionan las tres variables locales muertas del flujo de compra. En los tres casos `checkAuth()` devuelve `null` cuando la sesión es válida y una respuesta cuando no lo es; por eso `!== null` conserva exactamente la condición original. No se cambian mensajes, redirecciones, estados de pedido ni reglas de stock.

### Alerta elegida #1 — `$error` sin uso en `checkout()`

- Herramienta y regla: PHPMD, `unusedcode` / `UnusedLocalVariable`.
- Ubicación: `app/Controllers/CarritoController.php`, método `checkout()`, línea 183 actual (171 en `ac64f7d`).
- Cambio propuesto:

```php
// Antes:
if ($error = $this->checkAuth()) return redirect()->to('login');

// Después:
if ($this->checkAuth() !== null) return redirect()->to('login');
```

- Comportamiento protegido: sin sesión, `GET carrito/checkout` sigue redirigiendo a `/login`.

### Alerta elegida #2 — `$error` sin uso en `procesar_pago()`

- Herramienta y regla: PHPMD, `unusedcode` / `UnusedLocalVariable`.
- Ubicación: `procesar_pago()`, línea 240 actual (235 en `ac64f7d`).
- Cambio propuesto:

```php
// Antes:
if ($error = $this->checkAuth()) return $this->response->setJSON(['success' => false, 'message' => 'Sesión expirada.']);

// Después:
if ($this->checkAuth() !== null) return $this->response->setJSON(['success' => false, 'message' => 'Sesión expirada.']);
```

- Comportamiento protegido: la respuesta JSON mantiene `success:false` y el mensaje exacto `Sesión expirada.`.

### Alerta elegida #3 — `$error` sin uso en `cancelar_pago()`

- Herramienta y regla: PHPMD, `unusedcode` / `UnusedLocalVariable`.
- Ubicación: `cancelar_pago()`, línea 308 actual (309 en `ac64f7d`).
- Cambio propuesto:

```php
// Antes:
if ($error = $this->checkAuth()) return $this->response->setJSON(['success' => false, 'message' => 'Sesión expirada.']);

// Después:
if ($this->checkAuth() !== null) return $this->response->setJSON(['success' => false, 'message' => 'Sesión expirada.']);
```

- Comportamiento protegido: mismos JSON y mensaje que en `procesar_pago()`, sin tocar la transacción ni el estado cancelado.

---

## 3. Pruebas que protegen las correcciones

Las tres pruebas ya están en `tests/feature/CarritoTest.php` (commit `25b8b69`, anteriores a las correcciones). Verifican el comportamiento observable antes de tocar el código:

| Alerta | Prueba | Expectativa |
| :--- | :--- | :--- |
| #1 `checkout()` | `testCheckoutSinSesionRedirigeALogin` | `GET carrito/checkout` redirige a `/login`. |
| #2 `procesar_pago()` | `testProcesarPagoSinSesionRechazaConSesionExpirada` | JSON con `success:false` y mensaje `Sesión expirada.` |
| #3 `cancelar_pago()` | `testCancelarPagoSinSesionRechazaConSesionExpirada` | JSON con `success:false` y mensaje `Sesión expirada.` |

Las seis pruebas originales de `CarritoTest` y las cinco de `CarritoActualizarTest` siguen intactas. Si una corrección cambia mensajes o redirecciones, estas pruebas fallan.

---

## 4. Alertas no seleccionadas y razón

- `exito()` tiene el mismo patrón de `$error` sin uso, pero es una vista final sin impacto en stock, pago ni pedidos. Queda para un commit posterior separado.
- `ExcessiveClassComplexity` y `CyclomaticComplexity` son decisiones de diseño ya tratadas en Semana 1. Reabrir `actualizar()` o mover la transacción aumentaría el riesgo sobre `INC-01`, `INC-03` e `INC-05`, sin que el protocolo de esta ronda lo pida.
- PHPStan nivel 1 no produce hallazgos; no se inventa una corrección para llenar la categoría.

---

## 5. Evidencias y trazabilidad

- Línea base: `docs/calidad/evidencias/phpstan-antes.txt` y `phpmd-antes.txt`.
- Resumen de la medición inicial: `docs/calidad/evidencias/analisis-estatico-antes.md`.
- Pruebas de protección: `tests/feature/CarritoTest.php` y la salida guardada en `docs/calidad/evidencias/phpunit-semana2-antes.txt`.
- Commit de pruebas: `25b8b69`. Commit de este análisis: se registra en F27 de `docs/calidad/Informe-Calidad.md`.
- Las correcciones de la Persona 4 y la medición final de la Persona 5 se documentan en F26-estatico.md y en sus propias evidencias.
