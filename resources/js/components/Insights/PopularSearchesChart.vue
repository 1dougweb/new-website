<script setup lang="ts">
import { computed } from 'vue';
import BarChart from './BarChart.vue';

interface Props {
    data: Array<{ query: string; count: number }>;
}

const props = defineProps<Props>();

const chartData = computed(() => 
    props.data.slice(0, 10).map(item => ({
        label: item.query.length > 25 ? item.query.substring(0, 25) + '...' : item.query,
        value: item.count,
    }))
);
</script>

<template>
    <div class="w-full">
        <BarChart :data="chartData" color="hsl(var(--chart-4))" :height="250" />
        <div v-if="data.length === 0" class="text-center py-8 text-neutral-500 dark:text-neutral-400">
            Nenhuma pesquisa disponível
        </div>
    </div>
</template>

