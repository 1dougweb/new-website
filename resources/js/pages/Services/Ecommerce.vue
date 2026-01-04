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
    serviceType: 'Desenvolvimento de Lojas Virtuais e E-commerce',
    provider: {
        '@type': 'Organization',
        name: 'Agência de Desenvolvimento Web',
        url: baseUrl,
    },
    areaServed: 'BR',
    description: 'Desenvolvimento de lojas virtuais completas. E-commerce com integração de pagamento e gestão de produtos.',
}));

const faqSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: [
        {
            '@type': 'Question',
            name: 'Quais formas de pagamento posso integrar?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Integramos com os principais gateways: Mercado Pago, PagSeguro, Stripe, PayPal, Pagar.me e outros. Também oferecemos integração com boleto bancário e PIX.',
            },
        },
        {
            '@type': 'Question',
            name: 'Como funciona o controle de estoque?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Desenvolvemos sistemas completos de gestão de estoque com controle de variações, alertas de reposição, histórico de movimentações e integração com sistemas de terceiros quando necessário.',
            },
        },
        {
            '@type': 'Question',
            name: 'A loja virtual é segura para transações?',
            acceptedAnswer: {
                '@type': 'Answer',
                text: 'Sim! Implementamos SSL/HTTPS, seguimos padrões PCI-DSS, utilizamos gateways de pagamento seguros e implementamos medidas de segurança para proteger dados dos clientes.',
            },
        },
    ],
}));
</script>

<template>
    <Head title="Lojas Virtuais e E-commerce - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Desenvolvimento de lojas virtuais completas. E-commerce com integração de pagamento e gestão de produtos."
        />
        <meta property="og:title" content="Lojas Virtuais e E-commerce - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Desenvolvimento de lojas virtuais completas. E-commerce com integração de pagamento e gestão de produtos."
        />
        <meta property="og:type" content="website" />
        <link rel="canonical" :href="`${baseUrl}/servicos/lojas-virtuais`" />
    </Head>

    <SchemaJsonLd :schema="serviceSchema" />
    <SchemaJsonLd :schema="faqSchema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <section class="container mx-auto px-4 py-20">
            <div class="mx-auto max-w-4xl">
                <h1 class="mb-6 text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                    Lojas Virtuais e E-commerce
                </h1>
                <p class="mb-8 text-xl text-neutral-600 dark:text-neutral-400">
                    Lojas virtuais completas com gestão de produtos, carrinho e pagamentos.
                </p>

                <div class="mb-12 grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Gestão de Produtos</CardTitle>
                            <CardDescription>
                                Sistema completo para gerenciar catálogo e estoque
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Pagamentos</CardTitle>
                            <CardDescription>
                                Integração com principais gateways de pagamento
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Carrinho Inteligente</CardTitle>
                            <CardDescription>
                                Experiência de compra otimizada e intuitiva
                            </CardDescription>
                        </CardHeader>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Painel Administrativo</CardTitle>
                            <CardDescription>
                                Controle total sobre pedidos e vendas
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
                                Quais formas de pagamento posso integrar?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Integramos com os principais gateways: Mercado Pago, PagSeguro, Stripe, PayPal, Pagar.me e outros. Também oferecemos integração com boleto bancário e PIX.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                Como funciona o controle de estoque?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Desenvolvemos sistemas completos de gestão de estoque com controle de variações, alertas de reposição, histórico de movimentações e integração com sistemas de terceiros quando necessário.
                        </CollapsibleContent>
                    </Collapsible>

                    <Collapsible>
                        <CollapsibleTrigger class="w-full rounded-lg border p-4 text-left hover:bg-neutral-50 dark:hover:bg-neutral-800">
                            <h3 class="font-semibold">
                                A loja virtual é segura para transações?
                            </h3>
                        </CollapsibleTrigger>
                        <CollapsibleContent class="px-4 pb-4 text-neutral-600 dark:text-neutral-400">
                            Sim! Implementamos SSL/HTTPS, seguimos padrões PCI-DSS, utilizamos gateways de pagamento seguros e implementamos medidas de segurança para proteger dados dos clientes.
                        </CollapsibleContent>
                    </Collapsible>
                </div>
            </div>
        </section>
    </div>

    <Chatbot />
</template>

