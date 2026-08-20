# ASX Marketing OS — interfaces

Este repositorio contiene dos aplicaciones PHP 8.2+ independientes. Comparten la definición de producto, pero **no comparten archivos en tiempo de ejecución**:

- `asx.mx/`: portal público, perfiles, landings y cuenta de visitante para favoritos e historial. Renderizado desde servidor, SEO técnico y presupuesto de recursos mínimo.
- `control.mx/`: aplicación autenticada y panel administrativo. En esta entrega usa datos demostrativos y no se conecta a Supabase.

La fuente de verdad funcional está en `doc/especificacion-plataforma-marketing-asx-v2.md`. La matriz que relaciona módulos con interfaces está en `doc/cobertura-interfaces.md`.

## Ejecución local

Se necesitan PHP 8.2 o posterior y dos terminales:

```bash
cd asx.mx
php -S 127.0.0.1:8081 router.php
```

```bash
cd control.mx
php -S 127.0.0.1:8082 router.php
```

Después abre:

- `http://127.0.0.1:8081/`
- `http://127.0.0.1:8082/inicio`

## Verificación

Con ambos servidores activos:

```bash
./tests/smoke.sh
```

## Despliegue separado

Cada carpeta puede copiarse por separado al `DocumentRoot` de un servidor Apache + PHP-FPM. Cada una incluye su `.htaccess`, router local, manifiesto PWA, service worker, recursos, logotipos y código PHP. Ninguna requiere la carpeta `plantilla/` al desplegar.

Los archivos `.env` existentes no se leen en esta fase. Cuando se conecte Supabase, las variables y adaptadores se deberán configurar por dominio; cualquier tabla nueva deberá comenzar con `cdx_` de acuerdo con la instrucción del proyecto.
