<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import Editor from './Editor.vue';
import { Clock, Calendar, Image as ImageIcon, Search, FileText, Globe, Eye } from 'lucide-vue-next';
import ImageUpload from './ImageUpload.vue';
import CategorySelect from './CategorySelect.vue';
import TagInput from './TagInput.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    parent_id: number | null;
}

interface Tag {
    id: number;
    name: string;
    slug: string;
}

interface Post {
    id?: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string;
    featured_image: string | null;
    published_at: string | null;
    status: string;
    categories?: Category[];
    tags?: Tag[];
    reading_time: number | null;
    meta_title?: string | null;
    meta_description?: string | null;
    og_title?: string | null;
    og_description?: string | null;
    og_image?: string | null;
    schema_json?: any;
    canonical_url?: string | null;
}

interface Props {
    post?: Post;
    categories: Category[];
    tags: Tag[];
    isEdit?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isEdit: false,
});

// Helper function to format date for datetime-local input
const formatDateForInput = (dateString: string | null | undefined): string => {
    if (!dateString) return '';
    try {
        const date = new Date(dateString);
        // Format as YYYY-MM-DDTHH:mm (datetime-local format)
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    } catch (e) {
        return '';
    }
};

const form = useForm({
    title: props.post?.title || '',
    slug: props.post?.slug || '',
    excerpt: props.post?.excerpt || '',
    content: props.post?.content || '',
    featured_image: null as File | null,
    published_at: formatDateForInput(props.post?.published_at),
    status: props.post?.status || 'draft',
    categories: props.post?.categories?.map((c) => c.id) || [],
    tags: props.post?.tags?.map((t) => t.id) || [],
    // SEO Fields
    meta_title: props.post?.meta_title || '',
    meta_description: props.post?.meta_description || '',
    og_title: props.post?.og_title || '',
    og_description: props.post?.og_description || '',
    og_image: null as File | null,
    canonical_url: props.post?.canonical_url || '',
    schema_json: null as any,
    // Schema.org
    schema_type: (props.post?.schema_json as any)?.['@type'] || 'Article',
    schema_author_name: (props.post?.schema_json as any)?.author?.name || '',
    schema_author_url: (props.post?.schema_json as any)?.author?.url || '',
    schema_date_published: formatDateForInput((props.post?.schema_json as any)?.datePublished),
    schema_date_modified: formatDateForInput((props.post?.schema_json as any)?.dateModified),
    schema_keywords: Array.isArray((props.post?.schema_json as any)?.keywords)
        ? (props.post?.schema_json as any).keywords.join(', ')
        : '',
});

const featuredImagePreview = ref<string | null>(props.post?.featured_image || null);
const ogImagePreview = ref<string | null>(props.post?.og_image || null);

const handleFeaturedImageUpdate = (file: File | null) => {
    form.featured_image = file;
};

const handleOgImageUpdate = (file: File | null) => {
    form.og_image = file;
};

const handleFeaturedImagePreviewUpdate = (preview: string | null) => {
    featuredImagePreview.value = preview;
};

const handleOgImagePreviewUpdate = (preview: string | null) => {
    ogImagePreview.value = preview;
};
const readingTime = computed(() => {
    if (!form.content) return 0;
    const text = form.content.replace(/<[^>]*>/g, '');
    const wordCount = text.split(/\s+/).filter((word) => word.length > 0).length;
    return Math.max(1, Math.ceil(wordCount / 200));
});

// Auto-generate meta fields from title/excerpt
watch(
    () => form.title,
    (newTitle) => {
        if (!form.meta_title && newTitle) {
            form.meta_title = newTitle;
        }
        if (!form.og_title && newTitle) {
            form.og_title = newTitle;
        }
    },
);

watch(
    () => form.excerpt,
    (newExcerpt) => {
        if (!form.meta_description && newExcerpt) {
            form.meta_description = newExcerpt.substring(0, 160);
        }
        if (!form.og_description && newExcerpt) {
            form.og_description = newExcerpt.substring(0, 200);
        }
    },
);


