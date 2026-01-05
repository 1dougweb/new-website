<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import Chatbot from '@/components/Chatbot/Chatbot.vue';
import PublicHeader from '@/components/Header/PublicHeader.vue';
import PublicFooter from '@/components/Footer/PublicFooter.vue';
import SchemaJsonLd from '@/components/Seo/SchemaJsonLd.vue';
import ContentRenderer from '@/components/Blog/ContentRenderer.vue';
import CommentSection from '@/components/Blog/CommentSection.vue';
import ShareButtons from '@/components/Blog/ShareButtons.vue';
import { Calendar, Clock, User, ChevronLeft, ChevronRight, ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';
import DOMPurify from 'dompurify';

interface Category {
    name: string;
    slug: string;
}

interface Tag {
    name: string;
    slug: string;
}

interface User {
    name: string;
}

interface Post {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string;
    featured_image: string | null;
    published_at: string;
    reading_time: number | null;
    user: User;
    categories: Category[];
    tags: Tag[];
    meta_title: string | null;
    meta_description: string | null;
    og_title: string | null;
    og_description: string | null;
    og_image: string | null;
    canonical_url: string | null;
}

interface RelatedPost {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    featured_image: string | null;
    published_at: string;
}

interface Comment {
    id: number;
    content: string;
    created_at: string;
    user: {
        id: number;
        name: string;
        avatar?: string;
        avatar_url?: string;
    } | null;
    author_name: string;
    author_email?: string;
    replies?: Comment[];
    user_id?: number | null;
}

interface Props {
    post: Post;
    comments: Comment[];
    relatedPosts: RelatedPost[];
    nextPost: Post | null;
    previousPost: Post | null;
    schema: any;
}

const props = defineProps<Props>();

const baseUrl = typeof window !== 'undefined' ? window.location.origin : '';

const metaTitle = computed(() => props.post.meta_title || props.post.title);
const metaDescription = computed(() => props.post.meta_description || props.post.excerpt || '');
const ogTitle = computed(() => props.post.og_title || props.post.title);
const ogDescription = computed(() => props.post.og_description || props.post.excerpt || '');
const ogImage = computed(() => {
    if (props.post.og_image) {
        return `${baseUrl}/storage/${props.post.og_image}`;
    }
    if (props.post.featured_image) {
        return `${baseUrl}/storage/${props.post.featured_image}`;
    }
    return null;
});
const canonicalUrl = computed(() => props.post.canonical_url || `${baseUrl}/blog/${props.post.slug}`);

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('pt-BR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const sanitizedContent = computed(() => {
    return props.post.content;
});
</script>

