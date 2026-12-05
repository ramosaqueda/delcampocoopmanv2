// Colecciones de contenido editables desde Decap CMS (public/admin/config.yml).
// Los campos deben coincidir 1:1 con los del CMS: si uno falta o sobra, el build falla.
import { defineCollection, z } from 'astro:content';
import { glob } from 'astro/loaders';

const servicios = defineCollection({
	loader: glob({ pattern: '**/*.md', base: './src/content/servicios' }),
	schema: z.object({
		title: z.string(),
		order: z.number().int(),
		summary: z.string().optional(),
		draft: z.boolean().default(false),
	}),
});

const conoceMas = defineCollection({
	loader: glob({ pattern: '**/*.md', base: './src/content/conoce-mas' }),
	schema: z.object({
		title: z.string(),
		subtitle: z.string().optional(),
		order: z.number().int(),
		featured: z.boolean().default(false),
		draft: z.boolean().default(false),
	}),
});

// Integrantes del equipo. La foto vive junto al .md (Decap: media_folder '') y
// Astro la optimiza a WebP. El cuerpo Markdown es la biografía.
const equipo = defineCollection({
	loader: glob({ pattern: '**/*.md', base: './src/content/equipo' }),
	schema: ({ image }) =>
		z.object({
			name: z.string(),
			role: z.string().optional(),
			order: z.number().int(),
			photo: image(),
			credentials: z.array(z.string()).default([]),
			draft: z.boolean().default(false),
		}),
});

// Logos de clientes para el carrusel de la home. El logo vive junto al .md.
const clientes = defineCollection({
	loader: glob({ pattern: '**/*.md', base: './src/content/clientes' }),
	schema: ({ image }) =>
		z.object({
			name: z.string(),
			logo: image(),
			url: z.string().url().optional().or(z.literal('')),
			order: z.number().int(),
			draft: z.boolean().default(false),
		}),
});

export const collections = { servicios, conoceMas, equipo, clientes };
