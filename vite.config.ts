import { fileURLToPath, URL } from 'node:url'
import { defineConfig, lazyPlugins, loadEnv } from 'vite-plus'
import laravel from 'laravel-vite-plugin'
import { google } from 'laravel-vite-plugin/fonts'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'
import Components from 'unplugin-vue-components/vite'
import { PrimeVueResolver } from '@primevue/auto-import-resolver'

const generatedFiles = [
    'components.d.ts',
    'resources/js/types/generated.d.ts',
    'resources/js/types/typescript-transformer-manifest.json',
    'resources/js/utils/route.ts',
]

export default defineConfig(({ mode, isSsrBuild }) => {
    // https://vite.dev/config/#using-environment-variables-in-config
    const env = loadEnv(mode, process.cwd(), '')
    const devPort = env.VITE_APP_PORT ? Number(env.VITE_APP_PORT) : 5173
    const devServerUrl = env.VITE_DEV_SERVER_URL ? new URL(env.VITE_DEV_SERVER_URL) : undefined

    return {
        lint: {
            plugins: ['eslint', 'typescript', 'unicorn', 'oxc', 'vue'],
            options: { denyWarnings: true, typeAware: true },
            rules: { 'typescript/no-explicit-any': 'off' },
            ignorePatterns: ['vendor/**', 'dist/**', 'public/**', 'bootstrap/ssr/**', 'storage/**', ...generatedFiles],
        },
        fmt: {
            printWidth: 120,
            tabWidth: 4,
            endOfLine: 'lf',
            singleQuote: true,
            semi: false,
            htmlWhitespaceSensitivity: 'css',
            ignorePatterns: generatedFiles,
            overrides: [
                {
                    files: ['**/*.vue'],
                    options: { singleAttributePerLine: true },
                },
            ],
        },
        plugins: lazyPlugins(() => [
            laravel({
                input: 'resources/js/app.ts',
                ssr: 'resources/js/ssr.ts',
                refresh: true,
                fonts: [
                    google('Inter', {
                        alias: 'sans',
                        weights: [400, 500, 600, 700],
                        styles: ['normal', 'italic'],
                        subsets: ['latin'],
                        display: 'swap',
                        preload: [{ weight: 400 }, { weight: 700 }],
                        fallbacks: ['system-ui', 'sans-serif'],
                    }),
                ],
            }),
            vue({
                template: {
                    transformAssetUrls: {
                        base: null,
                        includeAbsolute: false,
                    },
                },
            }),
            tailwindcss(),
            Components({
                resolvers: [PrimeVueResolver()],
            }),
        ]),
        resolve: {
            alias: {
                '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
            },
        },
        server: {
            port: devPort,
            strictPort: true,
            host: devServerUrl ? '0.0.0.0' : 'localhost',
            origin: devServerUrl?.origin,
            allowedHosts: devServerUrl ? [devServerUrl.hostname] : undefined,
            cors: devServerUrl ? { origin: env.APP_URL } : undefined,
            watch: {
                ignored: ['**/vendor/**', '**/.agents/**', '**/.claude/**', '**/.cursor/**', '**/.junie/**'],
                usePolling: env.VITE_USE_POLLING === 'true',
            },
        },
        preview: {
            port: devPort,
        },
        ssr: isSsrBuild ? { noExternal: true } : undefined,
    }
})
