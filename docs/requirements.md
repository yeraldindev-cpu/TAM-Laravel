# Revisión de Requerimientos — Proyecto TAM-Laravel

Fecha: 2026-06-28

Resumen: este documento lista los requerimientos que se infirieron del proyecto, indica cuáles están cumplidos, cuáles se descartan (no implementados) y propone nuevos requerimientos surgidos tras los cambios recientes.

**Metodología**
- Inspección de código y vistas relevantes: controladores de autenticación y verificación, servicio de verificación, controlador de historial de comparaciones, JS global (`public/assets/js/main.js`), vistas de favoritos y login, rutas (`routes/web.php`).
- Se comparó el estado actual del repo con las funcionalidades esperadas y se verificó la presencia de artefactos creados por los cambios previos.

---

## 1) Requerimientos cumplidos
- **Historial de comparaciones (mostrar productos):** Implementado en `ComparisonHistoryController::index()` — retorna `products` con `id`, `name`, `price`, `image`, `description`, `specs`. ([app/Http/Controllers/ComparisonHistoryController.php](app/Http/Controllers/ComparisonHistoryController.php#L1))
- **Notificaciones/UI para duplicados en comparador:** Implementado en JS con `showComparisonNotice()` y chequeos en `pushProductToComparison()` que muestran mensajes al intentar duplicar. ([public/assets/js/main.js](public/assets/js/main.js#L1))
- **Badge contador del comparador en header:** Actualización desde `updateComparatorCount()` que muestra/oculta `#navComparatorCount`. ([public/assets/js/main.js](public/assets/js/main.js#L415))
- **Módulo de Favoritos (página dedicada):** Vista `resources/views/favoritos.blade.php` + estilos y lógica de limpieza/edición de favoritos en localStorage. ([resources/views/favoritos.blade.php](resources/views/favoritos.blade.php#L1))
- **Sincronización de botones de favoritos en catálogo:** `syncFavoriteButtons()` y `toggleFavoriteFromButton()` en `public/assets/js/main.js`. ([public/assets/js/main.js](public/assets/js/main.js#L1))
- **Botón "Limpiar favoritos" y handler:** En `resources/views/favoritos.blade.php` con confirmación y `saveFavorites([])`. ([resources/views/favoritos.blade.php](resources/views/favoritos.blade.php#L1))
- **Servicio central de verificación:** `App\Services\VerificationCodeService` (emitir, estado, validar, marcar verificado). ([app/Services/VerificationCodeService.php](app/Services/VerificationCodeService.php#L1))
- **Endpoints API para verificación móvil (JSON):** `App\Http\Controllers\Api\AuthApiController` con `resendVerification` y `verify`. ([app/Http/Controllers/Api/AuthApiController.php](app/Http/Controllers/Api/AuthApiController.php#L1))
- **Página de Términos y Condiciones:** `resources/views/legal/terms.blade.php` y ruta `terminos`. ([resources/views/legal/terms.blade.php](resources/views/legal/terms.blade.php#L1), [routes/web.php](routes/web.php#L1))

---

## 2) Requerimientos no cumplidos (descartados)
Los siguientes requisitos no están implementados en el repo actual; se recomiendan descartar o planear su implementación si son necesarios:

- **Aceptación obligatoria de Términos en el registro:** Actualmente no hay checkbox ni validación en `AuthController::register`. (No implementado)
- **Persistencia server-side de favoritos para usuarios autenticados:** Favoritos se guardan en `localStorage` únicamente; no existe tabla o relación `favorites`. (No implementado)
- **Pruebas automatizadas (E2E/unit) para nuevos flujos:** No hay tests que cubran favoritos, comparador o verificación API. (No implementado)
- **Documentación formal de API (OpenAPI/Swagger):** No existe especificación; sólo controladores y rutas. (No implementado)
- **Política exhaustiva de rate-limiting y auditoría documentada:** Puntos de rate-limit puntuales existen en controller API, pero no hay política central ni logs de auditoría. (Parcial)

Si deseas descartar permanentemente alguno de estos requisitos, lo marco como "rechazado" en el documento de requerimientos principal.

---

## 3) Nuevos requerimientos sugeridos (derivados de cambios recientes)
1. **Checkbox obligatorio de aceptación de Términos en registro** (Prioridad: alta)
   - Implementación: Añadir checkbox en `resources/views/auth/register.blade.php`, validar en `AuthController::register` y persistir campo `accepted_terms_at` en `users` o `user_meta`.
2. **Endpoint/documentación API (OpenAPI)** (Prioridad: media)
   - Implementación: Crear `docs/api.md` o `openapi.yaml` que describa `/api/auth/resend-verification` y `/api/auth/verify` (parámetros, respuestas, códigos HTTP).
3. **Tests automatizados** (Prioridad: alta)
   - Implementación: Añadir tests PHPUnit/Feature para registro/verificación, pruebas JS/E2E (Playwright) para favoritos y comparador.
4. **Persistencia opcional de favoritos server-side** (Prioridad: media)
   - Implementación: Nueva tabla `favoritos` con `user_id`, `producto_id`, `created_at`; controladores para sincronizar localStorage con server al login.
5. **Política central de rate-limiting y logs de seguridad** (Prioridad: media)
   - Implementación: Documentar límites, centralizar en middleware, habilitar logs estructurados para intentos de verificación y borrados de historial.
6. **Confirmar mantener/revertir cambios en repo** (Prioridad: alta)
   - Contexto: Se crearon controladores API y vistas por iteración previa; confirmar si deseas conservarlos o revertir.
7. **Actualizar README / docs del proyecto** (Prioridad: baja)
   - Implementación: Añadir sección "Cambios recientes" y lista de endpoints/flows implementados.

---

## 4) Cambios realizados por el equipo/por la sesión (para registrar)
- `resources/views/favoritos.blade.php` — creado/actualizado (página Favoritos, JS de render). ([resources/views/favoritos.blade.php](resources/views/favoritos.blade.php#L1))
- `public/assets/css/pages/favoritos.css` — creado (estilos). ([public/assets/css/pages/favoritos.css](public/assets/css/pages/favoritos.css#L1))
- `resources/views/auth/login.blade.php` — modificado (enlace a Términos). ([resources/views/auth/login.blade.php](resources/views/auth/login.blade.php#L1))
- `resources/views/legal/terms.blade.php` — creado (Términos y Condiciones). ([resources/views/legal/terms.blade.php](resources/views/legal/terms.blade.php#L1))
- `public/assets/css/pages/terms.css` — creado (estilos de Términos). ([public/assets/css/pages/terms.css](public/assets/css/pages/terms.css#L1))
- `routes/web.php` — modificado (ruta `terminos`). ([routes/web.php](routes/web.php#L1))
- `app/Http/Controllers/Api/AuthApiController.php` — creado (endpoints JSON de verificación). ([app/Http/Controllers/Api/AuthApiController.php](app/Http/Controllers/Api/AuthApiController.php#L1))

---

## 5) Recomendaciones y próximos pasos (acciones concretas)
- Prioridad inmediata (hacer ahora):
  1. Añadir el checkbox de aceptación de Términos y la validación en `AuthController::register`.
  2. Confirmar si se deja `AuthApiController.php` y `routes/api.php` (mantener / documentar / revertir).
  3. Añadir tests básicos para los flujos críticos.
- Prioridad a mediano plazo:
  1. Diseñar e implementar persistencia server-side para favoritos (si se requiere sincronización entre dispositivos).
  2. Documentar APIs y políticas de rate-limiting.

---

## 6) Archivos recomendados a crear/actualizar si apruebas las acciones
- `resources/views/auth/register.blade.php` (añadir checkbox T&C y texto legal).
- Migración: `2026_xx_xx_add_accepted_terms_to_users.php` para campo `accepted_terms_at`.
- `docs/api.md` o `openapi.yaml` con especificación de endpoints.
- `tests/Feature/VerificationTest.php` y `tests/Browser/FavoritesTest.php` (Playwright/PHPUnit).

---

Si te parece bien, creo este archivo en `docs/requirements.md` (ya creado) y actualizo el `todo` con las tareas restantes (crear checkbox, migración, documentación y tests). ¿Quieres que implemente ahora la casilla de aceptación en el registro y la validación en `AuthController::register`?