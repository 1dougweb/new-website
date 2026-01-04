<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { home } from '@/routes';

const navItems = [
    { href: '/', label: 'Home' },
    { href: '/servicos/wordpress', label: 'WordPress' },
    { href: '/servicos/laravel', label: 'Laravel' },
    { href: '/servicos/vuejs', label: 'Vue.js' },
    { href: '/servicos/nuxtjs', label: 'Nuxt.js' },
    { href: '/servicos/blogs', label: 'Blogs' },
    { href: '/servicos/lojas-virtuais', label: 'E-commerce' },
    { href: '/blog', label: 'Blog' },
];
</script>

<template>
    <nav class="border-b bg-white dark:bg-neutral-950">
        <div class="container mx-auto flex items-center justify-between px-4 py-4">
            <Link :href="home()" class="text-xl font-bold text-neutral-900 dark:text-neutral-100">
                Agência Web
            </Link>

            <div class="hidden items-center gap-6 md:flex">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    class="text-sm font-medium text-neutral-600 transition-colors hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-100"
                >
                    {{ item.label }}
                </Link>
            </div>

            <Button size="sm" variant="outline">
                Contato
            </Button>
        </div>
    </nav>
</template>



