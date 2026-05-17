# Modulo de Gestion de Inventario

Proyecto empresarial modular con backend Laravel 11 en arquitectura hexagonal, frontend React + Vite y PostgreSQL 15.

## Instalacion en 5 pasos

1. Copia variables: cp backend/.env.example backend/.env y ajusta credenciales si lo necesitas.
2. Levanta servicios: docker compose up -d --build.
3. Instala llave y JWT dentro del contenedor: docker compose exec app php artisan key:generate y docker compose exec app php artisan jwt:secret.
4. Ejecuta base de datos: docker compose exec app php artisan migrate --seed.
5. Abre frontend en http://localhost:3000 y API en http://localhost:8080/api.

## Arquitectura

- backend/src/*/Domain: PHP puro, sin dependencias de Laravel.
- backend/src/*/Application: casos de uso con un unico metodo publico execute().
- backend/src/*/Infrastructure: controladores, jobs, modelos Eloquent y adaptadores.
- frontend/src/modules: UI segmentada por dominio funcional.

## Reglas criticas cubiertas

- RN-11/RN-12: StockCalculator y constraints DB evitan stock negativo.
- RN-16/RN-17: TransferStock valida stock antes y ejecuta salida/entrada en una transaccion.
- RN-20/RN-23: reservas descuentan stock disponible y el scheduler las libera al expirar.
- RN-32: lotes se consultan por expiration_date ASC.
- RN-44: LocationScopeMiddleware restringe operaciones por sede.
- RN-55: movimientos y auditoria no tienen endpoints de eliminacion.

## Comandos utiles

- Backend tests: docker compose exec app php artisan test
- Migraciones: docker compose exec app php artisan migrate --seed
- Scheduler manual: docker compose exec scheduler php artisan schedule:run
- Frontend dev local: cd frontend && npm install && npm run dev
