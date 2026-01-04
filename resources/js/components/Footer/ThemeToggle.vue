<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';
import { Monitor, Moon, Sun } from 'lucide-vue-next';

const { appearance, updateAppearance } = useAppearance();

const themes = [
    { value: 'light' as const, Icon: Sun },
    { value: 'dark' as const, Icon: Moon },
    { value: 'system' as const, Icon: Monitor },
] as const;
</script>

<template>
    <div class="inline-flex gap-1 rounded-full bg-neutral-800/50 p-1 border border-neutral-700/50">
        <button
            v-for="{ value, Icon } in themes"
            :key="value"
            @click="updateAppearance(value)"
            :class="[
                'flex items-center justify-center rounded-full p-2 transition-all cursor-pointer',
                appearance === value
                    ? 'bg-neutral-700 text-neutral-100 shadow-sm'
                    : 'text-neutral-400 hover:bg-neutral-700/50 hover:text-neutral-200',
            ]"
            :aria-label="value === 'light' ? 'Tema claro' : value === 'dark' ? 'Tema escuro' : 'Tema do sistema'"
        >
            <component :is="Icon" class="h-4 w-4" />
        </button>
    </div>
</template>

