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

const chartData = computed(() => 
    props.data.map(d => ({
        x: new Date(d.date).getTime(),
        y: d.value,
    }))
);

const tooltipTemplate = (d: any) => {
    const date = new Date(d.x);
    return `
        <div class="rounded-lg border bg-background p-2 shadow-sm">
            <div class="grid gap-2">
                <div class="flex flex-col">
                    <span class="text-[0.70rem] uppercase text-muted-foreground">
                        ${date.toLocaleDateString('pt-BR', { day: '2-digit', month: 'short', year: 'numeric' })}
                    </span>
                    <span class="font-bold text-muted-foreground">
                        ${d.y.toLocaleString()}
                    </span>
                </div>
            </div>
        </div>
    `;
};

const xAccessor = (d: any) => d.x;
const yAccessor = (d: any) => d.y;
</script>

<template>
    <div class="w-full">
        <VisXYContainer :height="height" :data="chartData">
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
                :tick-format="(d: number) => new Date(d).toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' })" 
            />
            <VisAxis type="y" />
            <VisCrosshair :template="tooltipTemplate" />
            <VisTooltip :template="tooltipTemplate" />
        </VisXYContainer>
    </div>
</template>

