Lee primero CLAUDE.md y respeta sus reglas (paleta dcc-*, contenido en src/data/, .jsx sin TypeScript, accesibilidad, mobile-first). Confirma que estás en ~/code/delcampo-coopman (Astro), no en ~/code/delcampocoopman.

## Objetivo
Incorporar al sitio el contenido de "Nuestros servicios" y "Conoce más" de una propuesta que envió la clienta. Usa SOLO el texto de abajo, literal (no lo reescribas ni inventes descripciones). Adáptalo a los componentes y estilos que ya existen; NO copies el diseño de la propuesta (fondo oscuro completo, dorado, serif en versalitas). No cambies la paleta: está pendiente el logo nuevo.

## Fase 0: revisar (sin escribir aún)
- Revisa src/data/, ServiceCard.astro, pages/index.astro, pages/servicios.astro y pages/recursos.astro.
- Dime qué servicios existen hoy que NO están en la lista nueva (p. ej. formación, delitos medioambientales). No los borres: déjalos listados en el resumen final para que yo decida.

## Fase 1: datos
1. Crea o actualiza `src/data/services.js` con estos 6 servicios, en este orden (id, número, título). Ninguno trae descripción: deja `description: ''` con un comentario `// TODO: descripción pendiente de la clienta`.
   01. Evaluación de Modelos de Prevención de Delitos Ley 20.393
   02. Diseño e implementación de Modelos de Prevención de Delitos Ley 20.393
   03. Servicio externo de Compliance Officer
   04. Diseño e implementación de Manual de Prevención de Lavado de Activos y Financiamiento del Terrorismo (Ley 19.913 UAF)
   05. Diseño e implementación de la Ley 21.719 sobre Tratamiento de Datos Personales
   06. Asesoría especializada en Derecho Penal y Litigación

2. Crea `src/data/conoce-mas.js` con estas 7 fichas (id/slug, número, título, subtítulo opcional, párrafos como array):

01 — ¿Qué es el compliance?
P1: El compliance, o cumplimiento normativo, es la forma en que una organización incorpora sus obligaciones legales y sus reglas internas a las decisiones de todos los días. Esto implica definir quién es responsable de cada control, cómo se verifica que funcione y qué hacer cuando se detecta un incumplimiento.
P2: En una empresa, las decisiones se toman en distintas áreas y bajo presiones concretas. Una meta comercial puede llevar a acelerar una contratación, o una responsabilidad repartida entre varios equipos puede dejar una revisión sin dueño. Un programa de cumplimiento permite identificar dónde pueden ocurrir esas fallas y establecer medidas para prevenirlas.
P3: Cuando se produce una infracción, el programa facilita su detección e investigación, la adopción de medidas correctivas y, cuando corresponde, la aplicación de sanciones. La forma en que la empresa responde también influye en su cultura de cumplimiento. Las personas necesitan saber que pueden plantear una duda a tiempo y que, si reportan una irregularidad, la organización actuará de manera coherente con sus propias reglas.

02 — Ley N.º 20.393 — Subtítulo: Responsabilidad penal de las personas jurídicas
Es la ley chilena que establece en qué circunstancias una empresa u otra persona jurídica puede responder penalmente por delitos cometidos en el marco de su actividad. Uno de los elementos que se considera es si la falta de implementación efectiva de un modelo adecuado de prevención favoreció o facilitó la comisión del delito.

03 — Ley N.º 21.595 — Subtítulo: Delitos económicos
Es la ley que organiza los delitos económicos en cuatro categorías y establece reglas especiales para determinar sus penas y otras consecuencias. También incorporó delitos contra el medio ambiente al Código Penal y amplió el catálogo de delitos que pueden dar lugar a responsabilidad penal de las personas jurídicas conforme a la Ley N.º 20.393.

04 — Ley N.º 19.913 — Subtítulo: Prevención del lavado de activos
Es la ley que creó la Unidad de Análisis Financiero (UAF) y tipificó el delito de lavado de activos. Establece, además, obligaciones para las personas y entidades que la ley identifica como sujetos obligados, entre ellas la de reportar a la UAF las operaciones sospechosas de lavado de activos o financiamiento del terrorismo que adviertan en el ejercicio de sus actividades.

05 — Ley N.º 21.719 — Subtítulo: Protección de datos personales
Modifica la Ley N.º 19.628, sobre Protección de la Vida Privada, que con esta reforma pasa a denominarse Ley sobre Protección y Tratamiento de los Datos Personales. La reforma actualiza las reglas sobre cómo las organizaciones pueden recopilar, utilizar, almacenar y compartir datos personales, refuerza los derechos de sus titulares y crea la Agencia de Protección de Datos Personales, encargada de fiscalizar el cumplimiento de la normativa.

06 — Modelo de Prevención de Delitos (MPD)
Es el sistema mediante el cual una organización identifica en qué actividades podrían cometerse delitos y establece medidas para prevenirlos y detectarlos. Conforme al artículo 4 de la Ley N.º 20.393, el modelo debe ajustarse a las características de la organización e implementarse efectivamente. Entre sus elementos se incluyen protocolos, canales seguros de denuncia, responsables con facultades y recursos para supervisarlo, y evaluaciones periódicas por terceros independientes.

07 — Compliance Officer — Subtítulo: Oficial de cumplimiento
Es la persona que coordina y supervisa el programa de cumplimiento de una organización. Según el alcance de su cargo, asesora a las áreas en la aplicación de políticas y controles, monitorea los riesgos e informa a la administración sobre los hallazgos y las medidas pendientes. En Chile, esta función puede comprender la supervisión del Modelo de Prevención de Delitos si la persona ha sido designada para ello. En el caso de los sujetos obligados del sector privado, la Ley N.º 19.913 contempla la designación de un oficial de cumplimiento responsable de la relación con la UAF.

## Fase 2: páginas y componentes
- Servicios: usa ServiceCard.astro (pule si hace falta, no lo reemplaces) en la home (grilla de los 6) y en /servicios. Mientras no haya descripción, la tarjeta muestra número + título sin texto vacío.
- Conoce más: crea `ConoceMasCard.astro` (o reutiliza un patrón existente) y muéstralo en /recursos con ancla `#conoce-mas`. "¿Qué es el compliance?" va destacado arriba, ancho completo; las 6 fichas restantes en grilla de 2 columnas en desktop, 1 en móvil. En la home, solo un teaser (título + 3 o 4 fichas resumidas o un enlace "Conoce más" a /recursos#conoce-mas).
- Agrega "Conoce más" al Header (enlace a /recursos#conoce-mas) sin romper el menú móvil.
- Texto largo sobre fondo claro, cuerpo ≥ 16px, interlineado 1.6, un solo h1 por página y jerarquía h2/h3 correcta. Subtítulos de ley en versalitas o uppercase pequeño con color dcc-navy/indigo, no naranja.
- Opcional: añade JSON-LD tipo FAQPage o DefinedTermSet para las fichas si encaja con SEO.astro.

## Fase 3: verificar
- Ejecuta `npm run build` y corrige errores antes de decir que está listo.
- Resumen final: archivos creados y modificados, servicios antiguos que no están en la lista nueva, y TODO pendientes.
