# EVYAN Fitness - Sistema de Gimnasio

Sistema web simple en PHP y MySQL para promocionar planes y administrar clientes, entrenadores, membresias, asistencias y pagos.

## Modulos

- Home publico con planes, entrenadores y formulario de solicitud de inscripcion.
- Login administrativo.
- Dashboard con clientes, membresias vigentes, pagos del mes, entrenadores y solicitudes pendientes.
- CRUD de clientes.
- CRUD de entrenadores.
- CRUD de planes.
- Registro de membresias con cliente, plan, fecha de inicio, fecha de fin, costo, estado y observaciones.
- Registro de asistencias.
- Registro de pagos con metodo, monto, fecha y estado.
- Reportes simples de pagos mensuales, membresias vencidas y solicitudes publicas.

## Base de datos

La base se llama `gimnasioEvy`. El archivo para importar en MySQL Workbench es:

```text
database/schema.sql
```

Tablas principales:

- `usuario`
- `cliente`
- `entrenador`
- `plan`
- `membresia`
- `pago`
- `asistencia`
- `solicitud_inscripcion`

## Acceso

URL publica:

```text
http://localhost/evyanFitness/
```

Login administrativo:

```text
http://localhost/evyanFitness/views/auth/login.php
```

Usuario inicial:

```text
Correo: admin@gym.com
Clave: password
```
