<script setup lang="ts">
import { computed } from 'vue';
import AreaChart from './AreaChart.vue';
import BarChart from './BarChart.vue';

interface DailyData {
    date: string;
    count: number;
}

interface PopularPost {
    post_id: number;
    title: string;
    slug: string | null;
    count: number;
}

interface Props {
    daily: DailyData[];
    popularPosts: PopularPost[];
}

const props = defineProps<Props>();

const dailyChartData = computed(() => {
    if (!props.daily || !Array.isArray(props.daily) || props.daily.length === 0) {
        return [];
    }
    return props.daily
        .filter(d => d && d.date && d.count !== undefined)
        .map(d => ({
            date: d.date,
            value: d.count || 0,
        }));
});

const popularPostsChartData = computed(() => {
    if (!props.popularPosts || !Array.isArray(props.popularPosts) || props.popularPosts.length === 0) {
        return [];
    }
    return props.popularPosts
        .filter(p => p && p.title)
        .map(p => ({
            label: p.title.length > 30 ? p.title.substring(0, 30) + '...' : p.title,
            value: p.count || 0,
        }));
});
</script>

<template>
    <div class="space-y-6">
        <div>
            <h3 class="mb-4 text-sm font-semibold">Cópias de Link por Dia</h3>
            <AreaChart v-if="dailyChartData.length > 0" :data="dailyChartData" color="hsl(var(--chart-3))" />
            <div v-else class="flex h-[300px] items-center justify-center text-sm text-neutral-500">
                Nenhum dado disponível no período selecionado
            </div>
        </div>
        
        <div v-if="popularPostsChartData.length > 0">
            <h3 class="mb-4 text-sm font-semibold">Posts com Mais Cópias de Link</h3>
            <BarChart :data="popularPostsChartData" />
        </div>
        <div v-else-if="dailyChartData.length === 0" class="text-center text-sm text-neutral-500 py-4">
            Nenhum post teve cópias de link registradas
        </div>
    </div>
</template>

