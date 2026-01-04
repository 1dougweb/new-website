<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PublicHeader from '@/components/Header/PublicHeader.vue';
import PublicFooter from '@/components/Footer/PublicFooter.vue';
</script>

<template>
    <Head title="Contato" />
    <div class="min-h-screen flex flex-col">
        <PublicHeader />
        <main class="flex-1 container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl font-bold mb-6 text-neutral-900 dark:text-neutral-100">
                    Contato
                </h1>
                <p class="text-lg text-neutral-600 dark:text-neutral-400">
                    Conteúdo da página de contato será adicionado aqui.
                </p>
            </div>
        </main>
        <PublicFooter />
    </div>
</template>


