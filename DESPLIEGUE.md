# Despliegue · Del Campo & Coopman

Guía para publicar el sitio en el hosting cPanel (V2 Networks) y dejar operativo el administrador de contenidos (Decap CMS).

Última compilación verificada: 2026-12-05 · `npx astro build --force` sin errores · 4 páginas (`/`, `/servicios`, `/recursos`, `/equipo`) · `dist/` ≈ 2,6 MB.

---

## Cómo funciona

```
Editas código o la clienta edita en /admin
        │
        ▼
Commit en GitHub (rama main)
        │
        ▼
GitHub Actions: npm ci → npm run build → sube dist/ por FTPS
        │
        ▼
public_html en cPanel  →  https://delcampocoopman.cl  (≈ 2–5 min)
```

- **Sitio**: estático (Astro). El hosting solo sirve archivos y ejecuta PHP.
- **CMS**: `https://delcampocoopman.cl/admin/`. Guarda los cambios como commits en GitHub.
- **Login del CMS**: con GitHub, mediante `public/oauth/auth.php` y `callback.php` en el mismo hosting.
- **Secretos**: el `client_secret` de GitHub vive en un archivo **fuera** de `public_html`, nunca en el repo.

---

## 1. Decisiones y ajustes previos (en el código)

Haz esto antes del primer push.

### 1.1 Rama de despliegue

El sitio se despliega desde **`main`** (configurado en `.github/workflows/deploy.yml` y en `branch` de `public/admin/config.yml`; deben coincidir). La antigua rama `master` del remoto ya no se usa y puede borrarse en GitHub (*Branches*).

El commit anterior de `main` («act», intento con Netlify) quedó respaldado en el tag local `respaldo-main-act`.

### 1.2 Ruta del archivo de secretos en el hosting

En `public/oauth/auth.php` y `public/oauth/callback.php`, reemplaza `USUARIO` por tu usuario real de cPanel (lo ves en el Administrador de archivos, arriba: `/home/TU_USUARIO`):

```php
const DECAP_OAUTH_CONFIG = '/home/USUARIO/decap-oauth-config.php';
```

Las dos rutas deben ser idénticas.

### 1.3 Archivos que no necesitas publicar en el repo (opcional)

En la raíz hay dos documentos de trabajo que no afectan el sitio: `SERVICIOSCONOCEMAS.md` y `servicios-y-conoce-mas.md`. Puedes subirlos o moverlos a `docs/`. `public/images/gabriela-del-camp2.jpg` no se usa en el sitio; bórralo si no lo necesitas (se sube al hosting igual).

---

## 2. Configuración manual (una sola vez)

### 2.1 Respaldo del hosting

cPanel → *Administrador de archivos* → selecciona `public_html` → *Comprimir* → descarga el `.zip`. Hoy contiene la página “Sitio en Renovación”; el primer deploy la reemplaza.

### 2.2 Verificar PHP y SSL

- cPanel → *Seleccionar versión de PHP*: debe ser **7.4 o superior**, con la extensión **curl** activada.
- cPanel → *SSL/TLS Status*: el dominio debe tener certificado activo (AutoSSL). Sin HTTPS el login del CMS no funciona.
- Abre `https://delcampocoopman.cl` y `https://www.delcampocoopman.cl` y anota **cuál es la URL final** (con o sin `www`). La usarás en 2.4 y 2.5.

### 2.3 Cuenta FTP para el deploy

cPanel → *Cuentas FTP* → crear cuenta:

- Usuario: por ejemplo `deploy@delcampocoopman.cl`
- Directorio: **`public_html`** (que la cuenta apunte directo ahí)
- Anota: servidor (suele ser `ftp.delcampocoopman.cl`), puerto `21`, usuario y contraseña.

> Si la cuenta apuntara a la carpeta de inicio en vez de `public_html`, cambia `server-dir: ./` por `server-dir: ./public_html/` en `.github/workflows/deploy.yml`.

### 2.4 OAuth App de GitHub (login del CMS)

GitHub → *Settings → Developer settings → OAuth Apps → New OAuth App* (mejor en una organización del estudio, si existe):

