<script setup lang="ts">
import { ref } from 'vue';
import { useMouseDots } from '@/composables/useMouseDots';

const containerRef = ref<HTMLElement | null>(null);
const { dots } = useMouseDots(containerRef, 80, 150);
</script>

<template>
    <div
        ref="containerRef"
        class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
    >
        <svg class="absolute inset-0 h-full w-full">
            <g>
                <circle
                    v-for="(dot, index) in dots"
                    :key="index"
                    :cx="dot.x"
                    :cy="dot.y"
                    :r="dot.size"
                    :opacity="dot.opacity"
                    class="fill-neutral-400 dark:fill-neutral-300"
                />
            </g>
        </svg>
    </div>
</template>
