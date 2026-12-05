# Decap CMS para Del Campo & Coopman

Arquitectura elegida:

- Repo en GitHub (rama `main`).
- GitHub Actions construye Astro en cada push y sube `dist/` por FTPS al cPanel de V2 Networks (`public_html/`).
- Decap CMS en `https://delcampocoopman.cl/admin`, backend `github`. La clienta entra con su cuenta de GitHub, edita y Decap hace un commit; el commit dispara el deploy (unos 2 minutos).
- Login con GitHub mediante un pequeño handler OAuth en PHP (`/oauth/auth.php` y `/oauth/callback.php`) que vive en el mismo hosting. Sin Netlify, sin Cloudflare, sin MySQL. El secreto OAuth queda en un archivo **fuera** de `public_html`, nunca en el repo.

El documento tiene dos partes: **A. Pasos a mano** (Rafa) y **B. Prompt para Claude Code** (copiar y pegar). Conviene hacer B primero (Fases 0 a 3 funcionan en local sin credenciales) y A antes de la Fase 4.

---

## A. Pasos a mano (Rafa)

1. **Respaldo del hosting.** En cPanel, descarga una copia de `public_html` (hoy tiene la página "Sitio en Renovación"). El primer deploy la reemplaza.
2. **Repo en GitHub.** Crea un repo (privado está bien) y sube `~/code/delcampo-coopman` con rama `main`. Asegúrate de que `.gitignore` incluya `node_modules/`, `dist/`, `.env`.
3. **Cuenta FTP en cPanel.** cPanel → *Cuentas FTP* → crea una cuenta limitada a `public_html` (por ejemplo `deploy@delcampocoopman.cl`). Anota servidor (suele ser `ftp.delcampocoopman.cl`), puerto (21) y si acepta FTPS explícito (casi todos los cPanel sí). Si V2 Networks da SFTP por SSH, también sirve, pero el prompt usa FTPS.
4. **Secrets del repo.** GitHub → repo → *Settings → Secrets and variables → Actions* → crea:
   - `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`.
5. **OAuth App de GitHub.** GitHub → *Settings → Developer settings → OAuth Apps → New OAuth App*:
   - Homepage URL: `https://delcampocoopman.cl`
   - Authorization callback URL: `https://delcampocoopman.cl/oauth/callback.php`
   - Copia el **Client ID** y genera un **Client secret**.
   - Créala en tu cuenta o, mejor, en una organización de GitHub del estudio si la tienen.
6. **Archivo de secretos en el hosting.** En el Administrador de archivos de cPanel, en la carpeta de inicio (`/home/TU_USUARIO/`, **al lado** de `public_html`, no dentro), crea `decap-oauth-config.php` con:
   ```php
   <?php
   return [
     'client_id'     => 'PEGA_CLIENT_ID',
     'client_secret' => 'PEGA_CLIENT_SECRET',
     'allowed_origin'=> 'https://delcampocoopman.cl',
     'scope'         => 'repo', // 'public_repo' si el repo es público
   ];
   ```
   Permisos 600. Anota la ruta absoluta exacta (cPanel la muestra arriba) y pásasela a Claude Code si no es `/home/USUARIO/decap-oauth-config.php`.
7. **HTTPS.** Verifica que el dominio tenga SSL activo (cPanel → *SSL/TLS Status*, AutoSSL). El login no funciona sin HTTPS.
8. **Acceso de la clienta.** Gabriela crea una cuenta de GitHub; la invitas al repo como colaboradora con permiso *Write*. Con eso entra a `/admin`.

---

## B. Prompt para Claude Code

Pega desde aquí:

