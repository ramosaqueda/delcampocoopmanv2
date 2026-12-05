# CLAUDE.md — Sitio web Del Campo & Coopman

Reglas del proyecto para Claude Code. Léelas antes de cualquier cambio, y en especial antes de usar skills de diseño o de UI.

## 1. Qué es este proyecto

- Sitio corporativo de **Del Campo & Coopman**, estudio jurídico chileno especializado en **Compliance Penal y prevención de delitos económicos**.
- **No es una firma contable.** Una versión anterior del sitio se generó por error como asesoría contable (Contabilidad, Auditoría, SII, "presupuesto", PYMES). Si encuentras restos de ese contenido, son errores: elimínalos o reemplázalos.
- La firma la dirige **Gabriela del Campo Coopman**, ex-Fiscal, Magíster en Criminología.
- Áreas de servicio: Modelos de Prevención de Delitos (MPD), Ley 20.393 (Responsabilidad Penal de las Personas Jurídicas), evaluación y auditoría de compliance, prevención de lavado de activos (UAF), formación y capacitación, asesoría penal empresarial, delitos económicos y medioambientales.
- Público objetivo: directorios, gerencias y encargados de prevención de empresas medianas y grandes (constructoras, agrícolas, colegios, entre otros).
- Fuente de verdad del contenido: la propuesta de diseño que envió el cliente y los datos que entregue directamente. El sitio publicado en delcampocoopman.cl hoy es solo una página de "Sitio en Renovación", así que ya no sirve como referencia. No inventes servicios, cifras, títulos ni clientes. Si falta un dato, deja un `TODO:` visible en el código y avisa.

## 2. Stack

- **Astro** (proyecto local; Rafa lo trabaja con Claude Code en su laptop personal, la ruta puede no ser `~/code/delcampo-coopman`). Hay aviso de actualización a Astro 5; no actualices la versión mayor sin pedirlo.
- **React** solo para islas interactivas (`client:*`). Todo lo estático va en `.astro`.
- **Tailwind CSS** con tema extendido en `tailwind.config.mjs`.
- Formularios con Formspree. Despliegue previsto en Netlify o Vercel.
- Proyecto de referencia (Next.js, más antiguo): `~/code/delcampocoopman`. Sirve para copiar ideas y contenido, no para copiar código sin adaptarlo.

## 3. Estructura

```
src/
  layouts/Layout.astro         # plantilla base, incluye FloatingActions
  components/                  # .astro estáticos y .jsx interactivos
    Header.astro  Footer.astro  Hero.astro  SEO.astro  ServiceCard.astro
    HeroAnimated.jsx  ClientsLogos.jsx  FloatingActions.jsx
    ContactForm.jsx  TestimonialSlider.jsx  StatCounter.jsx
  data/hero-slides.js          # datos de contenido separados de los componentes
  pages/ index  servicios  nosotros  contacto  recursos (.astro)
public/images/clients/         # logos de clientes
public/images/gabriela-del-campo.jpg
```

- Contenido (textos, servicios, slides, testimonios) en `src/data/`, no escrito a mano dentro de los componentes.
- Un componente por archivo, nombres en PascalCase.

## 4. Reglas de código

- **Archivos `.jsx` = JavaScript puro.** No uses `interface`, `type` ni anotaciones TypeScript en `.jsx`: rompe el build de Vite/esbuild (error ya ocurrido en ContactForm, StatCounter y TestimonialSlider). Si quieres tipos, renombra a `.tsx` de forma explícita.
- Usa siempre rutas relativas al proyecto. Antes de escribir, confirma que estás en `~/code/delcampo-coopman` (Astro) y no en `~/code/delcampocoopman` (Next.js): ya hubo confusión entre ambos.
- Después de cada cambio, ejecuta `npm run dev` o `npm run build` y revisa que no haya errores antes de decir que algo está listo.
- No declares "listo para producción" sin haber construido el proyecto.
- Usa los colores del tema (`dcc-*`). No escribas hex sueltos en los componentes.
- Íconos: Lucide React (o Heroicons), un solo set en todo el sitio.

## 5. Guía de UI y diseño (para skills de diseño)

Cualquier skill de diseño que se use en este repo debe respetar estas reglas. Si una skill propone algo que las contradice, gana este archivo.

### Tono visual
- Estudio jurídico serio: **sobrio, confiable, institucional y moderno**. Debe transmitir autoridad y discreción, no "startup" ni "agencia creativa".
- Menos es más: espacio en blanco generoso, jerarquía clara, pocas animaciones bien hechas.
- Evita: gradientes chillones, neón, emojis en la UI, ilustraciones infantiles, fotos de stock de "contabilidad" (calculadoras, gráficos financieros), balanzas y mazos en exceso.

