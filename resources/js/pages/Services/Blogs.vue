<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import Chatbot from '@/components/Chatbot/Chatbot.vue';
import PublicHeader from '@/components/Header/PublicHeader.vue';
import SchemaJsonLd from '@/components/Seo/SchemaJsonLd.vue';
import { computed } from 'vue';

const baseUrl = typeof window !== 'undefined' ? window.location.origin : '';

const serviceSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'Service',
    serviceType: 'Desenvolvimento de Blogs',
    provider: {
        '@type': 'Organization',
        name: 'Agência de Desenvolvimento Web',
        url: baseUrl,
    },
    areaServed: 'BR',
    description: 'Criação de blogs profissionais e otimizados. Plataformas de conteúdo com foco em SEO e performance.',
}));

const faqSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: [
        {
            '@type': 'Question',
            name: 'Qual plataforma é melhor para blog: WordPress ou customizada?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'WordPress é excelente para blogs tradicionais com muitas funcionalidades prontas. Uma solução customizada oferece mais controle e performance. Analisamos suas necessidades para recomendar a melhor opção.',
            },
        },
        {
            '@type': 'Question',
            name: 'Como garantir que meu blog apareça no Google?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Implementamos otimizações completas de SEO: estrutura semântica, meta tags, sitemap, velocidade otimizada, mobile-first e conteúdo de qualidade. Também configuramos Google Search Console e Analytics.',
            },
        },
        {
            '@type': 'Question',
            name: 'Posso gerenciar o conteúdo sozinho?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Sim! Criamos interfaces de administração intuitivas onde você pode publicar, editar e gerenciar todo o conteúdo do blog sem precisar de conhecimento técnico.',
            },
        },
    ],
}));
</script>

<template>
    <Head title="Desenvolvimento de Blogs - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Criação de blogs profissionais e otimizados. Plataformas de conteúdo com foco em SEO e performance."
        />
        <meta property="og:title" content="Desenvolvimento de Blogs - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Criação de blogs profissionais e otimizados. Plataformas de conteúdo com foco em SEO e performance."
        />
        <meta property="og:type" content="website" />
        <link rel="canonical" :href="`${baseUrl}/servicos/blogs`" />
    </Head>

    <SchemaJsonLd :schema="serviceSchema" />
    <SchemaJsonLd :schema="faqSchema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <section class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-4xl">
                <h1 class="mb-6 text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                    Desenvolvimento de Blogs
                </h1>
                <p class="mb-8 text-xl text-neutral-600 dark:text-neutral-400">
                    Blogs profissionais otimizados para conteúdo e SEO.
                </p>

                <div class="mb-12 grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Editor Moderno</CardTitle>
                            <CardDescription>
                                Interface de edição intuitiva e poderosa
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>SEO Avançado</CardTitle>
                            <CardDescription>
                                Otimização completa para mecanismos de busca
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Performance</CardTitle>
                            <CardDescription>
                                Carregamento rápido e experiência fluida
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Responsivo</CardTitle>
                            <CardDescription>
                                Perfeito em todos os dispositivos
                            </CardDescription>
                        </CardHeader>
                    </Card>
                </div>

                <div class="text-center">
                    <Button size="lg" class="text-lg">
                        Solicitar Orçamento
                    </Button>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="container mx-auto px-4 py-16">
            <div class="mx-auto max-w-4xl">
                <h2 class="mb-8 text-center text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                    Perguntas Frequentes
                </h2>
                <div class="space-y-4">
                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Qual plataforma é melhor para blog: WordPress ou customizada?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            WordPress é excelente para blogs tradicionais com muitas funcionalidades prontas. Uma solução customizada oferece mais controle e performance. Analisamos suas necessidades para recomendar a melhor opção.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Como garantir que meu blog apareça no Google?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Implementamos otimizações completas de SEO: estrutura semântica, meta tags, sitemap, velocidade otimizada, mobile-first e conteúdo de qualidade. Também configuramos Google Search Console e Analytics.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Posso gerenciar o conteúdo sozinho?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Sim! Criamos interfaces de administração intuitivas onde você pode publicar, editar e gerenciar todo o conteúdo do blog sem precisar de conhecimento técnico.
                        </CollapsibleContent>
                    </Collapsible>
                </div>
            </div>
        </section>
    </div>

    <Chatbot />
</template>