```text
Lee primero CLAUDE.md y respeta sus reglas (paleta dcc-*, .jsx sin TypeScript, accesibilidad, mobile-first, trabajo por fases con resumen al final). Confirma que estás en ~/code/delcampo-coopman (Astro), no en ~/code/delcampocoopman (Next.js).

## Objetivo
Que la clienta edite los servicios y las fichas de "Conoce más" sin tocar código, con Decap CMS (backend git en GitHub, NO base de datos). El sitio es estático y se publica en un hosting cPanel compartido (V2 Networks) mediante GitHub Actions + FTPS. El login de Decap usa un handler OAuth en PHP alojado en el mismo hosting.

Decisiones ya tomadas, no las cambies sin preguntar:
- Decap CMS 3.x cargado desde CDN en public/admin/index.html (no lo instales como dependencia npm ni lo metas en el bundle de Astro).
- Servicios y Conoce más pasan a ser content collections de Astro, un archivo Markdown por entrada.
- Nada de Netlify Identity / Git Gateway, ni Cloudflare, ni MySQL.
- No actualices la versión mayor de Astro.
- Verifica en la documentación actual (decapcms.org y docs.astro.build) cualquier detalle de API del que no estés seguro antes de escribirlo.

## Fase 0: revisar (sin escribir aún)
- Versión de Astro en package.json. En Astro 5 las colecciones van en src/content.config.ts con loader glob(); en Astro 4 van en src/content/config.ts con type: 'content'. Usa la API que corresponda a la versión instalada.
- ¿Existe ya src/data/services.js y src/data/conoce-mas.js (del prompt "servicios-y-conoce-mas")? ¿Quién los importa (index, servicios, recursos, Header, componentes)? Lista los puntos de uso.
- ¿Existe .github/workflows/? ¿Hay output: 'static' (o sin adaptador SSR)? Si hay un adaptador SSR, avísame antes de seguir: cPanel solo sirve archivos estáticos (y PHP).
- Muéstrame el plan de archivos antes de escribir.

## Fase 1: content collections
1. Colección `servicios` en src/content/servicios/, un .md por servicio. Frontmatter:
   - title (string, obligatorio)
   - order (number, obligatorio; define el orden y el número "01", "02"... que se muestra, formateado con dos dígitos)
   - summary (string, opcional; descripción breve para la tarjeta)
   - draft (boolean, default false; si es true no se publica)
   Cuerpo Markdown opcional (descripción larga, para el futuro).
   Nombres de archivo = slug estable en kebab-case (p. ej. evaluacion-mpd-ley-20393.md).
2. Colección `conoceMas` en src/content/conoce-mas/, un .md por ficha. Frontmatter:
   - title (obligatorio), subtitle (opcional), order (number, obligatorio), featured (boolean, default false), draft (boolean, default false).
   Cuerpo = los párrafos de la ficha en Markdown.
3. Esquemas con zod (z de astro:content / astro/zod según versión) que reflejen exactamente estos campos.
4. Migra el contenido: si existen src/data/services.js y src/data/conoce-mas.js, pasa sus datos tal cual a los .md (texto literal, sin reescribir). Si no existen, usa el contenido de prompts/servicios-y-conoce-mas.md (6 servicios, 7 fichas; "¿Qué es el compliance?" con featured: true). Los servicios no tienen descripción todavía: deja summary vacío y un comentario/TODO visible en el resumen final, no en la UI.
5. Cambia las páginas y componentes para leer de getCollection() (filtrando draft, ordenando por order). ServiceCard.astro y ConoceMasCard.astro siguen siendo los componentes de presentación; solo cambia de dónde vienen los datos. Para el cuerpo de las fichas usa render()/entry.render() según la versión.
6. Cuando todo lea de las colecciones, elimina src/data/services.js y src/data/conoce-mas.js (y nada más de src/data/).
7. npm run build sin errores y el sitio se ve igual que antes.

## Fase 2: Decap CMS en /admin
1. public/admin/index.html: HTML mínimo con <meta name="robots" content="noindex">, título "Administración · Del Campo & Coopman" y
   <script src="https://cdn.jsdelivr.net/npm/decap-cms@^3.0.0/dist/decap-cms.js"></script>
   (comprueba en decapcms.org que esta sigue siendo la forma recomendada).
2. public/admin/config.yml:
   - backend: name: github, repo: "OWNER/REPO" (deja TODO: OWNER/REPO para que yo lo complete), branch: main, base_url: https://delcampocoopman.cl, auth_endpoint: oauth/auth.php
   - local_backend: true (para probar en local con npx decap-server)
   - locale: es
   - publish_mode: simple (sin editorial workflow por ahora)
   - media_folder: public/images/uploads, public_folder: /images/uploads (crea la carpeta con un .gitkeep)
   - Colección "servicios" (label "Servicios", folder src/content/servicios, create: true, delete: true, extension md, format frontmatter, slug "{{slug}}", sortable_fields [order, title]) con widgets: title (string), order (number, value_type int, hint explicando que define el orden), summary (text, required false), draft (boolean, label "Ocultar (borrador)", default false), body (markdown, required false, label "Descripción larga").
   - Colección "conoceMas" (label "Conoce más", folder src/content/conoce-mas) con title, subtitle (required false), order, featured (boolean, label "Destacada arriba"), draft, body (markdown, label "Texto").
   - Labels y hints en español claro para alguien no técnico. Los campos y tipos deben coincidir 1:1 con los esquemas zod: un campo que falte o sobre romperá el build.
3. Si existe un robots.txt o sitemap, excluye /admin y /oauth.
4. Prueba local: en una terminal npx decap-server, en otra npm run dev, abre http://localhost:4321/admin/, crea un servicio de prueba, verifica que aparece el .md en src/content/servicios y que la página lo muestra; luego bórralo.

## Fase 3: handler OAuth en PHP
Crea public/oauth/auth.php y public/oauth/callback.php (Astro los copia tal cual a dist/; el hosting ejecuta PHP). Requisitos:
- Leen la configuración con: $config = require '/home/USUARIO/decap-oauth-config.php'; usa una constante al inicio de cada archivo con esa ruta y un comentario "TODO: ruta real en cPanel". El archivo devuelve client_id, client_secret, allowed_origin y scope. Nunca pongas secretos en el repo.
- auth.php: inicia sesión PHP, genera state aleatorio (bin2hex(random_bytes(16))), lo guarda en $_SESSION y redirige a https://github.com/login/oauth/authorize con client_id, redirect_uri (https://delcampocoopman.cl/oauth/callback.php), scope y state.
- callback.php: valida state con hash_equals, intercambia el code por un token con POST a https://github.com/login/oauth/access_token (cURL, header Accept: application/json, timeout razonable), y responde una página HTML que hace el handshake que espera Decap:
  1. window.opener.postMessage("authorizing:github", allowed_origin)
  2. escucha el mensaje de respuesta del opener; solo si event.origin === allowed_origin, envía
     window.opener.postMessage('authorization:github:success:' + JSON.stringify({token, provider:'github'}), event.origin)
     o en caso de error 'authorization:github:error:' + JSON.stringify({message}).
  Escapa los valores con json_encode(..., JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT). Nunca uses '*' como targetOrigin.
- Errores con mensaje en español y sin filtrar el secreto. Headers: Cache-Control: no-store; en callback, Content-Type text/html; charset=utf-8.
- public/oauth/.htaccess: Options -Indexes.
- Compatible con PHP 7.4+ (sin sintaxis de PHP 8 exclusiva) por si el cPanel tiene una versión antigua.
- Verifica la sintaxis con php -l si tienes PHP instalado; si no, dilo.

## Fase 4: deploy con GitHub Actions
.github/workflows/deploy.yml:
- on: push a main y workflow_dispatch. concurrency para que no corran dos deploys a la vez.
- Pasos: actions/checkout, actions/setup-node (versión de Node compatible con el Astro instalado, con cache npm), npm ci, npm run build, y SamKirkland/FTP-Deploy-Action (verifica la última versión estable en su repo; a diciembre de 2026 es v4.4.0) con:
  server: ${{ secrets.FTP_SERVER }}, username: ${{ secrets.FTP_USERNAME }}, password: ${{ secrets.FTP_PASSWORD }}, protocol: ftps, port: 21, local-dir: ./dist/, server-dir: ./ (la cuenta FTP ya apunta a public_html; deja comentario por si no fuera así), y exclude con los valores por defecto.
- NO uses dangerous-clean-slate.
- Asegura que dist/ incluya admin/ y oauth/ (comprueba después de npm run build).

## Fase 5: guía para la clienta
Crea docs/como-editar.md (en español, sin jerga): cómo entrar a /admin con GitHub, editar un servicio, cambiar el orden, ocultar uno, agregar una ficha de Conoce más, y que los cambios tardan unos minutos en verse publicados.

## Fase 6: verificar y resumir
- npm run build sin errores.
- Resumen final: archivos creados, modificados y eliminados; TODOs pendientes (OWNER/REPO, ruta del archivo de secretos, descripciones de servicios); y lista de lo que yo debo hacer a mano antes del primer deploy (secrets FTP, OAuth App, archivo de configuración en cPanel).
- No hagas commit ni push sin que te lo pida.
```

---

## Prueba final (después del primer deploy)

1. Haz push a `main` y revisa la pestaña *Actions* del repo hasta que el deploy quede en verde.
2. Abre `https://delcampocoopman.cl/admin/`, entra con GitHub y edita algo pequeño.
3. Comprueba que aparece un commit nuevo en el repo, que se dispara otro deploy y que el cambio se ve en el sitio a los pocos minutos.
4. Si el login abre la ventana pero no vuelve a Decap, revisa que `allowed_origin` coincida exactamente con la URL del sitio (con o sin `www`) y que el callback URL de la OAuth App sea idéntico.

Fuentes verificadas el 2026-12-05: [Decap: instalación](https://decapcms.org/docs/install-decap-cms/), [Decap: backends](https://decapcms.org/docs/backends-overview/), [FTP-Deploy-Action](https://github.com/SamKirkland/FTP-Deploy-Action), [decap-proxy (alternativa con Cloudflare Worker)](https://github.com/sterlingwes/decap-proxy).