### Color
Paleta nueva, tomada de la propuesta de diseño del cliente. Reemplaza a la paleta anterior (azul saturado #00008B, celeste #7CB5D4, cyan y naranja). Defínela en `tailwind.config.mjs` con estos nombres:

| Token | Hex | Uso |
|---|---|---|
| `dcc-navy` | #11284a | Base de marca: header, footer, hero, titulares |
| `dcc-navy-light` | #1a3665 | Superficies secundarias oscuras, hover sobre navy, tarjetas en secciones oscuras |
| `dcc-gold` | #c8a339 | **Único acento.** CTAs, líneas finas, íconos y detalles sobre fondo navy |
| `dcc-gold-dark` | #86691c | Variante de dorado para texto o enlaces sobre fondo claro |

- Fondos claros: blanco y un gris/crema muy suave; texto de cuerpo en gris oscuro o navy, no negro puro.
- Un solo acento: no agregues otros colores de énfasis (nada de naranja, cyan, verde). Si aparecen tokens `dcc-blue`, `dcc-cyan`, `dcc-orange` o `dcc-indigo`, migra sus usos a esta paleta y elimínalos.
- Los colores del prompt contable antiguo (#10B981, #1E3A8A) tampoco son de la marca.
- **El logo va a cambiar** y el cliente lo enviará. La paleta puede ajustarse cuando llegue: mantén todos los colores en los tokens para poder cambiarlos en un solo lugar.

Contraste (WCAG AA, medido):
- Blanco sobre `dcc-navy`: 14.7:1. Blanco sobre `dcc-navy-light`: 11.9:1. Correcto.
- `dcc-gold` sobre `dcc-navy`: 6.1:1; sobre `dcc-navy-light`: 5.0:1. Correcto.
- Botón dorado: fondo `dcc-gold` con texto `dcc-navy` (6.1:1). **No** uses texto blanco sobre dorado.
- `dcc-gold` sobre blanco: 2.4:1. **No pasa.** Nunca lo uses para texto sobre fondos claros; usa `dcc-gold-dark` (5.2:1) o navy.
- Mínimo exigido: 4.5:1 para texto normal y 3:1 para texto grande y elementos de UI.

### Tipografía
- Una familia para títulos y otra para cuerpo, como máximo; comprueba cuáles están configuradas antes de cambiar.
- Tamaños fluidos con `clamp()`. **Texto de cuerpo nunca menor a 16px**, tampoco en móvil. Interlineado cómodo (1.5 a 1.7 en párrafos).
- Un solo `h1` por página y jerarquía de headings correcta.

### Layout y componentes
- Mobile-first. Breakpoints: 320, 768, 1024, 1280px.
- Áreas táctiles de al menos 44x44px.
- Radios entre 0.5 y 0.75rem, sombras suaves, transiciones de 200 a 300ms.
- Componentes premium existentes que se conservan y se pueden pulir, no reemplazar sin pedirlo: Hero animado de 4 slides (cambio cada 6s, con indicadores), logos de clientes con scroll infinito (grayscale a color en hover, pausa al hover), menú flotante de contacto (email, teléfono, WhatsApp, LinkedIn).
- Mantener coherencia entre páginas: mismo header, footer, estilo de botones y de tarjetas.

### Movimiento y accesibilidad
- Toda animación respeta `prefers-reduced-motion` (desactivar autoplay del hero y del scroll de logos).
- El hero rotativo debe poder pausarse y navegarse con teclado.
- Foco visible en todos los elementos interactivos, skip link, `alt` descriptivo, ARIA solo cuando haga falta.
- Animaciones con `transform` y `opacity`, nunca con propiedades que provoquen reflow.

### Rendimiento
- Objetivo Lighthouse > 95 en las cuatro categorías.
- Imágenes con `<Image />` de Astro, WebP/AVIF, `loading="lazy"` salvo la del hero.
- Hidratar islas React con la directiva más tardía posible (`client:visible` o `client:idle` antes que `client:load`).
- No agregar librerías de UI pesadas (MUI, Chakra, etc.) ni de animación grandes sin pedirlo.

## 6. Contenido y tono de voz

- Español de Chile, formal y claro, sin localismos ni jerga innecesaria.
- Voz experta y preventiva: explicar riesgos legales y cómo prevenirlos, sin alarmismo ni promesas de resultados.
- No usar testimonios, cifras ni logos de clientes inventados como si fueran reales. Si son placeholder, márcalos con `TODO:`.
- Datos de contacto: confírmalos con el cliente antes de publicarlos (región de Coquimbo).
- El teléfono +56 2 2345 6789 que aparece en la propuesta de diseño es **relleno**. Nunca lo uses; si no tienes el dato real, deja un `TODO:`.
- SEO: Schema.org `LegalService`, Open Graph, sitemap y robots.txt.

## 7. Pendientes conocidos

- Logos reales de clientes en `public/images/clients/`.
- Foto de Gabriela en `public/images/gabriela-del-campo.jpg`.
- URL real de LinkedIn en `FloatingActions.jsx`.
- Revisar que no queden textos del sitio contable original en ninguna página.
- Confirmar que el proyecto compila tras los últimos cambios (no se verificó en la sesión anterior).

## 8. Forma de trabajo

- Rafa prefiere trabajo por fases bien definidas y completas, con resumen de archivos creados y modificados al final.
- Antes de un rediseño grande, proponer el plan (qué componentes cambian y cómo) y esperar el visto bueno.
- Respuestas y comentarios de código en español.
