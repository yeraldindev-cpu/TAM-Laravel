# QA Checklist - 2026-07-01

## Contexto
- Entorno: local en Windows
- URL base usada: http://127.0.0.1:8000
- Servidor: `php artisan serve --host=127.0.0.1 --port=8000`

## Resumen ejecutivo
- Cobertura completada: 4 de 7 escenarios criticos con evidencia directa.
- Cobertura parcial/bloqueada: 3 de 7 escenarios (requieren autenticacion valida con reCAPTCHA).
- Pruebas automatizadas del repositorio: 5 tests ejecutados, 2 passed, 3 failed.

## Resultado por escenario

### 1) Registro con regla de edad (18-100)
- Estado: PASS
- Evidencia funcional:
  - Ruta abierta: `/register`.
  - Input `fecha_nacimiento` con atributos:
    - `min = 1926-07-01`
    - `max = 2008-07-01`
- Riesgo residual:
  - Falta validar envio completo del formulario en navegador (reCAPTCHA activo).

### 2) Verificacion por codigo (3 min, max 3 envios, un solo uso)
- Estado: PARTIAL (bloqueado por autenticacion/reCAPTCHA para flujo completo)
- Evidencia funcional:
  - Ruta `/verify` redirige a `/login` cuando no hay sesion pendiente.
- Evidencia de implementacion:
  - TTL y limite de envios definidos en servicio.
  - Validacion de codigo y limpieza de token en marcado de verificacion.
- Riesgo residual:
  - No se ejecuto flujo end-to-end (registro -> envio -> verificacion -> reintentos).

### 3) Interfaz de verificacion
- Estado: PARTIAL
- Evidencia:
  - No validable en vivo sin sesion pendiente de verificacion.
  - Se mantiene mejora previa de tarjeta dedicada y contador en vista.
- Riesgo residual:
  - Pendiente validacion visual con estado real de cuenta no verificada.

### 4) Buscador/filtros avanzados de catalogo
- Estado: PASS con hallazgo menor
- Evidencia funcional:
  - Ruta probada: `/catalogo?search=galaxy&availability=in_stock&sort=precio-asc`
  - Persistencia observada:
    - `search = galaxy`
    - `availability = in_stock`
  - El listado responde y renderiza productos.
- Hallazgo menor:
  - El control visual de orden usa `id=catalogSortSelect` y valor correcto (`precio-asc`), pero no tiene `name="sort"` en el select.
  - Si no existe sincronizacion por JS al enviar el formulario, puede perderse `sort` en envios manuales del filtro.

### 5) Carrito editable con stock y sync FE/BE
- Estado: PARTIAL
- Evidencia funcional:
  - Ruta `/cart` responde correctamente y renderiza estado vacio para sesion actual.
- Bloqueo:
  - No se pudo validar en vivo el flujo autenticado (+/-/input manual/AJAX update) sin credenciales y paso de reCAPTCHA.
- Riesgo residual:
  - Falta prueba E2E de usuario autenticado con carrito existente.

### 6) Comparador (causa raiz y estabilidad)
- Estado: PASS con observacion de robustez
- Evidencia funcional:
  - Con 2 productos en `localStorage(tamComparison)`, el boton `Comparar` queda habilitado y se renderizan 2 cards.
  - Con 1 producto, el boton queda deshabilitado y aparece el mensaje "Agrega al menos 2 productos para comparar".
- Observacion de robustez (edge case):
  - Si se inyectan 5 productos directamente en localStorage, la vista renderiza 5.
  - El limite de 4 funciona en los flujos normales de agregado, pero no hay saneamiento defensivo al cargar storage corrupto/manipulado.

### 7) Buenas practicas / no romper diseno
- Estado: PASS
- Evidencia:
  - Cambios previos centrados en validacion estructurada (Form Requests), autorizacion y sincronizacion FE/BE sin rediseño global.

## Pruebas automatizadas ejecutadas
- Comando:
  - `php artisan test`
- Resultado global:
  - Tests: 3 failed, 2 passed (10 assertions)
- Fallos detectados:
  - `Tests\Feature\ComparisonHistoryControllerTest` (caso de rutas de historial en comparador)
  - `Tests\Feature\ExampleTest` (espera HTTP 200, obtiene 302)
  - `Tests\Feature\RegisterTest` (assertion de validacion en registro)

## Recomendaciones inmediatas
1. Ejecutar smoke E2E con un usuario de QA autenticado (sin bloqueo reCAPTCHA) para cerrar escenarios 2, 3 y 5.
2. Agregar saneamiento en comparador al cargar storage: truncar a maximo 4 elementos antes de renderizar.
3. Revisar y ajustar tests Feature rotos para alinearlos con el comportamiento actual esperado.
