import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';

interface SearchResult {
    title: string;
    url: string;
    description: string;
    score?: number;
}

interface SearchSuggestions {
    popular: string[];
    recent: string[];
}

// Singleton state - compartilhado entre todas as instâncias
const isOpen = ref(false);
const query = ref('');
const results = ref<SearchResult[]>([]);
const suggestions = ref<SearchSuggestions>({ popular: [], recent: [] });
const isLoading = ref(false);
const selectedIndex = ref(-1);

// Flag para controlar se os event listeners já foram adicionados
let listenersInitialized = false;

export function useSearch() {

    const hasResults = computed(() => results.value.length > 0);
    const hasSuggestions = computed(() => 
        suggestions.value.popular.length > 0 || suggestions.value.recent.length > 0
    );
    const showSuggestions = computed(() => !query.value && hasSuggestions.value);

    const performSearch = useDebounceFn(async (searchQuery: string) => {
        if (!searchQuery.trim()) {
            results.value = [];
            await fetchSuggestions();
            return;
        }

        isLoading.value = true;
        try {
            const response = await fetch('/api/search', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify({ query: searchQuery }),
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            results.value = data.results || [];
            suggestions.value = data.suggestions || { popular: [], recent: [] };
        } catch (error) {
            console.error('Search error:', error);
            results.value = [];
            suggestions.value = { popular: [], recent: [] };
        } finally {
            isLoading.value = false;
        }
    }, 300);

    const fetchSuggestions = async () => {
        try {
            const response = await fetch('/api/search', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify({ query: '' }),
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            suggestions.value = data.suggestions || { popular: [], recent: [] };
        } catch (error) {
            console.error('Suggestions error:', error);
            suggestions.value = { popular: [], recent: [] };
        }
    };

    const open = () => {
        isOpen.value = true;
        fetchSuggestions();
    };

    const close = () => {
        isOpen.value = false;
        query.value = '';
        results.value = [];
        selectedIndex.value = -1;
    };

    const handleKeyDown = (event: KeyboardEvent) => {
        if ((event.metaKey || event.ctrlKey) && event.key === 'k') {
            event.preventDefault();
            if (isOpen.value) {
                close();
            } else {
                open();
            }
        }

        if (!isOpen.value) return;

        if (event.key === 'Escape') {
            close();
        } else if (event.key === 'ArrowDown') {
            event.preventDefault();
            const maxIndex = showSuggestions.value 
                ? suggestions.value.popular.length + suggestions.value.recent.length - 1
                : results.value.length - 1;
            selectedIndex.value = selectedIndex.value < maxIndex ? selectedIndex.value + 1 : 0;
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            const maxIndex = showSuggestions.value 
                ? suggestions.value.popular.length + suggestions.value.recent.length - 1
                : results.value.length - 1;
            selectedIndex.value = selectedIndex.value > 0 ? selectedIndex.value - 1 : maxIndex;
        } else if (event.key === 'Enter' && selectedIndex.value >= 0) {
            event.preventDefault();
            if (showSuggestions.value) {
                const allSuggestions = [...suggestions.value.popular, ...suggestions.value.recent];
                query.value = allSuggestions[selectedIndex.value];
                performSearch(query.value);
            } else if (results.value[selectedIndex.value]) {
                selectResult(results.value[selectedIndex.value]);
            }
        }
    };

    const selectResult = async (result: SearchResult) => {
        // Log the click
        try {
            await fetch('/api/search/log', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify({
                    query: query.value,
                    result_url: result.url,
                    result_title: result.title,
                }),
            });
        } catch (error) {
            console.error('Error logging search click:', error);
        }

        close();
        router.visit(result.url);
    };

    const selectSuggestion = (suggestion: string) => {
        query.value = suggestion;
        performSearch(suggestion);
    };

    // Inicializar listeners apenas uma vez
    if (!listenersInitialized) {
        window.addEventListener('keydown', handleKeyDown);
        listenersInitialized = true;
    }

    return {
        isOpen,
        query,
        results,
        suggestions,
        isLoading,
        selectedIndex,
        hasResults,
        hasSuggestions,
        showSuggestions,
        open,
        close,
        performSearch,
        selectResult,
        selectSuggestion,
    };
}

