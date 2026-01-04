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
    serviceType: 'Desenvolvimento WordPress',
    provider: {
        '@type': 'Organization',
        name: 'Agência de Desenvolvimento Web',
        url: baseUrl,
    },
    areaServed: 'BR',
    description: 'Desenvolvimento profissional de sites WordPress. Sites responsivos, otimizados para SEO e com alta performance.',
}));

const faqSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: [
        {
            '@type': 'Question',
            name: 'Quanto custa um site WordPress?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'O valor varia conforme as necessidades do projeto. Entre em contato para um orçamento personalizado.',
            },
        },
        {
            '@type': 'Question',
            name: 'Quanto tempo leva para desenvolver um site WordPress?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'O prazo médio é de 2 a 4 semanas, dependendo da complexidade do projeto.',
            },
        },
        {
            '@type': 'Question',
            name: 'Vocês oferecem suporte após o lançamento?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Sim, oferecemos planos de manutenção e suporte contínuo para garantir que seu site funcione perfeitamente.',
            },
        },
    ],
}));
</script>

<template>
    <Head title="Desenvolvimento WordPress - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Desenvolvimento profissional de sites WordPress. Sites responsivos, otimizados para SEO e com alta performance."
        />
        <meta property="og:title" content="Desenvolvimento WordPress - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Desenvolvimento profissional de sites WordPress. Sites responsivos, otimizados para SEO e com alta performance."
        />
        <meta property="og:type" content="website" />
        <link rel="canonical" :href="`${baseUrl}/servicos/wordpress`" />
    </Head>

    <SchemaJsonLd :schema="serviceSchema" />
    <SchemaJsonLd :schema="faqSchema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <section class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-4xl">
                <h1 class="mb-6 text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                    Desenvolvimento WordPress
                </h1>
                <p class="mb-8 text-xl text-neutral-600 dark:text-neutral-400">
                    Criamos sites WordPress profissionais, otimizados e com alta performance.
                </p>

                <div class="mb-12 grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Customização Total</CardTitle>
                            <CardDescription>
                                Temas e plugins personalizados para suas necessidades
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Otimização SEO</CardTitle>
                            <CardDescription>
                                Sites otimizados para aparecer no Google
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Alta Performance</CardTitle>
                            <CardDescription>
                                Sites rápidos e responsivos em todos os dispositivos
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Suporte Contínuo</CardTitle>
                            <CardDescription>
                                Manutenção e atualizações regulares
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
                                Quanto custa um site WordPress?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            O valor varia conforme as necessidades do projeto. Entre em contato para um orçamento personalizado.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Quanto tempo leva para desenvolver um site WordPress?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            O prazo médio é de 2 a 4 semanas, dependendo da complexidade do projeto.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Vocês oferecem suporte após o lançamento?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Sim, oferecemos planos de manutenção e suporte contínuo para garantir que seu site funcione perfeitamente.
                        </CollapsibleContent>
                    </Collapsible>
                </div>
            </div>
        </section>
    </div>

    <Chatbot />
</template>

