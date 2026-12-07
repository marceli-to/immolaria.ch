import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
	plugins: [
		laravel({
			input: ['resources/css/app.css', 'resources/js/app.js'],
			refresh: true,
			fonts: [
				// Inter (variable, latin subset, from @fontsource-variable/inter): regular and bold.
				local('Inter', {
					variants: [{ src: 'resources/fonts/inter-latin-variable.woff2', weight: '100 900' }],
					variable: '--font-inter',
				}),
			],
		}),
		tailwindcss(),
	],
	server: {
		watch: {
			ignored: ['**/storage/framework/views/**'],
		},
	},
});
