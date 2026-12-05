/** @type {import('tailwindcss').Config} */
export default {
	content: ['./src/**/*.{astro,html,js,jsx,md,mdx,svelte,ts,tsx,vue}'],
	darkMode: 'class',
	theme: {
		extend: {
			// Paleta de marca (ver CLAUDE.md §5). Único lugar donde se definen los colores:
			// cuando llegue el logo nuevo, ajustar aquí.
			colors: {
				dcc: {
					navy: "#11284a", // base de marca: header, footer, hero
					"navy-light": "#1a3665", // superficies oscuras secundarias, tarjetas
					gold: "#c8a339", // único acento; nunca como texto sobre fondo claro
					"gold-dark": "#86691c", // dorado para texto/íconos sobre fondo claro
					light: "#f0f4f8", // fondo claro neutro
				},
			},
			fontFamily: {
				display: ["Manrope", "sans-serif"],
				serif: ["Cinzel", "serif"],
			},
			backgroundImage: {
				"gradient-radial": "radial-gradient(var(--tw-gradient-stops))",
			},
			borderRadius: {
				DEFAULT: "0.25rem",
				lg: "0.5rem",
				xl: "0.75rem",
				"2xl": "1rem",
				full: "9999px",
			},
		},
	},
	plugins: [],
};