const submit = () => {
    // Build schema JSON
    const schemaJson: any = {
        '@context': 'https://schema.org',
        '@type': form.schema_type,
        headline: form.title,
        description: form.excerpt || form.meta_description,
        image: featuredImagePreview.value || ogImagePreview.value || null,
        datePublished: form.schema_date_published || form.published_at || new Date().toISOString(),
        dateModified: form.schema_date_modified || new Date().toISOString(),
    };

    if (form.schema_author_name) {
        schemaJson.author = {
            '@type': 'Person',
            name: form.schema_author_name,
        };
        if (form.schema_author_url) {
            schemaJson.author.url = form.schema_author_url;
        }
    }

    if (form.schema_keywords) {
        schemaJson.keywords = (form.schema_keywords as string).split(',').map((k: string) => k.trim()).filter(Boolean);
    }

    // Update schema_json in form to ensure it's included when submitting
    (form as any).schema_json = schemaJson;

    // Log payload before submit
    console.log('=== POST FORM SUBMIT ===');
    console.log('Is Edit:', props.isEdit);
    console.log('Post ID:', props.post?.id);
    console.log('Form Data:', JSON.parse(JSON.stringify(form.data())));
    console.log('Schema JSON:', schemaJson);
    console.log('Form Data Keys:', Object.keys(form.data()));
    console.log('Has Files:', !!(form.featured_image || form.og_image));

    if (props.isEdit) {
        const url = `/admin/blog/${props.post?.id}`;
        console.log('PUT URL:', url);

        // When there are files, use POST with _method PUT (Laravel method spoofing)
        // This ensures all fields are properly included in FormData
        if (form.featured_image || form.og_image) {
            console.log('Using POST with _method PUT because files are present');
            (form as any)._method = 'PUT';
            form.post(url, {
                preserveScroll: true,
                onError: (errors) => {
                    console.error('=== PUT ERROR ===', errors);
                    console.error('Form Data on Error:', form.data());
                },
                onSuccess: () => {
                    console.log('=== PUT SUCCESS ===');
                },
            });
        } else {
            form.put(url, {
                preserveScroll: true,
                onError: (errors) => {
                    console.error('=== PUT ERROR ===', errors);
                    console.error('Form Data on Error:', form.data());
                },
                onSuccess: () => {
                    console.log('=== PUT SUCCESS ===');
                },
            });
        }
    } else {
        console.log('POST URL:', '/admin/blog');
        form.post('/admin/blog', {
            preserveScroll: true,
            onError: (errors) => {
                console.error('=== POST ERROR ===', errors);
                console.error('Form Data on Error:', form.data());
            },
            onSuccess: () => {
                console.log('=== POST SUCCESS ===');
            },
        });
    }
};

const metaTitleLength = computed(() => form.meta_title?.length || 0);
const metaDescriptionLength = computed(() => form.meta_description?.length || 0);
const ogTitleLength = computed(() => form.og_title?.length || 0);
const ogDescriptionLength = computed(() => form.og_description?.length || 0);
</script>