<template>
    <Head>
        <title>{{ metaTitle }}</title>
        <meta name="description" :content="metaDescription" />
        <link rel="canonical" :href="canonicalUrl" />
        
        <!-- Open Graph -->
        <meta property="og:type" content="article" />
        <meta property="og:title" :content="ogTitle" />
        <meta property="og:description" :content="ogDescription" />
        <meta property="og:url" :content="canonicalUrl" />
        <meta v-if="ogImage" property="og:image" :content="ogImage" />
        <meta property="og:published_time" :content="post.published_at" />
        <meta property="og:author" :content="post.user.name" />
        
        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="ogTitle" />
        <meta name="twitter:description" :content="ogDescription" />
        <meta v-if="ogImage" name="twitter:image" :content="ogImage" />
    </Head>

    <SchemaJsonLd :schema="schema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <article class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-4xl">
                <!-- Back Button -->
                <Button variant="ghost" as-child class="mb-8">
                    <Link href="/blog">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Voltar ao Blog
                    </Link>
                </Button>

                <!-- Header -->
                <header class="mb-8">
                    <div class="mb-4 flex flex-wrap gap-2">
                        <Badge
                            v-for="category in post.categories"
                            :key="category.slug"
                            variant="secondary"
                        >
                            {{ category.name }}
                        </Badge>
                    </div>
                    <h1 class="mb-4 text-4xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100 md:text-5xl">
                        {{ post.title }}
                    </h1>
                    <div v-if="post.excerpt" class="mb-6 text-xl text-neutral-600 dark:text-neutral-400">
                        {{ post.excerpt }}
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-sm text-neutral-500">
                        <div class="flex items-center gap-2">
                            <User class="h-4 w-4" />
                            <span>{{ post.user.name }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <Calendar class="h-4 w-4" />
                            <span>{{ formatDate(post.published_at) }}</span>
                        </div>
                        <div v-if="post.reading_time" class="flex items-center gap-2">
                            <Clock class="h-4 w-4" />
                            <span>{{ post.reading_time }} min de leitura</span>
                        </div>
                    </div>
                </header>

                <!-- Featured Image -->
                <div v-if="post.featured_image" class="mb-8 overflow-hidden rounded-lg">
                    <img
                        :src="`/storage/${post.featured_image}`"
                        :alt="post.title"
                        class="h-auto w-full object-cover"
                    />
                </div>

                <!-- Content -->
                <ContentRenderer :content="sanitizedContent" class="mb-12" />

                <!-- Tags -->
                <div v-if="post.tags.length > 0" class="mb-12 flex flex-wrap gap-2">
                    <Badge
                        v-for="tag in post.tags"
                        :key="tag.slug"
                        variant="outline"
                    >
                        {{ tag.name }}
                    </Badge>
                </div>

                <!-- Share Buttons -->
                <div class="mb-12 border-t border-neutral-200 pt-8 dark:border-neutral-800">
                    <h3 class="mb-4 text-lg font-semibold">Compartilhar</h3>
                    <ShareButtons
                        :post-id="post.id"
                        :title="post.title"
                        :url="canonicalUrl"
                    />
                </div>

                <!-- Comments Section -->
                <CommentSection
                    :comments="comments"
                    :post-id="post.id"
                />

                <!-- Navigation -->
                <div class="mb-12 grid gap-4 border-t border-neutral-200 dark:border-neutral-800 pt-8 md:grid-cols-2">
                    <div v-if="previousPost" class="flex items-center gap-4">
                        <ChevronLeft class="h-5 w-5 text-neutral-400" />
                        <div>
                            <div class="text-sm text-neutral-500">Post Anterior</div>
                            <Link
                                :href="`/blog/${previousPost.slug}`"
                                class="font-medium text-neutral-900 hover:text-primary dark:text-neutral-100"
                            >
                                {{ previousPost.title }}
                            </Link>
                        </div>
                    </div>
                    <div v-if="nextPost" class="flex items-center gap-4 md:justify-end md:text-right">
                        <div>
                            <div class="text-sm text-neutral-500">Próximo Post</div>
                            <Link
                                :href="`/blog/${nextPost.slug}`"
                                class="font-medium text-neutral-900 hover:text-primary dark:text-neutral-100"
                            >
                                {{ nextPost.title }}
                            </Link>
                        </div>
                        <ChevronRight class="h-5 w-5 text-neutral-400" />
                    </div>
                </div>

                <!-- Related Posts -->
                <div v-if="relatedPosts.length > 0" class="mb-12">
                    <h2 class="mb-6 text-2xl font-bold">Posts Relacionados</h2>
                    <div class="grid gap-6 md:grid-cols-3">
                        <Link
                            v-for="relatedPost in relatedPosts"
                            :key="relatedPost.id"
                            :href="`/blog/${relatedPost.slug}`"
                            class="group"
                        >
                            <div class="overflow-hidden rounded-lg border bg-white transition-shadow hover:shadow-lg dark:bg-neutral-900">
                                <div v-if="relatedPost.featured_image" class="relative h-32 overflow-hidden">
                                    <img
                                        :src="`/storage/${relatedPost.featured_image}`"
                                        :alt="relatedPost.title"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                    />
                                </div>
                                <div class="p-4">
                                    <h3 class="mb-2 font-semibold line-clamp-2 group-hover:text-primary">
                                        {{ relatedPost.title }}
                                    </h3>
                                    <p v-if="relatedPost.excerpt" class="text-sm text-neutral-600 dark:text-neutral-400 line-clamp-2">
                                        {{ relatedPost.excerpt }}
                                    </p>
                                </div>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <PublicFooter />

    <Chatbot />
</template>
