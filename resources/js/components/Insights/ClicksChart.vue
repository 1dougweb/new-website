<script setup lang="ts">
import { computed } from 'vue';
import BarChart from './BarChart.vue';

interface Props {
    data: Array<{ path: string; count: number }>;
}

const props = defineProps<Props>();

const chartData = computed(() => 
    props.data.slice(0, 10).map(item => ({
        label: item.path.length > 30 ? item.path.substring(0, 30) + '...' : item.path,
        value: item.count,
    }))
);
</script>

<template>
    <BarChart :data="chartData" color="hsl(var(--chart-3))" />
</template>

