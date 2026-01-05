<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import Chatbot from '@/components/Chatbot/Chatbot.vue';
import PublicHeader from '@/components/Header/PublicHeader.vue';
import PublicFooter from '@/components/Footer/PublicFooter.vue';
import SchemaJsonLd from '@/components/Seo/SchemaJsonLd.vue';
import { Search, Calendar, Clock, User } from 'lucide-vue-next';
import { ref, computed } from 'vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    posts_count: number;
}

interface Tag {
    id: number;
    name: string;
    slug: string;
    posts_count: number;
}

interface Post {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    featured_image: string | null;
    published_at: string;
    reading_time: number | null;
    user: {
        name: string;
    };
    categories: Array<{ name: string; slug: string }>;
    tags: Array<{ name: string; slug: string }>;
}

interface Props {
    posts: {
        data: Post[];
        links: any;
        meta: any;
    };
    categories: Category[];
    tags: Tag[];
    filters: {
        category?: number;
        tag?: number;
        search?: string;
    };
}

const props = withDefaults(defineProps<Props>(), {
    posts: () => ({
        data: [],
        links: [],
        meta: {
            total: 0,
            from: 0,
            to: 0,
        },
    }),
    categories: () => [],
    tags: () => [],
    filters: () => ({}),
});

const searchQuery = ref(props.filters?.search || '');
const selectedCategory = ref(props.filters?.category || null);
const selectedTag = ref(props.filters?.tag || null);

const baseUrl = typeof window !== 'undefined' ? window.location.origin : '';

const schema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'CollectionPage',
    name: 'Blog',
    description: 'Artigos sobre desenvolvimento web, dicas e tutoriais.',
    url: `${baseUrl}/blog`,
    mainEntity: {
        '@type': 'ItemList',
        numberOfItems: props.posts?.meta?.total || 0,
        itemListElement: (props.posts?.data || []).map((post, index) => ({
            '@type': 'ListItem',
            position: index + 1,
            item: {
                '@type': 'BlogPosting',
                headline: post.title,
                description: post.excerpt,
                url: `${baseUrl}/blog/${post.slug}`,
                datePublished: post.published_at,
            },
        })),
    },
}));

const handleSearch = () => {
    router.get('/blog', {
        search: searchQuery.value || undefined,
        category: selectedCategory.value || undefined,
        tag: selectedTag.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const handleCategoryChange = (categoryId: number | null) => {
    selectedCategory.value = categoryId;
    handleSearch();
};

const handleTagChange = (tagId: number | null) => {
    selectedTag.value = tagId;
    handleSearch();
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('pt-BR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <Head title="Blog - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Artigos sobre desenvolvimento web, WordPress, Laravel, Vue.js, Nuxt.js e muito mais."
        />
        <meta property="og:title" content="Blog - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Artigos sobre desenvolvimento web, dicas e tutoriais."
        />
        <meta property="og:type" content="website" />
        <meta property="og:url" :content="`${baseUrl}/blog`" />
        <link rel="canonical" :href="`${baseUrl}/blog`" />
    </Head>

    <SchemaJsonLd :schema="schema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <section class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-7xl">
                <!-- Header -->
                <div class="mb-12 text-center">
                    <h1 class="mb-4 text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                        Blog
                    </h1>
                    <p class="text-xl text-neutral-600 dark:text-neutral-400">
                        Artigos sobre desenvolvimento web, dicas e tutoriais.
                    </p>
                </div>

                <!-- Filters -->
                <Card class="mb-8">
                    <CardHeader>
                        <CardTitle>Filtros</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <!-- Search -->
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" />
                                <Input
                                    v-model="searchQuery"
                                    placeholder="Buscar posts..."
                                    class="pl-10"
                                    @keyup.enter="handleSearch"
                                />
                            </div>

                            <!-- Category Filter -->
                            <div v-if="categories.length > 0">
                                <label class="mb-2 block text-sm font-medium">Categoria</label>
                                <select
                                    v-model="selectedCategory"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    @change="handleCategoryChange(selectedCategory ? Number(selectedCategory) : null)"
                                >
                                    <option :value="null">Todas as categorias</option>
                                    <option
                                        v-for="category in categories"
                                        :key="category.id"
                                        :value="category.id"
                                    >
                                        {{ category.name }} ({{ category.posts_count }})
                                    </option>
                                </select>
                            </div>

                            <!-- Tag Filter -->
                            <div v-if="tags.length > 0">
                                <label class="mb-2 block text-sm font-medium">Tag</label>
                                <select
                                    v-model="selectedTag"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                                    @change="handleTagChange(selectedTag ? Number(selectedTag) : null)"
                                >
                                    <option :value="null">Todas as tags</option>
                                    <option
                                        v-for="tag in tags"
                                        :key="tag.id"
                                        :value="tag.id"
                                    >
                                        {{ tag.name }} ({{ tag.posts_count }})
                                    </option>
                                </select>
                            </div>

                            <Button @click="handleSearch">Buscar</Button>
                        </div>
                    </CardContent>
                </Card>

                <!-- Posts Grid -->
                <div v-if="posts?.data && posts.data.length > 0" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <Card
                        v-for="post in posts.data"
                        :key="post.id"
                        class="group overflow-hidden transition-shadow hover:shadow-lg"
                    >
                        <Link :href="`/blog/${post.slug}`">
                            <div v-if="post.featured_image" class="relative h-48 overflow-hidden">
                                <img
                                    :src="`/storage/${post.featured_image}`"
                                    :alt="post.title"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                />
                            </div>
                            <CardHeader>
                                <div class="flex flex-wrap gap-2 mb-2">
                                    <Badge
                                        v-for="category in post.categories"
                                        :key="category.slug"
                                        variant="secondary"
                                        class="text-xs"
                                    >
                                        {{ category.name }}
                                    </Badge>
                                </div>
                                <CardTitle class="line-clamp-2">{{ post.title }}</CardTitle>
                                <CardDescription v-if="post.excerpt" class="line-clamp-3">
                                    {{ post.excerpt }}
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div class="flex items-center justify-between text-xs text-neutral-500">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-1">
                                            <Calendar class="h-3 w-3" />
                                            <span>{{ formatDate(post.published_at) }}</span>
                                        </div>
                                        <div v-if="post.reading_time" class="flex items-center gap-1">
                                            <Clock class="h-3 w-3" />
                                            <span>{{ post.reading_time }} min</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <User class="h-3 w-3" />
                                        <span>{{ post.user.name }}</span>
                                    </div>
                                </div>
                            </CardContent>
                        </Link>
                    </Card>
                </div>

                <!-- Empty State -->
                <Card v-else>
                    <CardContent class="py-12 text-center">
                        <p class="text-lg text-neutral-600 dark:text-neutral-400">
                            Nenhum post encontrado.
                        </p>
                    </CardContent>
                </Card>

                <!-- Pagination -->
                <div v-if="posts?.links && posts.links.length > 3" class="mt-8 flex items-center justify-center gap-2">
                    <Button
                        v-for="link in posts.links"
                        :key="link.label"
                        variant="outline"
                        :disabled="!link.url"
                        @click="link.url && router.visit(link.url)"
                        v-html="link.label"
                    />
                </div>
            </div>
        </section>
    </div>

    <PublicFooter />

    <Chatbot />
</template>