| Campo | Valor |
|---|---|
| Application name | Del Campo & Coopman · CMS |
| Homepage URL | `https://delcampocoopman.cl` |
| Authorization callback URL | `https://delcampocoopman.cl/oauth/callback.php` |

Copia el **Client ID** y genera un **Client secret** (se muestra una sola vez).

> Si el sitio queda servido con `www`, usa `https://www.delcampocoopman.cl` en todas las URLs (aquí, en 2.5 y en `base_url` de `public/admin/config.yml`).

### 2.5 Archivo de secretos en el hosting

cPanel → *Administrador de archivos* → carpeta de inicio `/home/TU_USUARIO/` (**al lado** de `public_html`, no dentro) → crear `decap-oauth-config.php`:

```php
<?php
return [
  'client_id'      => 'PEGA_CLIENT_ID',
  'client_secret'  => 'PEGA_CLIENT_SECRET',
  'allowed_origin' => 'https://delcampocoopman.cl',
  'scope'          => 'repo', // 'public_repo' si el repo es público
];
```

Permisos **600** (clic derecho → *Change Permissions*). La ruta debe coincidir con la del punto 1.2.

### 2.6 Secrets del repositorio

GitHub → repo `ramosaqueda/delcampocoopmanv2` → *Settings → Secrets and variables → Actions → New repository secret*:

| Nombre | Valor |
|---|---|
| `FTP_SERVER` | p. ej. `ftp.delcampocoopman.cl` |
| `FTP_USERNAME` | usuario de la cuenta FTP (2.3) |
| `FTP_PASSWORD` | contraseña de la cuenta FTP |

---

## 3. Primer despliegue

Desde la carpeta del proyecto:

```bash
# 1. Comprobar que compila
npm run build

# 2. Revisar qué se va a subir
git status

# 3. Commit de los ajustes del punto 1 (incluye package-lock.json: sin él, `npm ci` falla)
git add -A
git commit -m "Configura ruta de secretos OAuth"

# 4. Publicar (dispara el deploy)
git push origin main
```

Luego, en GitHub → pestaña **Actions** → workflow **“Deploy a cPanel”**: espera el check verde (2–4 min). Si quieres relanzarlo sin hacer commit: botón **Run workflow**.

El workflow verifica antes de subir que `dist/` contenga `admin/` y `oauth/`, y **no borra** archivos del servidor (no usa `dangerous-clean-slate`). La primera subida sube todo; las siguientes, solo lo que cambió.

---

## 4. Verificación después del deploy

- [ ] `https://delcampocoopman.cl` muestra el sitio nuevo (recarga con Ctrl+F5 / Cmd+Shift+R).
- [ ] `/servicios`, `/recursos`, `/equipo` cargan.
- [ ] Menú móvil abre y cierra; los enlaces llevan a su sección.
- [ ] Botón flotante de WhatsApp abre el chat con +56 9 9768 4860.
- [ ] `https://delcampocoopman.cl/robots.txt` existe y bloquea `/admin/` y `/oauth/`.
- [ ] `https://delcampocoopman.cl/oauth/` **no** lista archivos (debe dar 403).
- [ ] `https://delcampocoopman.cl/admin/` muestra la pantalla de Decap con **Iniciar sesión con GitHub**.
- [ ] Login: se abre la ventana de GitHub, autorizas, la ventana se cierra y entras al CMS.
- [ ] Edita algo pequeño (p. ej. el resumen de un servicio) → **Publicar** → aparece un commit nuevo en GitHub → se dispara otro deploy → el cambio se ve en el sitio a los pocos minutos.

---

## 5. Acceso de la clienta

1. Gabriela crea una cuenta en GitHub (gratuita).
2. Repo → *Settings → Collaborators → Add people* → su usuario, permiso **Write**.
3. Ella acepta la invitación (llega por correo).
4. Le compartes `docs/como-editar.md` (guía en lenguaje simple).

---

## 6. Despliegue manual (alternativa sin GitHub Actions)

Útil si el workflow falla y necesitas publicar ya:

