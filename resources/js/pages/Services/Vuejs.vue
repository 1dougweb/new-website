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
    serviceType: 'Desenvolvimento Vue.js',
    provider: {
        '@type': 'Organization',
        name: 'Agência de Desenvolvimento Web',
        url: baseUrl,
    },
    areaServed: 'BR',
    description: 'Desenvolvimento de interfaces modernas com Vue.js. Aplicações SPA rápidas e interativas.',
}));

const faqSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: [
        {
            '@type': 'Question',
            name: 'O que é Vue.js e por que usar?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Vue.js é um framework JavaScript progressivo para construir interfaces de usuário. É conhecido por sua curva de aprendizado suave, excelente performance e flexibilidade para criar desde pequenos componentes até aplicações complexas.',
            },
        },
        {
            '@type': 'Question',
            name: 'Vue.js é adequado para aplicações grandes?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Sim, Vue.js é usado por empresas como Alibaba, GitLab e Nintendo. Com TypeScript, Vuex/Pinia para gerenciamento de estado e Vue Router, é perfeitamente adequado para aplicações de grande escala.',
            },
        },
        {
            '@type': 'Question',
            name: 'Vocês desenvolvem com TypeScript?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Sim, utilizamos TypeScript em todos os projetos Vue.js para garantir maior segurança de tipos, melhor experiência de desenvolvimento e código mais confiável.',
            },
        },
    ],
}));
</script>

<template>
    <Head title="Desenvolvimento Vue.js - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Desenvolvimento de interfaces modernas com Vue.js. Aplicações SPA rápidas e interativas."
        />
        <meta property="og:title" content="Desenvolvimento Vue.js - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Desenvolvimento de interfaces modernas com Vue.js. Aplicações SPA rápidas e interativas."
        />
        <meta property="og:type" content="website" />
        <link rel="canonical" :href="`${baseUrl}/servicos/vuejs`" />
    </Head>

    <SchemaJsonLd :schema="serviceSchema" />
    <SchemaJsonLd :schema="faqSchema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <section class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-4xl">
                <h1 class="mb-6 text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                    Desenvolvimento Vue.js
                </h1>
                <p class="mb-8 text-xl text-neutral-600 dark:text-neutral-400">
                    Interfaces modernas e interativas desenvolvidas com Vue.js.
                </p>

                <div class="mb-12 grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>SPA Modernas</CardTitle>
                            <CardDescription>
                                Single Page Applications rápidas e responsivas
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Componentes Reutilizáveis</CardTitle>
                            <CardDescription>
                                Arquitetura baseada em componentes modulares
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Performance</CardTitle>
                            <CardDescription>
                                Aplicações otimizadas para máxima velocidade
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>TypeScript</CardTitle>
                            <CardDescription>
                                Código type-safe para maior confiabilidade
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
                                O que é Vue.js e por que usar?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Vue.js é um framework JavaScript progressivo para construir interfaces de usuário. É conhecido por sua curva de aprendizado suave, excelente performance e flexibilidade para criar desde pequenos componentes até aplicações complexas.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Vue.js é adequado para aplicações grandes?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Sim, Vue.js é usado por empresas como Alibaba, GitLab e Nintendo. Com TypeScript, Vuex/Pinia para gerenciamento de estado e Vue Router, é perfeitamente adequado para aplicações de grande escala.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Vocês desenvolvem com TypeScript?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Sim, utilizamos TypeScript em todos os projetos Vue.js para garantir maior segurança de tipos, melhor experiência de desenvolvimento e código mais confiável.
                        </CollapsibleContent>
                    </Collapsible>
                </div>
            </div>
        </section>
    </div>

    <Chatbot />
</template>