<template>
    <form @submit.prevent="submit" class="flex gap-6">
        <!-- Main Content -->
        <div class="flex-1 space-y-6">
            <!-- Basic Info -->
            <Card>
                <CardHeader>
                    <CardTitle>Informações Básicas</CardTitle>
                    <CardDescription>Configure o título, slug e resumo do post</CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <Label for="title" class="mb-2 block">Título *</Label>
                        <Input
                            id="title"
                            v-model="form.title"
                            placeholder="Digite o título do post"
                            required
                            class="text-lg font-semibold"
                        />
                        <p v-if="form.errors.title" class="mt-1 text-sm text-destructive">
                            {{ form.errors.title }}
                        </p>
                    </div>

                    <div>
                        <Label for="slug" class="mb-2 block">Slug</Label>
                        <Input
                            id="slug"
                            v-model="form.slug"
                            placeholder="url-amigavel-do-post"
                        />
                        <p class="mt-1 text-xs text-neutral-500">
                            Deixe em branco para gerar automaticamente
                        </p>
                        <p v-if="form.errors.slug" class="mt-1 text-sm text-destructive">
                            {{ form.errors.slug }}
                        </p>
                    </div>

                    <div>
                        <Label for="excerpt" class="mb-2 block">Resumo</Label>
                        <textarea
                            id="excerpt"
                            v-model="form.excerpt"
                            rows="3"
                            class="flex min-h-[60px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50"
                            placeholder="Breve descrição do post"
                        />
                        <p v-if="form.errors.excerpt" class="mt-1 text-sm text-destructive">
                            {{ form.errors.excerpt }}
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- Content -->
            <Card>
                <CardHeader>
                    <CardTitle>Conteúdo *</CardTitle>
                    <CardDescription>Escreva o conteúdo do post usando o editor</CardDescription>
                </CardHeader>
                <CardContent>
                    <Editor v-model="form.content" />
                    <div class="mt-4 flex items-center gap-4 text-sm text-neutral-500">
                        <div class="flex items-center gap-2">
                            <Clock class="h-4 w-4" />
                            <span>Tempo de leitura estimado: {{ readingTime }} min</span>
                        </div>
                    </div>
                    <p v-if="form.errors.content" class="mt-2 text-sm text-destructive">
                        {{ form.errors.content }}
                    </p>
                </CardContent>
            </Card>

            <!-- SEO Section -->
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Search class="h-5 w-5" />
                        <CardTitle>SEO e Meta Tags</CardTitle>
                    </div>
                    <CardDescription>Otimize o post para mecanismos de busca e LLMs</CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <Label for="meta_title" class="mb-2 block">Meta Title</Label>
                        <Input
                            id="meta_title"
                            v-model="form.meta_title"
                            placeholder="Título para SEO (50-60 caracteres)"
                            maxlength="60"
                        />
                        <div class="mt-1 flex items-center justify-between">
                            <p class="text-xs text-neutral-500">
                                Recomendado: 50-60 caracteres
                            </p>
                            <span
                                class="text-xs"
                                :class="metaTitleLength > 60 ? 'text-destructive' : 'text-neutral-500'"
                            >
                                {{ metaTitleLength }}/60
                            </span>
                        </div>
                        <p v-if="form.errors.meta_title" class="mt-1 text-sm text-destructive">
                            {{ form.errors.meta_title }}
                        </p>
                    </div>

                    <div>
                        <Label for="meta_description" class="mb-2 block">Meta Description</Label>
                        <textarea
                            id="meta_description"
                            v-model="form.meta_description"
                            rows="3"
                            maxlength="160"
                            class="flex min-h-[60px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50"
                            placeholder="Descrição para SEO (150-160 caracteres)"
                        />
                        <div class="mt-1 flex items-center justify-between">
                            <p class="text-xs text-neutral-500">
                                Recomendado: 150-160 caracteres
                            </p>
                            <span
                                class="text-xs"
                                :class="metaDescriptionLength > 160 ? 'text-destructive' : 'text-neutral-500'"
                            >
                                {{ metaDescriptionLength }}/160
                            </span>
                        </div>
                        <p v-if="form.errors.meta_description" class="mt-1 text-sm text-destructive">
                            {{ form.errors.meta_description }}
                        </p>
                    </div>

                    <div>
                        <Label for="canonical_url" class="mb-2 block">Canonical URL</Label>
                        <Input
                            id="canonical_url"
                            v-model="form.canonical_url"
                            type="url"
                            placeholder="https://exemplo.com/blog/post"
                        />
                        <p class="mt-1 text-xs text-neutral-500">
                            URL canônica do post (opcional)
                        </p>
                        <p v-if="form.errors.canonical_url" class="mt-1 text-sm text-destructive">
                            {{ form.errors.canonical_url }}
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- Open Graph Section -->
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Globe class="h-5 w-5" />
                        <CardTitle>Open Graph (Redes Sociais)</CardTitle>
                    </div>
                    <CardDescription>Configure como o post aparece quando compartilhado</CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <Label for="og_title" class="mb-2 block">OG Title</Label>
                        <Input
                            id="og_title"
                            v-model="form.og_title"
                            placeholder="Título para compartilhamento"
                            maxlength="60"
                        />
                        <div class="mt-1 flex items-center justify-between">
                            <p class="text-xs text-neutral-500">
                                Título exibido ao compartilhar
                            </p>
                            <span
                                class="text-xs"
                                :class="ogTitleLength > 60 ? 'text-destructive' : 'text-neutral-500'"
                            >
                                {{ ogTitleLength }}/60
                            </span>
                        </div>
                    </div>

                    <div>
                        <Label for="og_description" class="mb-2 block">OG Description</Label>
                        <textarea
                            id="og_description"
                            v-model="form.og_description"
                            rows="3"
                            maxlength="200"
                            class="flex min-h-[60px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50"
                            placeholder="Descrição para compartilhamento"
                        />
                        <div class="mt-1 flex items-center justify-between">
                            <p class="text-xs text-neutral-500">
                                Descrição exibida ao compartilhar
                            </p>
                            <span
                                class="text-xs"
                                :class="ogDescriptionLength > 200 ? 'text-destructive' : 'text-neutral-500'"
                            >
                                {{ ogDescriptionLength }}/200
                            </span>
                        </div>
                    </div>

                    <div>
                        <Label for="og_image" class="mb-2 block">OG Image</Label>
                        <p class="mb-2 text-xs text-neutral-500">
                            Imagem para compartilhamento (1200x630px recomendado)
                        </p>
                        <ImageUpload
                            :model-value="form.og_image"
                            :preview="props.post?.og_image || null"
                            label="Imagem Open Graph"
                            @update:model-value="handleOgImageUpdate"
                            @update:preview="handleOgImagePreviewUpdate"
                        />
                    </div>
                </CardContent>
            </Card>

            <!-- Schema.org Section -->
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <FileText class="h-5 w-5" />
                        <CardTitle>Schema.org (LLMs)</CardTitle>
                    </div>
                    <CardDescription>Dados estruturados para LLMs e mecanismos de busca</CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <Label for="schema_type" class="mb-2 block">Tipo de Schema</Label>
                        <select
                            id="schema_type"
                            v-model="form.schema_type"
                            class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                        >
                            <option value="Article">Article</option>
                            <option value="BlogPosting">BlogPosting</option>
                            <option value="NewsArticle">NewsArticle</option>
                            <option value="TechArticle">TechArticle</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <Label for="schema_author_name" class="mb-2 block">Nome do Autor</Label>
                            <Input
                                id="schema_author_name"
                                v-model="form.schema_author_name"
                                placeholder="Nome do autor"
                            />
                        </div>
                        <div>
                            <Label for="schema_author_url" class="mb-2 block">URL do Autor</Label>
                            <Input
                                id="schema_author_url"
                                v-model="form.schema_author_url"
                                type="url"
                                placeholder="https://exemplo.com/autor"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <Label for="schema_date_published" class="mb-2 block">Data de Publicação</Label>
                            <Input
                                id="schema_date_published"
                                v-model="form.schema_date_published"
                                type="datetime-local"
                            />
                        </div>
                        <div>
                            <Label for="schema_date_modified" class="mb-2 block">Data de Modificação</Label>
                            <Input
                                id="schema_date_modified"
                                v-model="form.schema_date_modified"
                                type="datetime-local"
                            />
                        </div>
                    </div>

                    <div>
                        <Label for="schema_keywords" class="mb-2 block">Palavras-chave</Label>
                        <Input
                            id="schema_keywords"
                            v-model="form.schema_keywords"
                            placeholder="palavra1, palavra2, palavra3"
                        />
                        <p class="mt-1 text-xs text-neutral-500">
                            Separe por vírgula
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-4 pb-6">
                <Button
                    type="button"
                    variant="outline"
                    @click="router.visit('/admin/blog')"
                    class="cursor-pointer"
                >
                    Cancelar
                </Button>
                <Button
                    type="submit"
                    :disabled="form.processing"
                    class="cursor-pointer"
                >
                    {{ form.processing ? 'Salvando...' : isEdit ? 'Atualizar Post' : 'Criar Post' }}
                </Button>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="w-80 space-y-6">
            <!-- Featured Image -->
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <ImageIcon class="h-5 w-5" />
                        <CardTitle>Imagem em Destaque</CardTitle>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <ImageUpload
                        :model-value="form.featured_image"
                        :preview="props.post?.featured_image || null"
                        label="Imagem em Destaque"
                        @update:model-value="handleFeaturedImageUpdate"
                        @update:preview="handleFeaturedImagePreviewUpdate"
                    />
                    <p v-if="form.errors.featured_image" class="text-sm text-destructive">
                        {{ form.errors.featured_image }}
                    </p>
                </CardContent>
            </Card>

            <!-- Categories and Tags -->
            <Card>
                <CardHeader>
                    <CardTitle>Categorias e Tags</CardTitle>
                    <CardDescription>Organize seu post</CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <CategorySelect
                        v-model="form.categories"
                        :categories="categories"
                        label="Categorias"
                    />

                    <TagInput
                        v-model="form.tags"
                        :available-tags="tags"
                        label="Tags"
                    />
                </CardContent>
            </Card>

            <!-- Publishing -->
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Eye class="h-5 w-5" />
                        <CardTitle>Publicação</CardTitle>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <Label for="status" class="mb-2 block">Status *</Label>
                        <select
                            id="status"
                            v-model="form.status"
                            class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                        >
                            <option value="draft">Rascunho</option>
                            <option value="published">Publicado</option>
                            <option value="archived">Arquivado</option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-sm text-destructive">
                            {{ form.errors.status }}
                        </p>
                    </div>

                    <div v-if="form.status === 'published'">
                        <Label for="published_at" class="mb-2 block">Data de Publicação</Label>
                        <div class="relative">
                            <Calendar class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" />
                            <Input
                                id="published_at"
                                v-model="form.published_at"
                                type="datetime-local"
                                class="pl-10"
                            />
                        </div>
                        <p class="mt-1 text-xs text-neutral-500">
                            Deixe em branco para publicar agora
                        </p>
                        <p v-if="form.errors.published_at" class="mt-1 text-sm text-destructive">
                            {{ form.errors.published_at }}
                        </p>
                    </div>

                    <div class="rounded-lg border bg-neutral-50 p-3 dark:bg-neutral-900">
                        <div class="flex items-center gap-2 text-sm">
                            <Clock class="h-4 w-4 text-neutral-500" />
                            <span class="font-medium">Tempo de Leitura</span>
                        </div>
                        <p class="mt-1 text-2xl font-bold">{{ readingTime }} min</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </form>
</template>
