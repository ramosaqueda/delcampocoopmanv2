// Datos de contacto del estudio: única fuente para Contact, Footer y el botón de WhatsApp.
// Confirmados por el cliente el 2026-12-05.

const phoneDigits = '56997684860'; // formato internacional, sin "+" ni espacios

export const contact = {
	address: {
		street: 'Huanhualí N.º 565, Oficina 200',
		city: 'La Serena',
	},
	phone: {
		display: '+56 9 9768 4860',
		href: `tel:+${phoneDigits}`,
	},
	whatsapp: {
		display: '+56 9 9768 4860',
		href: `https://wa.me/${phoneDigits}`,
	},
	// TODO: confirmar con el cliente que este correo existe y está activo.
	email: 'contacto@delcampocoopman.cl',
};
