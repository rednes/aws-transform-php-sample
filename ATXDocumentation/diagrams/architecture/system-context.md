# Architecture Diagrams

[← Back to README](../../README.md) | [Structural Diagrams](../structural/component-diagrams.md) | [Behavioral Diagrams](../behavioral/sequence-diagrams.md)

## System Context Diagram

```
┌──────────────────────────────┐
│          User                │
│    (Web Browser)             │
└──────────────┬───────────────┘
               │
               │ HTTP (port 8080)
               │
┌──────────────▼───────────────┐
│                              │
│   FuelPHP Wiki Application   │
│                              │
│   - Create wiki pages        │
│   - View wiki pages          │
│   - Edit wiki pages          │
│   - Delete wiki pages        │
│                              │
└──────────────┬───────────────┘
               │
               │ MySQL Protocol (port 3306)
               │
┌──────────────▼───────────────┐
│                              │
│      MySQL 8.0 Database      │
│                              │
│   - Stores page data         │
│   - Single 'pages' table     │
│                              │
└──────────────────────────────┘
```

## Deployment Diagram (Docker Compose)

```
┌────────────────────────────────────────────────────────────┐
│                    Docker Host                              │
│                                                            │
│  ┌─────────────────────────────────────────────────────┐   │
│  │              Docker Compose Network                  │   │
│  │                                                     │   │
│  │  ┌────────────────────────────────────────────┐     │   │
│  │  │          web (Service)                      │     │   │
│  │  │                                            │     │   │
│  │  │  Image: shinsenter/fuelphp:php7.4-tidy     │     │   │
│  │  │  Port: 8080:80                             │     │   │
│  │  │                                            │     │   │
│  │  │  ┌──────────────────────────────────────┐  │     │   │
│  │  │  │         Apache + PHP 7.4             │  │     │   │
│  │  │  │                                      │  │     │   │
│  │  │  │  /var/www/html/ ← ./fuelphp (volume) │  │     │   │
│  │  │  │                                      │  │     │   │
│  │  │  │  Environment:                        │  │     │   │
│  │  │  │    DB_HOST=db                        │  │     │   │
│  │  │  │    DB_NAME=fuelphp                   │  │     │   │
│  │  │  │    DB_USER=root                      │  │     │   │
│  │  │  │    DB_PASS=root                      │  │     │   │
│  │  │  └──────────────────────────────────────┘  │     │   │
│  │  │                                            │     │   │
│  │  │  depends_on: db                            │     │   │
│  │  └────────────────┬───────────────────────────┘     │   │
│  │                   │                                 │   │
│  │                   │ mysql:3306 (internal)            │   │
│  │                   │                                 │   │
│  │  ┌────────────────▼───────────────────────────┐     │   │
│  │  │          db (Service)                       │     │   │
│  │  │                                            │     │   │
│  │  │  Image: mysql:8.0                          │     │   │
│  │  │  Port: 3306:3306                           │     │   │
│  │  │                                            │     │   │
│  │  │  Environment:                              │     │   │
│  │  │    MYSQL_ROOT_PASSWORD=root                │     │   │
│  │  │    MYSQL_DATABASE=fuelphp                  │     │   │
│  │  │                                            │     │   │
│  │  │  Volumes:                                  │     │   │
│  │  │    db_data → /var/lib/mysql                │     │   │
│  │  │    ./schema.sql → /docker-entrypoint-      │     │   │
│  │  │                    initdb.d/schema.sql     │     │   │
│  │  └────────────────────────────────────────────┘     │   │
│  │                                                     │   │
│  │  Volumes:                                           │   │
│  │    db_data (named volume)                           │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

## Request Flow Architecture

```
┌──────┐    ┌─────────────────────────────────────────────────────────────┐
│      │    │                    FuelPHP Application                       │
│      │    │                                                             │
│  B   │    │  ┌──────────┐    ┌───────────┐    ┌─────────┐              │
│  r   │──→ │  │  index.  │──→ │ bootstrap │──→ │  Fuel   │              │
│  o   │    │  │  php     │    │  .php     │    │  ::init │              │
│  w   │    │  └──────────┘    └───────────┘    └────┬────┘              │
│  s   │    │                                        │                    │
│  e   │    │                                   ┌────▼────┐               │
│  r   │    │                                   │ Router  │               │
│      │    │                                   └────┬────┘               │
│      │    │              _root_ → wiki/index       │                    │
│      │    │              convention → wiki/*        │                    │
│      │    │                                   ┌────▼──────────────┐     │
│      │    │                                   │  Controller_Wiki  │     │
│      │    │                                   │  action_*()       │     │
│      │    │                                   └───┬──────────┬───┘     │
│      │    │                                       │          │          │
│      │    │                              ┌────────▼──┐  ┌───▼──────┐   │
│      │    │                              │ Model_Page│  │Presenter │   │
│      │    │                              │ (ORM)     │  │→ View    │   │
│      │    │                              └─────┬─────┘  └──────────┘   │
│      │    │                                    │                        │
│      │←── │                              ┌─────▼─────┐                  │
│      │    │                              │  MySQL     │                  │
│      │    │                              │  (PDO)     │                  │
└──────┘    │                              └───────────┘                  │
            └─────────────────────────────────────────────────────────────┘
```

## Laravel 13 Target Deployment Diagram

```
┌────────────────────────────────────────────────────────────┐
│                    Docker Host (Target)                      │
│                                                            │
│  ┌─────────────────────────────────────────────────────┐   │
│  │              Docker Compose Network                  │   │
│  │                                                     │   │
│  │  ┌────────────────────────────────────────────┐     │   │
│  │  │          web (Service)                      │     │   │
│  │  │                                            │     │   │
│  │  │  Image: php:8.2-apache (or nginx+fpm)      │     │   │
│  │  │  Port: 8080:80                             │     │   │
│  │  │                                            │     │   │
│  │  │  Laravel 13 Application                    │     │   │
│  │  │  ├── routes/web.php                        │     │   │
│  │  │  ├── app/Http/Controllers/WikiController   │     │   │
│  │  │  ├── app/Models/Page                       │     │   │
│  │  │  ├── resources/views/wiki/*.blade.php      │     │   │
│  │  │  └── .env (credentials)                    │     │   │
│  │  └────────────────┬───────────────────────────┘     │   │
│  │                   │                                 │   │
│  │  ┌────────────────▼───────────────────────────┐     │   │
│  │  │          db (Service)                       │     │   │
│  │  │  Image: mysql:8.0                          │     │   │
│  │  └────────────────────────────────────────────┘     │   │
│  └─────────────────────────────────────────────────────┘   │
└────────────────────────────────────────────────────────────┘
```

---

*[← Back to README](../../README.md)*
