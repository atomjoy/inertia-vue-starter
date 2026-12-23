# Inertia in Laravel 13 (Vue 3)

Configuring Laravel Inertia using Wayfinder (no shadcn, optional ts, panel sidebar dark mode,
auth, profile, roles, 2fa email code, upload avatar).

## Download and run

```sh
composer update
npm install
npm run build
php artisan serve

# Superadmnin account: admin@example.com with password: password123
php artisan migrate:fresh --seed
```

## Admin Panel

<img src="screenshots/dark.png" width="100%">

<img src="screenshots/light.png" width="100%">

<img src="screenshots/register.png" width="100%">

<img src="screenshots/register-dark.png" width="100%">

<img src="screenshots/profile.png" width="100%">

---

# How to without Starter Kit (tutorial)

JS installation without shadcn you can optionally add TS (see below https://github.com/atomjoy/inertia-vue-starter#change-to-typescript-optional).

```sh
composer create-project laravel/laravel nazwa-projektu
cd nazwa-projektu
composer require inertiajs/inertia-laravel
php artisan inertia:middleware
npm install @inertiajs/vue3 vue @vitejs/plugin-vue
npm install -D @inertiajs/vite
```

### resources/js/app.js

```js
import '../css/app.css'
import { createInertiaApp } from '@inertiajs/vue3'

const appName = import.meta.env.VITE_APP_NAME || 'Laravel'

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => {
        // app.use(i18n)

        app.directive('focus', {
            mounted: (el, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus()
                }
            },
        })
    },
    progress: {
        color: '#ff2255',
    },
})
```

### bootstrap/app.php

```php
// Fragment sekcji withMiddleware w bootstrap/app.php:
->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        \App\Http\Middleware\HandleInertiaRequests::class,
    ]);
})
```

### app/Http/Middleware/HandleInertiaRequests.php

```php
public function share(Request $request): array
{
    return [
        ...parent::share($request),
        'name' => config('app.name'),
        'auth' => [
            'user' => $request->user(),
            // 'user' => $request->user() ? new InertiaUserResource($request->user()) : null,
        ],
        'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        'flash' => [
            'message' => fn () => $request->session()->get('message'),
            'warning' => fn() => $request->session()->get('warning'),
            'error'   => fn() => $request->session()->get('error'),
            'success' => fn() => $request->session()->get('success'),
        ],
        // ...Page::shareMenuLinks(),
    ];
}

// Seo autoload
public function handle(Request $request, Closure $next): Response
{
    if (! $request->is('admin*')) {
        // Fetch SEO data from the database
        $seo = Seo::forRequest($request);

        // Share $seo with app.blade.php
        View::share('seo', $seo);

        // Share $page.props.seo with Vue
        Inertia::share('seo', [
            'title' => $seo?->title ?? __('Welcome'),
            'description' => $seo?->description ?? null,
        ]);
    } else {
        Inertia::share('seo', [
            'title' => __('Admin Panel'),
            'description' => null,
        ]);
    }

    return parent::handle($request, $next);
}
```

### resources/views/app.blade.php

```php
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js', "resources/js/pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
```

### vite.config.js

```js
import { defineConfig } from 'vite'
import { bunny } from 'laravel-vite-plugin/fonts'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'
import vue from '@vitejs/plugin-vue'
import inertia from '@inertiajs/vite'

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        inertia(),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': new URL('./resources/js', import.meta.url).pathname,
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
})
```

### routes/web.php

```php
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home'));

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'title' => 'Panel główny',
        'usersCount' => 42,
    ]);
});
```

### resources/js/pages/Home.vue

```vue
<template>
    <h1>Vue Inertia Works</h1>
    <p>{{ $page.props }}</p>
</template>
```

### resources/js/pages/Dashboard.vue

```vue
<script setup>
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
    title: String,
    usersCount: Number,
})

const page = usePage()

const user = computed(() => page.props.auth?.user)
const flashMessage = computed(() => page.props.flash?.message)
</script>

<template>
    <h1>Vue Inertia Works {{ props }}</h1>

    <h2>Inertia Props</h2>
    <p>{{ $page.props }}</p>

    <div v-if="flashMessage" class="alert">
        {{ flashMessage }}
    </div>

    <span v-if="user">Zalogowano jako: {{ user.name }}</span>
</template>
```

---

## Wayfinder

```sh
composer require laravel/wayfinder
npm install -D @laravel/vite-plugin-wayfinder
```

### vite.config.js

```js
import { wayfinder } from '@laravel/vite-plugin-wayfinder';

// Dodaj do tablicy plugins:
wayfinder(),
```

### .gitignore

```gitignore
/resources/js/actions
/resources/js/routes
/resources/js/wayfinder
```

### resources/js/pages/Test.vue

```vue
<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3'
// Import akcji kontrolera (np. PostController)
import { show, store } from '@/actions/App/Http/Controllers/PostController'
// Lub import nazwanej trasy (np. Route::get('/dashboard')->name('dashboard'))
import { dashboard } from '@/routes'

const form = useForm({
    title: '',
})

const submit = () => {
    // Wayfinder automatycznie ustawia metodę POST oraz poprawny adres URL!
    form.submit(store())
}
</script>

<template>
    <Link :href="dashboard()">Dashboard</Link>
    <Link :href="show(1)">Zobacz post #1</Link>

    <form @submit.prevent="submit">
        <input v-model="form.title" type="text" />
        <button type="submit">Zapisz</button>
    </form>
</template>
```

---

## Change to TypeScript (optional)

Zmień rozszerzenia plików na `.ts` (`vite.config.ts`, `resources/js/app.ts` oraz w `resources/views/app.blade.php`).

### Install

```sh
npm install -D typescript vue-tsc
```

### resources/js/app.ts

```ts
import '../css/app.css'
import { createInertiaApp } from '@inertiajs/vue3'
import type { App, DirectiveBinding } from 'vue'

const appName = import.meta.env.VITE_APP_NAME || 'Laravel'

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app: App) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, binding: DirectiveBinding<boolean | undefined>) => {
                if (binding.value !== false) {
                    el.focus()
                }
            },
        })
    },
    progress: {
        color: '#7ee100',
    },
})
```

### resources/js/types/inertia.d.ts

```ts
import '@inertiajs/core'

export interface User {
    id: number
    name: string
    email: string
    avatar?: string
    bio?: string
    website?: string
    email_verified_at: string | null
    created_at: string | null
    [key: string]: unknown
}

declare module '@inertiajs/core' {
    export interface PageProps {
        auth: {
            user: User | null
        }
        flash: {
            message?: string | null
            error?: string | null
        }
    }
}
```

### tsconfig.json

```json
{
    "compilerOptions": {
        "target": "ESNext",
        "module": "ESNext",
        "moduleResolution": "bundler",
        "strict": true,
        "jsx": "preserve",
        "isolatedModules": true,
        "esModuleInterop": true,
        "skipLibCheck": true,
        "noEmit": true,
        "types": ["vite/client"],
        "baseUrl": ".",
        "paths": {
            "@/*": ["resources/js/*"]
        }
    },
    "include": ["resources/js/**/*.ts", "resources/js/**/*.d.ts", "resources/js/**/*.vue"]
}
```

### package.json

```json
"scripts": {
    "dev": "vite",
    "build": "vite build",
    "typecheck": "vue-tsc --noEmit"
}
```

### resources/js/pages/Panel.vue

```vue
<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import ThemeSwitcher from '@/components/ui/theme/ThemeSwitcher.vue'

const page = usePage()
const user = computed(() => page.props.auth.user)
const flashMessage = computed(() => page.props.flash.message)
</script>

<template>
    <h1 class="text-2xl font-semibold my-4">Vue Inertia Works ...</h1>

    <span v-if="user">Zalogowano jako: {{ user.name }}</span>

    <div v-if="flashMessage" class="alert">
        {{ flashMessage }}
    </div>

    <h2 class="text-lg font-semibold my-4">Inertia Props</h2>
    <p>{{ $page.props }}</p>

    <h2 class="text-lg font-semibold my-4">Card title</h2>
    <p class="mt-2">Opis, który w trybie ciemnym zmienia odcień na jaśniejszy szary.</p>

    <h2 class="text-lg font-semibold my-4">Theme</h2>
    <ThemeSwitcher />
</template>
```
