// Acceso a las colecciones editables: oculta borradores y ordena por `order`.
import { getCollection } from 'astro:content';

const byOrder = (a: { data: { order: number } }, b: { data: { order: number } }) =>
	a.data.order - b.data.order;

/** Número visible de dos dígitos: 1 → "01". */
export const formatNumber = (order: number) => String(order).padStart(2, '0');

export async function getServicios() {
	const entries = await getCollection('servicios', ({ data }) => !data.draft);
	return entries.sort(byOrder);
}

export async function getEquipo() {
	const entries = await getCollection('equipo', ({ data }) => !data.draft);
	return entries.sort(byOrder);
}

export async function getClientes() {
	const entries = await getCollection('clientes', ({ data }) => !data.draft);
	return entries.sort(byOrder);
}

export async function getConoceMas() {
	const entries = await getCollection('conoceMas', ({ data }) => !data.draft);
	return entries.sort(byOrder);
}
