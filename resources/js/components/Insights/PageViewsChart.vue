<script setup lang="ts">
import { computed } from 'vue';
import AreaChart from './AreaChart.vue';

interface Props {
    data: Array<{ date: string; count: number }>;
}

const props = defineProps<Props>();

const chartData = computed(() => 
    props.data.map(d => ({
        date: d.date,
        value: d.count,
    }))
);
</script>

<template>
    <AreaChart :data="chartData" color="hsl(var(--chart-2))" />
</template>

