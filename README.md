# SRP-søgning

PHP/MySQL application for searching and registering SRP problem formulations.

## Database configuration

The MySQL connection uses `utf8mb4` for text sent to and from the database.
The database server must support this character set.

The PHP runtime can provide these environment variables:

- `SRP_DB_HOST`
- `SRP_DB_NAME`
- `SRP_DB_USER`
- `SRP_DB_PASSWORD`

`.env.example` is a template only; the application does not load `.env` files.
When all four variables are present and nonempty, they take precedence.
Otherwise the application loads `srp-db-config.php` from the directory above
the application root. For example, if the application is deployed in
`/home/account/example.dk/public`, the configuration file belongs at
`/home/account/example.dk/srp-db-config.php`, outside both the web root and
the Git repository. The file must return an array:

```php
<?php
return [
    'host' => 'localhost',
    'name' => 'your_database_name',
    'user' => 'your_database_user',
    'password' => 'replace_with_the_database_password',
];
```

Create this file directly on the server, make it readable only by the account
running PHP, and never commit real credentials. PHP single-quoted strings
require backslashes and single quotes in values to be escaped. Confirm with
the hosting provider that this file is not publicly accessible.

## Deployment notes

The included `.htaccess` uses Apache directives and references a local
`.htpasswd` file. Update that path for the hosting environment and keep the
password file out of version control and, where possible, outside the web root.
