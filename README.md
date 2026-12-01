# Customer portal

Customer-facing web portal: account overview and statement upload.
A PHP application served by Apache, shipped as a container image.

## Stack

| Component | Version |
|---|---|
| Base image | `docker.io/library/php:8.3.35-apache` |
| PHP | 8.3.35 |
| Web server | Apache 2.4 (from the base image) |

## Layout

| Path | Purpose |
|---|---|
| `Dockerfile` | Image build on the PHP / Apache base image |
| `app/` | Application code, copied to `/var/www/html` |

## Build

```bash
podman build -t localhost/php2shell-demo:php-8.3.35 -t localhost/php2shell-demo:latest -f Dockerfile .
```

## Run

```bash
podman run -d --name php2shell-demo --restart=always -p 127.0.0.1:8080:80 localhost/php2shell-demo:latest
```

Health check: `curl http://127.0.0.1:8080/?format=json` returns `{"app":"customer-portal","status":"ok","php_version":"..."}`.

## Upgrading PHP

Change the tag in the `FROM` line of the `Dockerfile` (for example `php:8.3.37-apache`), rebuild, and replace the running container.
