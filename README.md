# Ecommerce – Proyecto Unidad 4

Tienda en línea hecha con Laravel. Permite ver un catálogo de productos,
registrarse, iniciar sesión con verificación por código y realizar compras.

## Aplicación en producción
https://ecommerce-proyectounidad4-production.up.railway.app

## Integración continua (CI)
Con GitHub Actions (`.github/workflows/laravel.yml`). Cada vez que se hace
push o pull request hacia main se instala PHP y las dependencias, se prepara
SQLite, se ejecutan migraciones y seeders y se corren las pruebas automáticas.

## Despliegue continuo (CD)
La aplicación está desplegada en Railway y se actualiza sola con cada push a main.

## Pruebas automáticas
Se ejecutan con: php artisan test

## Variables de entorno en producción
APP_KEY, APP_ENV, APP_DEBUG, APP_URL, ASSET_URL, DB_CONNECTION, MAIL_MAILER

## Author
Gabriela Berenice Gomez Santiz,Programacion web Avanzado
por temas de ajenos a mi y a mi equipo se decido que esta parte de la materia lo trabajaria por separado de mis compañeros, esperando que no afecte a mis compañeros de equipo ni a mi sobre la calificacion de la unidad,de antemano gracias por su atencion.

## estamos testeando