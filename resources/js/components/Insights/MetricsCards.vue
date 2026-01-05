<script setup lang="ts">
import { computed } from 'vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Search, Eye, MousePointerClick, Users, TrendingUp, TrendingDown, Share2, Link as LinkIcon } from 'lucide-vue-next';

interface Props {
    overview: {
        totalSearches: number;
        totalPageViews: number;
        totalClicks: number;
        uniqueVisitors: number;
        totalShares?: number;
        totalLinkCopies?: number;
        searchChange?: number;
        pageViewChange?: number;
        clickChange?: number;
        visitorChange?: number;
        shareChange?: number;
        linkCopyChange?: number;
        avgPageViewsPerVisitor?: number;
        avgClicksPerVisitor?: number;
    };
    isLoading?: boolean;
}

const props = defineProps<Props>();

const formatChange = (change?: number) => {
    if (change === undefined) return null;
    const isPositive = change >= 0;
    return {
        value: Math.abs(change),
        isPositive,
        icon: isPositive ? TrendingUp : TrendingDown,
    };
};
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                <CardTitle class="text-sm font-medium">Pesquisas</CardTitle>
                <Search class="h-4 w-4 text-neutral-600 dark:text-neutral-400" />
            </CardHeader>
            <CardContent>
                <div class="text-2xl font-bold">{{ overview.totalSearches.toLocaleString() }}</div>
                <div v-if="formatChange(overview.searchChange)" class="flex items-center gap-1 text-xs mt-1">
                    <component 
                        :is="formatChange(overview.searchChange)!.icon" 
                        class="h-3 w-3"
                        :class="formatChange(overview.searchChange)!.isPositive ? 'text-green-600' : 'text-red-600'"
                    />
                    <span :class="formatChange(overview.searchChange)!.isPositive ? 'text-green-600' : 'text-red-600'">
                        {{ formatChange(overview.searchChange)!.value }}%
                    </span>
                    <span class="text-neutral-600 dark:text-neutral-400">vs período anterior</span>
                </div>
                <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">
                    Total de pesquisas realizadas
                </p>
            </CardContent>
        </Card>

        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                <CardTitle class="text-sm font-medium">Visualizações</CardTitle>
                <Eye class="h-4 w-4 text-neutral-600 dark:text-neutral-400" />
            </CardHeader>
            <CardContent>
                <div class="text-2xl font-bold">{{ overview.totalPageViews.toLocaleString() }}</div>
                <div v-if="formatChange(overview.pageViewChange)" class="flex items-center gap-1 text-xs mt-1">
                    <component 
                        :is="formatChange(overview.pageViewChange)!.icon" 
                        class="h-3 w-3"
                        :class="formatChange(overview.pageViewChange)!.isPositive ? 'text-green-600' : 'text-red-600'"
                    />
                    <span :class="formatChange(overview.pageViewChange)!.isPositive ? 'text-green-600' : 'text-red-600'">
                        {{ formatChange(overview.pageViewChange)!.value }}%
                    </span>
                    <span class="text-neutral-600 dark:text-neutral-400">vs período anterior</span>
                </div>
                <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">
                    Total de páginas visualizadas
                </p>
            </CardContent>
        </Card>

        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                <CardTitle class="text-sm font-medium">Cliques</CardTitle>
                <MousePointerClick class="h-4 w-4 text-neutral-600 dark:text-neutral-400" />
            </CardHeader>
            <CardContent>
                <div class="text-2xl font-bold">{{ overview.totalClicks.toLocaleString() }}</div>
                <div v-if="formatChange(overview.clickChange)" class="flex items-center gap-1 text-xs mt-1">
                    <component 
                        :is="formatChange(overview.clickChange)!.icon" 
                        class="h-3 w-3"
                        :class="formatChange(overview.clickChange)!.isPositive ? 'text-green-600' : 'text-red-600'"
                    />
                    <span :class="formatChange(overview.clickChange)!.isPositive ? 'text-green-600' : 'text-red-600'">
                        {{ formatChange(overview.clickChange)!.value }}%
                    </span>
                    <span class="text-neutral-600 dark:text-neutral-400">vs período anterior</span>
                </div>
                <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">
                    Total de cliques registrados
                </p>
            </CardContent>
        </Card>

        <Card>
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                <CardTitle class="text-sm font-medium">Visitantes Únicos</CardTitle>
                <Users class="h-4 w-4 text-neutral-600 dark:text-neutral-400" />
            </CardHeader>
            <CardContent>
                <div class="text-2xl font-bold">{{ overview.uniqueVisitors.toLocaleString() }}</div>
                <div v-if="formatChange(overview.visitorChange)" class="flex items-center gap-1 text-xs mt-1">
                    <component 
                        :is="formatChange(overview.visitorChange)!.icon" 
                        class="h-3 w-3"
                        :class="formatChange(overview.visitorChange)!.isPositive ? 'text-green-600' : 'text-red-600'"
                    />
                    <span :class="formatChange(overview.visitorChange)!.isPositive ? 'text-green-600' : 'text-red-600'">
                        {{ formatChange(overview.visitorChange)!.value }}%
                    </span>
                    <span class="text-neutral-600 dark:text-neutral-400">vs período anterior</span>
                </div>
                <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">
                    Visitantes únicos no período
                </p>
            </CardContent>
        </Card>

        <Card v-if="overview.totalShares !== undefined">
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                <CardTitle class="text-sm font-medium">Compartilhamentos</CardTitle>
                <Share2 class="h-4 w-4 text-neutral-600 dark:text-neutral-400" />
            </CardHeader>
            <CardContent>
                <div class="text-2xl font-bold">{{ overview.totalShares.toLocaleString() }}</div>
                <div v-if="formatChange(overview.shareChange)" class="flex items-center gap-1 text-xs mt-1">
                    <component 
                        :is="formatChange(overview.shareChange)!.icon" 
                        class="h-3 w-3"
                        :class="formatChange(overview.shareChange)!.isPositive ? 'text-green-600' : 'text-red-600'"
                    />
                    <span :class="formatChange(overview.shareChange)!.isPositive ? 'text-green-600' : 'text-red-600'">
                        {{ formatChange(overview.shareChange)!.value }}%
                    </span>
                    <span class="text-neutral-600 dark:text-neutral-400">vs período anterior</span>
                </div>
                <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">
                    Posts compartilhados nas redes sociais
                </p>
            </CardContent>
        </Card>

        <Card v-if="overview.totalLinkCopies !== undefined">
            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                <CardTitle class="text-sm font-medium">Cópias de Link</CardTitle>
                <LinkIcon class="h-4 w-4 text-neutral-600 dark:text-neutral-400" />
            </CardHeader>
            <CardContent>
                <div class="text-2xl font-bold">{{ overview.totalLinkCopies.toLocaleString() }}</div>
                <div v-if="formatChange(overview.linkCopyChange)" class="flex items-center gap-1 text-xs mt-1">
                    <component 
                        :is="formatChange(overview.linkCopyChange)!.icon" 
                        class="h-3 w-3"
                        :class="formatChange(overview.linkCopyChange)!.isPositive ? 'text-green-600' : 'text-red-600'"
                    />
                    <span :class="formatChange(overview.linkCopyChange)!.isPositive ? 'text-green-600' : 'text-red-600'">
                        {{ formatChange(overview.linkCopyChange)!.value }}%
                    </span>
                    <span class="text-neutral-600 dark:text-neutral-400">vs período anterior</span>
                </div>
                <p class="text-xs text-neutral-600 dark:text-neutral-400 mt-1">
                    Links copiados pelos usuários
                </p>
            </CardContent>
        </Card>
    </div>
</template>

