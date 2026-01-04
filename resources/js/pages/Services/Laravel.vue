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
    serviceType: 'Desenvolvimento Laravel',
    provider: {
        '@type': 'Organization',
        name: 'Agência de Desenvolvimento Web',
        url: baseUrl,
    },
    areaServed: 'BR',
    description: 'Desenvolvimento de aplicações web com Laravel. Sistemas robustos, escaláveis e de alta performance.',
}));

const faqSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: [
        {
            '@type': 'Question',
            name: 'Por que escolher Laravel para meu projeto?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Laravel é um framework PHP moderno que oferece ferramentas poderosas para desenvolvimento rápido, segurança robusta e escalabilidade. É ideal para aplicações web complexas e sistemas empresariais.',
            },
        },
        {
            '@type': 'Question',
            name: 'Quanto tempo leva para desenvolver uma aplicação Laravel?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'O prazo varia conforme a complexidade. Aplicações simples podem levar 4-6 semanas, enquanto sistemas mais complexos podem levar 2-4 meses.',
            },
        },
        {
            '@type': 'Question',
            name: 'Vocês oferecem manutenção e suporte?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Sim, oferecemos planos de manutenção contínua, atualizações de segurança, correção de bugs e suporte técnico para garantir que sua aplicação funcione perfeitamente.',
            },
        },
    ],
}));
</script>

<template>
    <Head title="Desenvolvimento Laravel - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Desenvolvimento de aplicações web com Laravel. Sistemas robustos, escaláveis e de alta performance."
        />
        <meta property="og:title" content="Desenvolvimento Laravel - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Desenvolvimento de aplicações web com Laravel. Sistemas robustos, escaláveis e de alta performance."
        />
        <meta property="og:type" content="website" />
        <link rel="canonical" :href="`${baseUrl}/servicos/laravel`" />
    </Head>

    <SchemaJsonLd :schema="serviceSchema" />
    <SchemaJsonLd :schema="faqSchema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <section class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-4xl">
                <h1 class="mb-6 text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                    Desenvolvimento Laravel
                </h1>
                <p class="mb-8 text-xl text-neutral-600 dark:text-neutral-400">
                    Aplicações web robustas e escaláveis desenvolvidas com Laravel.
                </p>

                <div class="mb-12 grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Arquitetura Moderna</CardTitle>
                            <CardDescription>
                                Código limpo e bem estruturado seguindo as melhores práticas
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Escalabilidade</CardTitle>
                            <CardDescription>
                                Sistemas preparados para crescer com seu negócio
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Segurança</CardTitle>
                            <CardDescription>
                                Aplicações seguras com proteção contra vulnerabilidades
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>API RESTful</CardTitle>
                            <CardDescription>
                                APIs bem documentadas e de fácil integração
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
                                Por que escolher Laravel para meu projeto?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Laravel é um framework PHP moderno que oferece ferramentas poderosas para desenvolvimento rápido, segurança robusta e escalabilidade. É ideal para aplicações web complexas e sistemas empresariais.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Quanto tempo leva para desenvolver uma aplicação Laravel?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            O prazo varia conforme a complexidade. Aplicações simples podem levar 4-6 semanas, enquanto sistemas mais complexos podem levar 2-4 meses.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Vocês oferecem manutenção e suporte?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Sim, oferecemos planos de manutenção contínua, atualizações de segurança, correção de bugs e suporte técnico para garantir que sua aplicação funcione perfeitamente.
                        </CollapsibleContent>
                    </Collapsible>
                </div>
            </div>
        </section>
    </div>

    <Chatbot />
</template>

