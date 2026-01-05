<script setup lang="ts">
import { computed } from 'vue';
import AreaChart from './AreaChart.vue';
import PieChart from './PieChart.vue';
import BarChart from './BarChart.vue';

interface DailyData {
    date: string;
    count: number;
}

interface PlatformData {
    platform: string;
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
    byPlatform: PlatformData[];
    popularPosts: PopularPost[];
}

const props = defineProps<Props>();

const dailyChartData = computed(() => 
    props.daily.map(d => ({
        date: d.date,
        value: d.count,
    }))
);

const platformChartData = computed(() => 
    props.byPlatform.map(p => ({
        label: p.platform.charAt(0).toUpperCase() + p.platform.slice(1).replace('_', ' '),
        value: p.count,
    }))
);

const popularPostsChartData = computed(() => 
    props.popularPosts.map(p => ({
        label: p.title.length > 30 ? p.title.substring(0, 30) + '...' : p.title,
        value: p.count,
    }))
);
</script>

<template>
    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <h3 class="mb-4 text-sm font-semibold">Compartilhamentos por Dia</h3>
                <AreaChart v-if="dailyChartData.length > 0" :data="dailyChartData" color="hsl(var(--chart-2))" />
                <div v-else class="flex h-[300px] items-center justify-center text-sm text-neutral-500">
                    Nenhum dado disponível
                </div>
            </div>
            <div>
                <h3 class="mb-4 text-sm font-semibold">Por Plataforma</h3>
                <PieChart v-if="platformChartData.length > 0" :data="platformChartData" />
                <div v-else class="flex h-[300px] items-center justify-center text-sm text-neutral-500">
                    Nenhum dado disponível
                </div>
            </div>
        </div>
        
        <div v-if="popularPostsChartData.length > 0">
            <h3 class="mb-4 text-sm font-semibold">Posts Mais Compartilhados</h3>
            <BarChart :data="popularPostsChartData" />
        </div>
    </div>
</template>

