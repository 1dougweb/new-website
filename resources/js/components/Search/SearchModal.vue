<script setup lang="ts">
import { computed, watch, nextTick, ref } from 'vue';
import { Dialog, DialogContent, DialogTitle, DialogDescription } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { useSearch } from '@/composables/useSearch';
import { Search, Clock, TrendingUp, Loader2 } from 'lucide-vue-next';

const {
    isOpen,
    query,
    results,
    suggestions,
    isLoading,
    selectedIndex,
    hasResults,
    hasSuggestions,
    showSuggestions,
    close,
    performSearch,
    selectResult,
    selectSuggestion,
} = useSearch();

const inputRef = ref<InstanceType<typeof Input> | null>(null);

watch(isOpen, async (open) => {
    if (open) {
        await nextTick();
        // Usar o método focus exposto pelo componente Input
        if (inputRef.value && typeof inputRef.value.focus === 'function') {
            inputRef.value.focus();
        }
    }
});

watch(query, (newQuery) => {
    performSearch(newQuery);
});

const allSuggestions = computed(() => [
    ...suggestions.value.popular.map((s) => ({ text: s, type: 'popular' as const })),
    ...suggestions.value.recent.map((s) => ({ text: s, type: 'recent' as const })),
]);

const getItemClass = (index: number) => {
    return computed(() => {
        const baseClass = 'flex items-center gap-3 px-4 py-3 cursor-pointer transition-colors rounded-lg';
        const selectedClass = selectedIndex.value === index
            ? 'bg-neutral-100 dark:bg-neutral-800'
            : 'hover:bg-neutral-50 dark:hover:bg-neutral-900';
        return `${baseClass} ${selectedClass}`;
    });
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="(val) => !val && close()">
        <DialogContent
            :show-close-button="false"
            class="max-w-2xl p-0 overflow-hidden"
        >
            <DialogTitle class="sr-only">Buscar</DialogTitle>
            <DialogDescription class="sr-only">
                Busque por páginas, serviços e conteúdo do site
            </DialogDescription>
            <div class="flex flex-col">
                <!-- Search Input -->
                <div class="flex items-center gap-3 px-4 py-3 border-b border-neutral-200 dark:border-neutral-800">
                    <Search class="h-5 w-5 text-neutral-400 shrink-0" />
                    <Input
                        ref="inputRef"
                        v-model="query"
                        type="text"
                        placeholder="Buscar páginas, serviços..."
                        class="border-0 focus-visible:ring-0 focus-visible:ring-offset-0 bg-transparent text-base"
                        @keydown.enter="
                            if (selectedIndex >= 0 && hasResults) {
                                selectResult(results[selectedIndex]);
                            } else if (selectedIndex >= 0 && showSuggestions) {
                                selectSuggestion(allSuggestions[selectedIndex].text);
                            }
                        "
                    />
                    <kbd
                        v-if="!query"
                        class="pointer-events-none hidden h-5 select-none items-center gap-1 rounded border bg-neutral-100 px-1.5 font-mono text-[10px] font-medium text-neutral-500 opacity-100 sm:flex dark:bg-neutral-800 dark:text-neutral-400"
                    >
                        <span class="text-xs">⌘</span>K
                    </kbd>
                    <Loader2
                        v-if="isLoading"
                        class="h-4 w-4 animate-spin text-neutral-400 shrink-0"
                    />
                </div>

                <!-- Results / Suggestions -->
                <div class="max-h-[400px] overflow-y-auto">
                    <!-- Loading State -->
                    <div
                        v-if="isLoading && query"
                        class="flex items-center justify-center py-12"
                    >
                        <Loader2 class="h-6 w-6 animate-spin text-neutral-400" />
                    </div>

                    <!-- Search Results -->
                    <div v-else-if="hasResults && query" class="p-2">
                        <div
                            v-for="(result, index) in results"
                            :key="result.url"
                            :class="getItemClass(index).value"
                            @click="selectResult(result)"
                        >
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-neutral-900 dark:text-neutral-100">
                                    {{ result.title }}
                                </div>
                                <div class="text-sm text-neutral-500 dark:text-neutral-400 truncate">
                                    {{ result.description }}
                                </div>
                            </div>
                            <kbd
                                class="pointer-events-none hidden h-5 select-none items-center gap-1 rounded border bg-neutral-100 px-1.5 font-mono text-[10px] font-medium text-neutral-500 opacity-100 sm:flex dark:bg-neutral-800 dark:text-neutral-400"
                            >
                                ↵
                            </kbd>
                        </div>
                    </div>

                    <!-- No Results -->
                    <div
                        v-else-if="query && !isLoading && !hasResults"
                        class="flex flex-col items-center justify-center py-12 px-4"
                    >
                        <Search class="h-12 w-12 text-neutral-300 dark:text-neutral-700 mb-4" />
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">
                            Nenhum resultado encontrado para "{{ query }}"
                        </p>
                    </div>

                    <!-- Suggestions -->
                    <div v-else-if="showSuggestions" class="p-2">
                        <!-- Popular Searches -->
                        <div v-if="suggestions.popular.length > 0" class="mb-4">
                            <div class="px-4 py-2 text-xs font-semibold text-neutral-500 dark:text-neutral-400 uppercase tracking-wider">
                                Populares
                            </div>
                            <div
                                v-for="(suggestion, index) in suggestions.popular"
                                :key="`popular-${index}`"
                                :class="getItemClass(index).value"
                                @click="selectSuggestion(suggestion)"
                            >
                                <TrendingUp class="h-4 w-4 text-neutral-400 shrink-0" />
                                <span class="flex-1 text-neutral-700 dark:text-neutral-300">
                                    {{ suggestion }}
                                </span>
                            </div>
                        </div>

                        <!-- Recent Searches -->
                        <div v-if="suggestions.recent.length > 0">
                            <div class="px-4 py-2 text-xs font-semibold text-neutral-500 dark:text-neutral-400 uppercase tracking-wider">
                                Recentes
                            </div>
                            <div
                                v-for="(suggestion, index) in suggestions.recent"
                                :key="`recent-${index}`"
                                :class="getItemClass(suggestions.popular.length + index).value"
                                @click="selectSuggestion(suggestion)"
                            >
                                <Clock class="h-4 w-4 text-neutral-400 shrink-0" />
                                <span class="flex-1 text-neutral-700 dark:text-neutral-300">
                                    {{ suggestion }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-else
                        class="flex flex-col items-center justify-center py-12 px-4"
                    >
                        <Search class="h-12 w-12 text-neutral-300 dark:text-neutral-700 mb-4" />
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">
                            Digite para buscar ou pressione <kbd class="px-1.5 py-0.5 rounded border bg-neutral-100 dark:bg-neutral-800 text-xs">⌘K</kbd>
                        </p>
                    </div>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>

