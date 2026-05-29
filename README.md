# INF781 - Práctica 4
## Implementación de Honeypot avanzado + análisis de tiempo en Laravel 13

Proyecto desarrollado para la materia INF781 — Seguridad de Software utilizando Laravel 13 y PostgreSQL.

El mecanismo implementado corresponde a la:

### Opción E · Honeypot avanzado + análisis de tiempo

Se implementaron múltiples técnicas de protección anti-bot:

- Honeypot oculto
- Campo invisible adicional
- Time-trap
- Rate limiting
- Validación server-side

---

# Descripción del proyecto

La aplicación implementa un formulario de contacto protegido contra bots automatizados utilizando mecanismos nativos de Laravel sin depender de servicios externos.

El objetivo es demostrar cómo aplicar técnicas anti-automatización modernas mediante validaciones del lado servidor y patrones recomendados por OWASP.

---

# Requisitos previos

Software necesario:

- PHP 8.3+
- Composer
- PostgreSQL
- Node.js
- NPM
- Laravel 13

---

# Instalación del proyecto

## 1. Clonar repositorio

```bash
git clone https://github.com/IsraelFuertes/INF781-Tarea4-Fuertes.git
```

---

## 2. Entrar al proyecto

```bash
cd INF781-Tarea4-Fuertes
```

---

## 3. Instalar dependencias

```bash
composer install
npm install
npm run build
```

---

## 4. Configurar entorno

Copiar archivo:

```bash
cp .env.example .env
```

---

## 5. Configurar PostgreSQL

Editar `.env`

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inf781_tarea4
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

---

## 6. Ejecutar migraciones

```bash
php artisan migrate
```

---

## 7. Ejecutar servidor

```bash
php artisan serve
```

---

# Formulario protegido

La aplicación incluye un formulario público de contacto protegido mediante:

- Honeypot oculto
- Campo invisible anti-bot
- Time-trap
- Rate limiting
- Validación server-side

Ruta:

```txt
http://localhost:8000/contact
```

---

# Cómo ejecutar pruebas

Ejecutar:

```bash
php artisan test
```

Resultado esperado:

```txt
PASS
```

---

# Decisiones de diseño

Se eligió la opción Honeypot avanzado + análisis de tiempo porque permite implementar protección anti-bot sin depender de servicios externos como Google reCAPTCHA o Cloudflare Turnstile.

Una ventaja importante es la privacidad del usuario, ya que no se envían datos a terceros ni se utilizan cookies de seguimiento. Además, el mecanismo resulta completamente compatible con Laravel 13 sin necesidad de paquetes externos.

El honeypot permite detectar bots simples que completan todos los campos del formulario automáticamente. El campo invisible adicional agrega una segunda capa de detección para bots más agresivos.

El time-trap implementado rechaza formularios enviados demasiado rápido, simulando comportamiento humano real y dificultando automatizaciones.

Finalmente, todas las validaciones críticas fueron implementadas del lado servidor, siguiendo la recomendación principal de OWASP y de la práctica.

---

# Capturas del sistema

## Formulario protegido

![Formulario](capturas/contact-form.png)

---

## Detección mediante Honeypot

![Honeypot](capturas/honeypot-detected.png)

---

## Detección mediante campo invisible

![Campo Invisible](capturas/hidden-field-detected.png)

---

## Detección mediante Time-trap

![Time Trap](capturas/time-trap-detected.png)

---

## Envío exitoso

![Envío Exitoso](capturas/success-message.png)

---

## Persistencia en PostgreSQL

![Base de Datos](capturas/contacts-table.png)

---

## Tests PHPUnit

![Tests](capturas/tests-passing.png)

---

# Seguridad implementada

## Honeypot

Campo oculto que bots automatizados suelen completar accidentalmente.

---

## Campo invisible adicional

Segunda capa anti-bot invisible para usuarios reales.

---

## Time-trap

Bloquea formularios enviados demasiado rápido.

---

## Rate limiting

Protege contra flooding y múltiples solicitudes rápidas.

---

## Validación server-side

Toda la lógica de seguridad se valida obligatoriamente en el backend.

---

# Estructura del proyecto

```txt
INF781-Tarea4-Fuertes/
├── app/
├── database/
├── resources/views/contact/
├── routes/
├── tests/
├── capturas/
├── README.md
└── composer.json
```

---

# Autor

- Israel Fuertes
- INF781 — Seguridad de Software
- UATF
- Gestión 2026

---

# Licencia

Proyecto académico desarrollado únicamente con fines educativos.