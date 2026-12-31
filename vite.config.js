import { defineConfig } from 'vite';
import { readFileSync } from 'node:fs';
import { resolve } from 'node:path';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

const cvStudioEntry = resolve('resources/js/cv-studio.js');
const cvStudioScripts = [
    'resources/js/cv-studio/config/studio-settings.js',
    'resources/js/cv-studio/config/ui-translations.js',
    'resources/js/cv-studio/document/data-model.js',
    'resources/js/cv-studio/document/content-rendering.js',
    'resources/js/cv-studio/document/cv-renderers.js',
    'resources/js/cv-studio/document/document-rendering.js',
    'resources/js/cv-studio/editor/state-and-history.js',
    'resources/js/cv-studio/preview/page-layout.js',
    'resources/js/cv-studio/editor/design-picker.js',
    'resources/js/cv-studio/library/cv-library-manager.js',
    'resources/js/cv-studio/profile/photo-controls.js',
    'resources/js/cv-studio/editor/section-visibility.js',
    'resources/js/cv-studio/analysis/ats-analysis.js',
    'resources/js/cv-studio/editor/preview-refresh.js',
    'resources/js/cv-studio/editor/json-highlighter.js',
    'resources/js/cv-studio/editor/json-controller.js',
    'resources/js/cv-studio/export/pdf/text-layer.js',
    'resources/js/cv-studio/export/pdf/text-verification.js',
    'resources/js/cv-studio/export/pdf/download.js',
    'resources/js/cv-studio/editor/form-fields.js',
    'resources/js/cv-studio/preview/section-ordering.js',
    'resources/js/cv-studio/editor/form-actions.js',
    'resources/js/cv-studio/navigation/editor-navigation.js',
].map((path) => resolve(path));

const cvStudioBundle = {
    name: 'cv-studio-ordered-scripts',
    enforce: 'pre',
    load(id) {
        if (resolve(id.split('?')[0]) !== cvStudioEntry) {
            return null;
        }

        return cvStudioScripts.map((path) => {
            this.addWatchFile(path);

            return readFileSync(path, 'utf8');
        }).join('\n');
    },
};

export default defineConfig({
    plugins: [
        cvStudioBundle,
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/filament/admin/theme.css',
                'resources/css/cv-studio/templates/cv.css',
                'resources/css/cv-studio/templates/cover-letter.css',
                'resources/css/cv-studio/studio.css',
                'resources/js/app.js',
                'resources/js/cv-studio.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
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
