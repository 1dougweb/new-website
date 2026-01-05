<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Search, Eye, MousePointerClick, Users, Calendar } from 'lucide-vue-next';
import SearchChart from '@/components/Insights/SearchChart.vue';
import PageViewsChart from '@/components/Insights/PageViewsChart.vue';
import ReferrersChart from '@/components/Insights/ReferrersChart.vue';
import ClicksChart from '@/components/Insights/ClicksChart.vue';
import PopularSearchesChart from '@/components/Insights/PopularSearchesChart.vue';
import PopularPagesChart from '@/components/Insights/PopularPagesChart.vue';
import ShareStatsChart from '@/components/Insights/ShareStatsChart.vue';
import LinkCopyStatsChart from '@/components/Insights/LinkCopyStatsChart.vue';
import MetricsCards from '@/components/Insights/MetricsCards.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Insights',
        href: '/admin/insights',
    },
];

const days = ref(30);
const isLoading = ref(true);
const stats = ref<any>(null);

const fetchStats = async () => {
    isLoading.value = true;
    try {
        const response = await fetch(`/admin/insights/stats?days=${days.value}`);
        const data = await response.json();
        stats.value = data;
    } catch (error) {
        console.error('Error fetching stats:', error);
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => {
    fetchStats();
});

const periodOptions = [
    { label: '7 dias', value: 7 },
    { label: '30 dias', value: 30 },
    { label: '90 dias', value: 90 },
];
</script>

<template>
    <Head title="Insights - Analytics" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Insights</h1>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                        Análise de pesquisas, visitas e cliques
                    </p>
                </div>
                
                <div class="flex items-center gap-2">
                    <Button
                        v-for="option in periodOptions"
                        :key="option.value"
                        :variant="days === option.value ? 'default' : 'outline'"
                        size="sm"
                        @click="days = option.value; fetchStats()"
                    >
                        {{ option.label }}
                    </Button>
                </div>
            </div>

            <!-- Metrics Cards -->
            <MetricsCards v-if="stats" :overview="stats.overview" :is-loading="isLoading" />

            <!-- Charts Grid -->
            <div v-if="stats && !isLoading" class="grid gap-4 md:grid-cols-2">
                <!-- Time Series Charts -->
                <Card>
                    <CardHeader>
                        <CardTitle>Pesquisas ao Longo do Tempo</CardTitle>
                        <CardDescription>Número de pesquisas realizadas por dia</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <SearchChart :data="stats.searchStats.daily" />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Visualizações de Página</CardTitle>
                        <CardDescription>Número de páginas visualizadas por dia</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <PageViewsChart :data="stats.pageViewStats.daily" />
                    </CardContent>
                </Card>

                <!-- Distribution Charts -->
                <Card>
                    <CardHeader>
                        <CardTitle>Origem do Tráfego</CardTitle>
                        <CardDescription>De onde vêm os visitantes</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ReferrersChart :data="stats.referrerStats" />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Pesquisas Mais Populares</CardTitle>
                        <CardDescription>Top 10 pesquisas realizadas</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <PopularSearchesChart :data="stats.searchStats.popular" />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Páginas Mais Visitadas</CardTitle>
                        <CardDescription>Top 10 páginas com mais visualizações</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <PopularPagesChart :data="stats.pageViewStats.popular" />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Cliques por Página</CardTitle>
                        <CardDescription>Páginas com mais interações</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ClicksChart :data="stats.clickStats" />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Compartilhamentos</CardTitle>
                        <CardDescription>Estatísticas de compartilhamento de posts</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ShareStatsChart
                            v-if="stats && !isLoading"
                            :daily="stats.shareStats?.daily || []"
                            :by-platform="stats.shareStats?.byPlatform || []"
                            :popular-posts="stats.shareStats?.popularPosts || []"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-sm text-neutral-500">
                            {{ isLoading ? 'Carregando dados...' : 'Nenhum dado disponível' }}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Cópias de Link</CardTitle>
                        <CardDescription>Estatísticas de cópia de links dos posts</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <LinkCopyStatsChart
                            v-if="stats && !isLoading"
                            :daily="stats.linkCopyStats?.daily || []"
                            :popular-posts="stats.linkCopyStats?.popularPosts || []"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-sm text-neutral-500">
                            {{ isLoading ? 'Carregando dados...' : 'Nenhum dado disponível' }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Loading State -->
            <div v-if="isLoading" class="flex items-center justify-center py-12">
                <div class="text-center">
                    <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-current border-r-transparent"></div>
                    <p class="mt-4 text-sm text-neutral-600 dark:text-neutral-400">Carregando dados...</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

