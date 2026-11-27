# Análisis y priorización de alertas estáticas — Semana 2 (Persona 3)

Análisis realizado sobre la línea base generada en `docs/calidad/evidencias/phpstan-antes.txt` y `docs/calidad/evidencias/phpmd-antes.txt` (commit base `ac64f7d`), contrastado con el estado actual del controlador `app/Controllers/CarritoController.php` en la rama `refactor/carrito` y los hallazgos previos de la Semana 1 (`DT-01` a `DT-05` e `INC-01` a `INC-05`).

---

## 1. Tabla de clasificación de alertas

En `phpstan-antes.txt` (`--level=1`) se obtuvieron **0 errores** (`[OK] No errors`). En `phpmd-antes.txt` (`codesize,design,unusedcode`) se obtuvieron **6 hallazgos**:

| # | Herramienta | Regla / Mensaje | Método y Línea (`antes` / `actual`) | Clasificación | Impacto y Justificación (cruce Semana 1) | Decisión |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | PHPStan | `[OK] No errors` (`--level=1`) | `CarritoController.php` (Global) | Limitación de la herramienta | El nivel 1 verifica existencia de símbolos y variables definidas sin inferencia estricta de tipos de retorno dinámicos de CodeIgniter 4; no reporta hallazgos accionables. | No corregir (documentar) |
| 2 | PHPMD | `ExcessiveClassComplexity`: complejidad global de 53 (umbral 50) | `CarritoController` — L11 (`ac64f7d`) / L12 (`actual`) | Decisión de diseño | Refleja la acumulación de responsabilidades del controlador original documentada en **DT-03** y **DT-04**, ya mitigada en Semana 1 mediante R1 (`CarritoService`) y R2 (`guardarCantidad`, `esItemDelUsuario`). | No corregir (ya abordado en Semana 1) |
| 3 | PHPMD | `CyclomaticComplexity`: complejidad 11 (umbral 10) | `actualizar()` — L98 (`ac64f7d`) / L118 (`actual`) | Decisión de diseño | Coincide exactamente con **DT-04** (44 líneas, complejidad 11 en la línea base). En Semana 1 (R2) se extrajeron `guardarCantidad()` y `esItemDelUsuario()`, y tocar la lógica interna de stock arriesga afectar **INC-05**. | No corregir (cubierto por R2 / DT-04) |
| 4 | PHPMD | `UnusedLocalVariable`: `Avoid unused local variables such as '$error'.` | `checkout()` — L171 (`ac64f7d`) / **L183** (`actual`) | **Fallo real** | Se asigna `$error = $this->checkAuth()`, pero el `if` retorna `redirect()->to('login')` sin usar `$error`. Es código muerto que confunde al lector respecto a si se usa la respuesta JSON de `checkAuth()`. No cruza con `INC-01..05`. | **Elegida #1** |
| 5 | PHPMD | `UnusedLocalVariable`: `Avoid unused local variables such as '$error'.` | `procesar_pago()` — L235 (`ac64f7d`) / **L240** (`actual`) | **Fallo real** | Se asigna `$error = $this->checkAuth()`, pero el método retorna su propio JSON (`'Sesión expirada.'`) descartando `$error`. Limpiar la asignación elimina ruido en el flujo crítico de pago sin tocar `INC-01` ni `INC-03`. | **Elegida #2** |
| 6 | PHPMD | `UnusedLocalVariable`: `Avoid unused local variables such as '$error'.` | `cancelar_pago()` — L309 (`ac64f7d`) / **L308** (`actual`) | **Fallo real** | Mismo patrón de asignación innecesaria `$error = $this->checkAuth()` cuando la rama retorna directamente `'Sesión expirada.'`. No altera transacciones ni estados (`ESTADO_CANCELADO`). | **Elegida #3** |
| 7 | PHPMD | `UnusedLocalVariable`: `Avoid unused local variables such as '$error'.` | `exito()` — L372 (`ac64f7d`) / **L363** (`actual`) | **Fallo real** | Mismo patrón de asignación sin uso (`if ($error = $this->checkAuth()) return redirect()->to('login');`), pero en una vista informativa final de menor impacto operativo. | No corregir (límite de 3 alertas; prioridad baja) |

---

## 2. Detalle de las alertas elegidas para corrección (máximo 3)

Se seleccionaron **3 alertas reales** de la regla `UnusedLocalVariable` en los métodos críticos del flujo de compra (`checkout`, `procesar_pago` y `cancelar_pago`), ya que su corrección elimina variables locales muertas sin alterar mensajes, redirecciones, estados de pedido ni reglas de stock.

### Alerta Elegida #1 — Variable `$error` sin uso en `checkout()`
* **Herramienta y regla:** PHPMD (`unusedcode` / `UnusedLocalVariable`).
* **Ubicación:** `app/Controllers/CarritoController.php`, método `checkout()`, línea **183** actual (línea 171 en `ac64f7d`).
* **Cambio concreto propuesto:** Reemplazar la asignación innecesaria:
  ```php
  // Antes (L183):
  if ($error =$this->checkAuth()) return redirect()->to('login');

  // Después:
  if (\$this->checkAuth() !== null) return redirect()->to('login');