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
    serviceType: 'Desenvolvimento Nuxt.js',
    provider: {
        '@type': 'Organization',
        name: 'Agência de Desenvolvimento Web',
        url: baseUrl,
    },
    areaServed: 'BR',
    description: 'Desenvolvimento de aplicações com Nuxt.js. SSR, SSG e otimização para SEO.',
}));

const faqSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: [
        {
            '@type': 'Question',
            name: 'O que é Nuxt.js e qual a diferença para Vue.js?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Nuxt.js é um framework baseado em Vue.js que adiciona recursos como Server-Side Rendering (SSR), Static Site Generation (SSG), roteamento automático e otimizações de SEO. É ideal para aplicações que precisam de melhor indexação nos mecanismos de busca.',
            },
        },
        {
            '@type': 'Question',
            name: 'Quando usar SSR vs SSG?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'SSR é ideal para conteúdo dinâmico que muda frequentemente. SSG é perfeito para sites com conteúdo estático ou que muda raramente, oferecendo melhor performance. Podemos ajudar a escolher a melhor opção para seu projeto.',
            },
        },
        {
            '@type': 'Question',
            name: 'Nuxt.js melhora o SEO?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Sim! Nuxt.js renderiza o conteúdo no servidor, tornando-o totalmente indexável pelos mecanismos de busca. Além disso, oferece meta tags automáticas, structured data e outras otimizações de SEO.',
            },
        },
    ],
}));
</script>

<template>
    <Head title="Desenvolvimento Nuxt.js - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Desenvolvimento de aplicações com Nuxt.js. SSR, SSG e otimização para SEO."
        />
        <meta property="og:title" content="Desenvolvimento Nuxt.js - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Desenvolvimento de aplicações com Nuxt.js. SSR, SSG e otimização para SEO."
        />
        <meta property="og:type" content="website" />
        <link rel="canonical" :href="`${baseUrl}/servicos/nuxtjs`" />
    </Head>

    <SchemaJsonLd :schema="serviceSchema" />
    <SchemaJsonLd :schema="faqSchema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <section class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-4xl">
                <h1 class="mb-6 text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                    Desenvolvimento Nuxt.js
                </h1>
                <p class="mb-8 text-xl text-neutral-600 dark:text-neutral-400">
                    Aplicações modernas com Nuxt.js: SSR, SSG e otimização para SEO.
                </p>

                <div class="mb-12 grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Server-Side Rendering</CardTitle>
                            <CardDescription>
                                SSR para melhor performance e SEO
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Static Site Generation</CardTitle>
                            <CardDescription>
                                SSG para sites estáticos super rápidos
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>SEO Otimizado</CardTitle>
                            <CardDescription>
                                Meta tags e structured data automáticos
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Auto-imports</CardTitle>
                            <CardDescription>
                                Desenvolvimento mais rápido e produtivo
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
                                O que é Nuxt.js e qual a diferença para Vue.js?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Nuxt.js é um framework baseado em Vue.js que adiciona recursos como Server-Side Rendering (SSR), Static Site Generation (SSG), roteamento automático e otimizações de SEO. É ideal para aplicações que precisam de melhor indexação nos mecanismos de busca.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Quando usar SSR vs SSG?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            SSR é ideal para conteúdo dinâmico que muda frequentemente. SSG é perfeito para sites com conteúdo estático ou que muda raramente, oferecendo melhor performance. Podemos ajudar a escolher a melhor opção para seu projeto.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Nuxt.js melhora o SEO?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Sim! Nuxt.js renderiza o conteúdo no servidor, tornando-o totalmente indexável pelos mecanismos de busca. Além disso, oferece meta tags automáticas, structured data e outras otimizações de SEO.
                        </CollapsibleContent>
                    </Collapsible>
                </div>
            </div>
        </section>
    </div>

    <Chatbot />
</template>

