<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Table, TableHeader, TableBody, TableRow, TableCell } from '@/components/ui/table';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Badge } from '@/components/ui/badge';
import { Skeleton } from '@/components/ui/skeleton';
import type { TableColumn, TableAction, PaginationMeta, PaginationLinks } from '@/types/table';
import { ArrowUpDown, ChevronLeft, ChevronRight, MoreHorizontal } from 'lucide-vue-next';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

interface Props {
    data: any[];
    columns: TableColumn[];
    actions?: TableAction[];
    selectable?: boolean;
    pagination?: PaginationMeta;
    links?: any[]; // Laravel pagination links array
    loading?: boolean;
    emptyMessage?: string;
}

const props = withDefaults(defineProps<Props>(), {
    selectable: false,
    loading: false,
    emptyMessage: 'Nenhum registro encontrado.',
    actions: () => [],
});

const emit = defineEmits<{
    'update:selected': [ids: any[]];
}>();

const selectedRows = ref<Set<any>>(new Set());
const sortColumn = ref<string | null>(null);
const sortDirection = ref<'asc' | 'desc'>('asc');

const sortedData = computed(() => {
    if (!sortColumn.value) return props.data;

    return [...props.data].sort((a, b) => {
        const aVal = a[sortColumn.value!];
        const bVal = b[sortColumn.value!];

        if (aVal === bVal) return 0;

        const result = aVal < bVal ? -1 : 1;
        return sortDirection.value === 'asc' ? result : -result;
    });
});

const handleSort = (column: TableColumn) => {
    if (!column.sortable) return;

    if (sortColumn.value === column.key) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortColumn.value = column.key;
        sortDirection.value = 'asc';
    }
};

const toggleSelectAll = (checked: boolean) => {
    if (checked) {
        selectedRows.value = new Set(props.data.map((row) => row.id));
    } else {
        selectedRows.value.clear();
    }
    emit('update:selected', Array.from(selectedRows.value));
};

const toggleSelectRow = (row: any, checked: boolean) => {
    if (checked) {
        selectedRows.value.add(row.id);
    } else {
        selectedRows.value.delete(row.id);
    }
    emit('update:selected', Array.from(selectedRows.value));
};

const isAllSelected = computed(() => {
    return props.data.length > 0 && selectedRows.value.size === props.data.length;
});

const isIndeterminate = computed(() => {
    return selectedRows.value.size > 0 && selectedRows.value.size < props.data.length;
};

const handlePageChange = (url: string | null) => {
    if (!url) return;
    router.visit(url, { preserveState: true, preserveScroll: true });
};

const renderCell = (column: TableColumn, row: any) => {
    if (column.render) {
        return column.render(row[column.key], row);
    }
    return row[column.key] ?? '-';
};
</script>

<template>
    <div class="space-y-4">
        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableCell v-if="selectable" class="w-12">
                            <Checkbox
                                :checked="isAllSelected"
                                :indeterminate="isIndeterminate"
                                @update:checked="toggleSelectAll"
                            />
                        </TableCell>
                        <TableCell
                            v-for="column in columns"
                            :key="column.key"
                            :class="column.class"
                        >
                            <div
                                v-if="column.sortable"
                                class="flex items-center gap-2 cursor-pointer hover:text-foreground"
                                @click="handleSort(column)"
                            >
                                {{ column.label }}
                                <ArrowUpDown
                                    class="size-4"
                                    :class="{
                                        'text-primary': sortColumn === column.key,
                                    }"
                                />
                            </div>
                            <span v-else>{{ column.label }}</span>
                        </TableCell>
                        <TableCell v-if="actions && actions.length > 0" class="w-12">
                            Ações
                        </TableCell>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <template v-if="loading">
                        <TableRow v-for="i in 5" :key="i">
                            <TableCell v-for="column in columns" :key="column.key">
                                <Skeleton class="h-4 w-full" />
                            </TableCell>
                        </TableRow>
                    </template>
                    <template v-else-if="sortedData.length === 0">
                        <TableRow>
                            <TableCell :colspan="columns.length + (selectable ? 1 : 0) + (actions?.length ? 1 : 0)" class="h-24 text-center">
                                {{ emptyMessage }}
                            </TableCell>
                        </TableRow>
                    </template>
                    <TableRow
                        v-for="row in sortedData"
                        :key="row.id"
                        :data-state="selectedRows.has(row.id) ? 'selected' : undefined"
                    >
                        <TableCell v-if="selectable">
                            <Checkbox
                                :checked="selectedRows.has(row.id)"
                                @update:checked="(checked) => toggleSelectRow(row, checked)"
                            />
                        </TableCell>
                        <TableCell
                            v-for="column in columns"
                            :key="column.key"
                            :class="column.class"
                        >
                            <component :is="() => renderCell(column, row)" />
                        </TableCell>
                        <TableCell v-if="actions && actions.length > 0">
                            <DropdownMenu v-if="actions.length > 1">
                                <DropdownMenuTrigger as-child>
                                    <Button variant="ghost" size="icon">
                                        <MoreHorizontal class="size-4" />
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent align="end">
                                    <DropdownMenuItem
                                        v-for="action in actions.filter((a) => !a.show || a.show(row))"
                                        :key="action.label"
                                        @click="action.onClick(row)"
                                    >
                                        <component
                                            v-if="action.icon"
                                            :is="action.icon"
                                            class="mr-2 size-4"
                                        />
                                        {{ action.label }}
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                            <Button
                                v-else-if="actions.length === 1"
                                :variant="actions[0].variant || 'ghost'"
                                size="sm"
                                @click="actions[0].onClick(row)"
                            >
                                <component
                                    v-if="actions[0].icon"
                                    :is="actions[0].icon"
                                    class="mr-2 size-4"
                                />
                                {{ actions[0].label }}
                            </Button>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <!-- Pagination -->
        <div
            v-if="pagination && pagination.last_page > 1"
            class="flex items-center justify-between border-t p-4"
        >
            <div class="text-sm text-muted-foreground">
                Mostrando {{ pagination.from || 0 }} até {{ pagination.to || 0 }} de
                {{ pagination.total }} resultados
            </div>
            <div class="flex items-center gap-2">
                <template v-for="link in links" :key="link.label">
                    <Button
                        v-if="link.url"
                        variant="outline"
                        size="sm"
                        :class="{
                            'bg-primary text-primary-foreground': link.active,
                        }"
                        @click="handlePageChange(link.url)"
                        v-html="link.label"
                    />
                    <span
                        v-else
                        class="px-3 py-1 text-sm text-muted-foreground"
                        v-html="link.label"
                    />
                </template>
            </div>
        </div>
    </div>
</template>

