<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import CircuitBoard from '@/components/Circuit/CircuitBoard.vue';
</script>

<template>
    <Head title="Circuit Development - Agência de Desenvolvimento Web" />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <div class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-6xl">
                <h1 class="mb-8 text-center text-4xl font-bold text-neutral-900 dark:text-neutral-100">
                    Circuit Board Development
                </h1>

                <!-- Circuit Board Component -->
                <div class="flex items-center justify-center">
                    <CircuitBoard />
                </div>
            </div>
        </div>
    </div>
</template>