```bash
npm run build
cd dist && zip -r ../sitio.zip . && cd ..
```

cPanel → *Administrador de archivos* → `public_html` → *Cargar* `sitio.zip` → *Extraer*. Comprueba que se hayan copiado los archivos ocultos (`oauth/.htaccess`).

> Ojo: los cambios hechos desde el CMS solo se publican vía GitHub Actions. El deploy manual es un respaldo, no el flujo normal.

---

## 7. Desarrollo y prueba local del CMS

```bash
npm install
npm run dev                 # sitio en http://localhost:4321
npx decap-server            # en otra terminal: backend local del CMS
```

- CMS local: **http://localhost:4321/admin/index.html** (en local, `/admin/` sin `index.html` da 404; en producción funciona).
- En local los cambios se escriben directo en `src/content/` (sin login ni commit).
- Si ves errores de imágenes o entradas que ya borraste: detén el servidor y usa `npm run dev -- --force` (limpia la caché de contenido).

---

## 8. Solución de problemas

| Síntoma | Causa probable | Qué hacer |
|---|---|---|
| Action falla en `npm ci` | `package-lock.json` sin commit o desactualizado | `npm install`, commit del lock, push |
| Action falla en “Subir por FTPS” | Credenciales o servidor FTP incorrectos, o el hosting no acepta FTPS | Revisa los 3 secrets; prueba `protocol: ftps-legacy` o pide a V2 Networks habilitar FTPS explícito |
| El sitio aparece en una subcarpeta | La cuenta FTP apunta a la carpeta de inicio | Ajusta `server-dir` (ver 2.3) |
| `/admin/` → “Error de configuración del acceso” | Ruta del archivo de secretos incorrecta | Revisa 1.2 y 2.5 (ruta idéntica en ambos PHP) |
| La ventana de login se abre pero no vuelve al CMS | `allowed_origin` no coincide con la URL real (con/sin `www`) | Iguala `allowed_origin`, Homepage URL, callback URL y `base_url` |
| “No se pudo verificar la solicitud de acceso” | La sesión PHP no se conservó (cookies bloqueadas o se mezcló `www`/sin `www`) | Usa siempre la misma URL; prueba en ventana normal (no incógnito) |
| GitHub: *redirect_uri mismatch* | Callback URL de la OAuth App distinta a la del PHP | Deben ser exactamente `https://delcampocoopman.cl/oauth/callback.php` |
| La clienta entra pero no puede publicar | No es colaboradora o no aceptó la invitación | Repite el paso 5 |
| El build falla después de editar en el CMS | Un campo obligatorio vacío o un archivo de imagen ausente | Revisa el log de Actions; corrige la entrada desde el CMS |

---

## 9. Pendientes de contenido (no bloquean el deploy)

- [ ] **Jorge Izquierdo**: cargo, biografía y trayectoria (`src/content/equipo/jorge-izquierdo.md`, editable desde el CMS).
- [ ] **Descripciones de los 6 servicios** (campo “Descripción breve” en el CMS).
- [ ] **Correo** `contacto@delcampocoopman.cl`: confirmar que existe (`src/data/contact.ts`).
- [ ] **Cliente “Coelgio Andres Bello”**: corregir a “Colegio Andrés Bello” desde el CMS; cargar el resto de logos con autorización de cada cliente.
- [ ] **Logo oficial** en SVG o PNG sin efecto de brillo (hoy se usa una versión limpiada del PNG recibido).
- [ ] **Nombre de la marca**: unificar “Del Campo Coopman” (header, logo) y “Del Campo & Coopman” (footer).
- [ ] **Favicon** con el emblema (hoy es el de Astro).
- [ ] **Redes del footer**: los íconos de enlace y correo apuntan a `#`; falta la URL de LinkedIn.
- [ ] **Contenido sin verificar** aún en la home: fechas y temas de “Alertas Legales & Insights” (2023, “FinTech”) y la frase “Designed with Luxury Dark Mode” del footer.
- [ ] **SEO**: Schema.org `LegalService`, Open Graph y sitemap (pedidos en `CLAUDE.md`, no implementados).
