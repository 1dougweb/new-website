<script setup lang="ts">
import { computed } from 'vue';
import PieChart from './PieChart.vue';

interface Props {
    data: Array<{ source: string; count: number }>;
}

const props = defineProps<Props>();

const chartData = computed(() => 
    props.data.map((item) => ({
        label: item.source,
        value: item.count,
    }))
);
</script>

<template>
    <PieChart :data="chartData" />
</template>

