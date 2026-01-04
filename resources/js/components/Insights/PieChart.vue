<script setup lang="ts">
import { computed } from 'vue';
import { VisSingleContainer, VisDonut } from '@unovis/vue';

interface DataPoint {
    label: string;
    value: number;
    color?: string;
}

interface Props {
    data: DataPoint[];
    height?: number;
}

const props = withDefaults(defineProps<Props>(), {
    height: 300,
});

const chartData = computed(() => props.data);

const colors = [
    'hsl(var(--chart-1))',
    'hsl(var(--chart-2))',
    'hsl(var(--chart-3))',
    'hsl(var(--chart-4))',
    'hsl(var(--chart-5))',
];

const getColor = (index: number) => colors[index % colors.length];
</script>

<template>
    <div class="w-full">
        <VisSingleContainer :data="chartData" :height="height">
            <VisDonut
                :value="(d: DataPoint) => d.value"
                :arc-width="60"
                :color="(d: DataPoint, i: number) => d.color || getColor(i)"
            />
        </VisSingleContainer>
        <div class="mt-4 space-y-2">
            <div
                v-for="(item, index) in data"
                :key="item.label"
                class="flex items-center justify-between text-sm"
            >
                <div class="flex items-center gap-2">
                    <div
                        class="h-3 w-3 rounded-full"
                        :style="{ backgroundColor: item.color || getColor(index) }"
                    />
                    <span class="text-muted-foreground">{{ item.label }}</span>
                </div>
                <span class="font-medium">{{ item.value.toLocaleString() }}</span>
            </div>
        </div>
    </div>
</template>

