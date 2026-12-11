# SRP-søgning

PHP/MySQL application for searching and registering SRP problem formulations.

## Database configuration

The PHP runtime must provide these environment variables:

- `SRP_DB_HOST`
- `SRP_DB_NAME`
- `SRP_DB_USER`
- `SRP_DB_PASSWORD`

`.env.example` is a template only; the application does not load `.env` files.
Configure the variables in the web server or PHP runtime, and never commit real
credentials.

## Deployment notes

The included `.htaccess` uses Apache directives and references a local
`.htpasswd` file. Update that path for the hosting environment and keep the
password file out of version control and, where possible, outside the web root.
