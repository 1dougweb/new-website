<script setup lang="ts">
import { computed } from 'vue';
import { VisXYContainer, VisGroupedBar, VisAxis, VisTooltip, VisCrosshair } from '@unovis/vue';

interface DataPoint {
    label: string;
    value: number;
}

interface Props {
    data: DataPoint[];
    color?: string;
    height?: number;
}

const props = withDefaults(defineProps<Props>(), {
    color: 'hsl(var(--chart-2))',
    height: 300,
});

const chartData = computed(() => props.data);

const tooltipTemplate = (d: any) => {
    return `
        <div class="rounded-lg border bg-background p-2 shadow-sm">
            <div class="grid gap-2">
                <div class="flex flex-col">
                    <span class="text-[0.70rem] uppercase text-muted-foreground">
                        ${d.label || d.x}
                    </span>
                    <span class="font-bold text-muted-foreground">
                        ${(d.value || d.y || 0).toLocaleString()}
                    </span>
                </div>
            </div>
        </div>
    `;
};

const xAccessor = (d: DataPoint) => d.label;
const yAccessor = (d: DataPoint) => d.value;
</script>

<template>
    <div class="w-full">
        <VisXYContainer :height="height" :data="chartData">
            <VisGroupedBar
                :x="xAccessor"
                :y="yAccessor"
            />
            <VisAxis type="x" />
            <VisAxis type="y" />
            <VisCrosshair :template="tooltipTemplate" />
            <VisTooltip :template="tooltipTemplate" />
        </VisXYContainer>
    </div>
</template>
