<script setup lang="ts">
import { computed, ref } from 'vue';
import { VisXYContainer, VisArea, VisAxis, VisTooltip, VisCrosshair } from '@unovis/vue';

interface DataPoint {
    date: string;
    value: number;
}

interface Props {
    data: DataPoint[];
    color?: string;
    height?: number;
}

const props = withDefaults(defineProps<Props>(), {
    color: 'hsl(var(--chart-1))',
    height: 300,
});

const chartData = computed(() => {
    if (!props.data || props.data.length === 0) {
        return [];
    }
    
    return props.data
        .filter(d => d.date && d.value !== undefined)
        .map(d => {
            const date = new Date(d.date);
            return {
                x: isNaN(date.getTime()) ? 0 : date.getTime(),
                y: d.value || 0,
            };
        });
});

const tooltipTemplate = (d: any) => {
    if (!d || d.x === undefined || d.y === undefined) {
        return '';
    }
    
    try {
        const date = new Date(d.x);
        if (isNaN(date.getTime())) {
            return '';
        }
        
        return `
            <div class="rounded-lg border bg-background p-2 shadow-sm">
                <div class="grid gap-2">
                    <div class="flex flex-col">
                        <span class="text-[0.70rem] uppercase text-muted-foreground">
                            ${date.toLocaleDateString('pt-BR', { day: '2-digit', month: 'short', year: 'numeric' })}
                        </span>
                        <span class="font-bold text-muted-foreground">
                            ${(d.y || 0).toLocaleString()}
                        </span>
                    </div>
                </div>
            </div>
        `;
    } catch (error) {
        return '';
    }
};

const xAccessor = (d: any) => d.x;
const yAccessor = (d: any) => d.y;
</script>

<template>
    <div class="w-full">
        <div v-if="chartData.length === 0" class="flex h-[300px] items-center justify-center text-sm text-neutral-500">
            Nenhum dado disponível
        </div>
        <VisXYContainer v-else :height="height" :data="chartData">
            <VisArea
                :x="xAccessor"
                :y="yAccessor"
                :color="color"
                :opacity="0.2"
            />
            <VisArea
                :x="xAccessor"
                :y="yAccessor"
                :color="color"
                :opacity="1"
                :stroke-width="2"
            />
            <VisAxis 
                type="x" 
                :tick-format="(d: number) => {
                    try {
                        const date = new Date(d);
                        return isNaN(date.getTime()) ? '' : date.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' });
                    } catch {
                        return '';
                    }
                }" 
            />
            <VisAxis type="y" />
            <VisCrosshair :template="tooltipTemplate" />
            <VisTooltip :template="tooltipTemplate" />
        </VisXYContainer>
    </div>
</template>

