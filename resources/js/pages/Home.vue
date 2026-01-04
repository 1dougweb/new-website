<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import Chatbot from '@/components/Chatbot/Chatbot.vue';
import PublicHeader from '@/components/Header/PublicHeader.vue';
import PublicFooter from '@/components/Footer/PublicFooter.vue';
import MouseDots from '@/components/Hero/MouseDots.vue';
import CircuitBoard from '@/components/Circuit/CircuitBoard.vue';
import SchemaJsonLd from '@/components/Seo/SchemaJsonLd.vue';
import { computed, ref } from 'vue';
import { useScrollAnimation } from '@/composables/useScrollAnimation';
import { ShoppingCart, Settings, Globe, Image, Video, FileText, Star, Users } from 'lucide-vue-next';

const baseUrl = typeof window !== 'undefined' ? window.location.origin : '';

const organizationSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'Organization',
    name: 'Agência de Desenvolvimento Web',
    url: baseUrl,
    description: 'Agência especializada em desenvolvimento web: WordPress, Laravel, Vue.js, Nuxt.js, blogs e lojas virtuais.',
    sameAs: [],
}));

// Refs para animações de scroll
const benefit1Ref = ref<HTMLElement | null>(null);
const benefit2Ref = ref<HTMLElement | null>(null);
const benefit3Ref = ref<HTMLElement | null>(null);
const painelRef = ref<HTMLElement | null>(null);
const depoimentosRef = ref<HTMLElement | null>(null);
const planosRef = ref<HTMLElement | null>(null);
const diferencialRef = ref<HTMLElement | null>(null);

const benefit1 = useScrollAnimation(benefit1Ref, { threshold: 0.2 });
const benefit2 = useScrollAnimation(benefit2Ref, { threshold: 0.2 });
const benefit3 = useScrollAnimation(benefit3Ref, { threshold: 0.2 });
const painel = useScrollAnimation(painelRef, { threshold: 0.2 });
const depoimentos = useScrollAnimation(depoimentosRef, { threshold: 0.2 });
const planos = useScrollAnimation(planosRef, { threshold: 0.2 });
const diferencial = useScrollAnimation(diferencialRef, { threshold: 0.2 });
</script>



<template>
    <Head title="Home - Agência de Desenvolvimento Web">
        <meta
            name="description"
            content="Agência especializada em desenvolvimento web: WordPress, Laravel, Vue.js, Nuxt.js, blogs e lojas virtuais. Soluções personalizadas para seu negócio."
        />
        <meta property="og:title" content="Home - Agência de Desenvolvimento Web" />
        <meta
            property="og:description"
            content="Agência especializada em desenvolvimento web: WordPress, Laravel, Vue.js, Nuxt.js, blogs e lojas virtuais. Soluções personalizadas para seu negócio."
        />
        <meta property="og:type" content="website" />
        <meta property="og:url" :content="baseUrl" />
        <link rel="canonical" :href="baseUrl" />
    </Head>

    <SchemaJsonLd :schema="organizationSchema" />

    <PublicHeader />

    <div class="min-h-screen bg-gradient-to-b from-neutral-50 to-white dark:from-neutral-950 dark:to-neutral-900">
        <!-- Hero Section -->
        <section class="relative container mx-auto px-4 py-12 sm:py-16 md:py-20">
            <!-- Mouse Dots Effect -->
            <MouseDots />

            <div class="relative z-10 mx-auto max-w-6xl">
                <div class="mb-8 sm:mb-12 text-center">
                    <h1 class="mb-4 sm:mb-6 text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100 leading-tight">
                        Desenvolvimento Web de Alta Performance
                    </h1>
                    <p class="mb-6 sm:mb-8 text-base sm:text-lg md:text-xl text-neutral-600 dark:text-neutral-400 max-w-3xl mx-auto leading-relaxed px-2">
                        Criamos sites modernos, rápidos e otimizados para WordPress, Laravel, Vue.js, Nuxt.js, blogs e lojas virtuais.
                    </p>
                    <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-3 sm:gap-4 px-4">
                        <Button size="lg" class="text-base sm:text-lg w-full sm:w-auto" as-child>
                            <a href="#servicos">
                                Ver Serviços
                            </a>
                        </Button>
                        <Button size="lg" variant="outline" class="text-base sm:text-lg w-full sm:w-auto">
                            Fale Conosco
                        </Button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Circuit Board with Services -->
        <section id="servicos" class="border-t border-b border-neutral-200 dark:border-neutral-800 bg-neutral-100 dark:bg-neutral-900/50">
            <div class="container mx-auto px-4 py-12 sm:py-16">
                <h2 class="mb-8 sm:mb-12 text-center text-2xl sm:text-3xl font-bold text-neutral-900 dark:text-neutral-100 px-2">
                    Sua aplicação construída sobre uma base de ferramentas rápidas e de alto nível
                </h2>

                <!-- Circuit Board Animation -->
                <div class="relative mb-8 sm:mb-12 md:mb-16 flex items-center justify-center overflow-visible md:overflow-hidden -mx-4 md:mx-0">
                    <div class="w-full max-w-7xl mx-auto md:px-0">
                        <CircuitBoard />
                    </div>
                </div>

                <!-- Services Cards -->
                <div class="grid gap-4 sm:gap-6 md:grid-cols-3 mt-[-40px] sm:mt-[-50px] md:mt-[-65px] mx-auto max-w-7xl relative z-10">
                <Card class="transition-all hover:shadow-lg dark:hover:shadow-neutral-800">
                    <CardHeader>
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-lg bg-neutral-100 p-3 dark:bg-neutral-800">
                                <ShoppingCart class="h-6 w-6 text-neutral-900 dark:text-neutral-100" />
                            </div>
                            <CardTitle>Lojas Virtuais</CardTitle>
                        </div>
                        <CardDescription>
                            E-commerce completo e funcional. Plataformas de vendas online com gestão de produtos, carrinho, checkout e integração com gateways de pagamento.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" class="w-full" as-child>
                            <a href="/servicos/lojas-virtuais">
                                Saiba Mais
                            </a>
                        </Button>
                    </CardContent>
                </Card>

                <Card class="transition-all hover:shadow-lg dark:hover:shadow-neutral-800">
                    <CardHeader>
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-lg bg-neutral-100 p-3 dark:bg-neutral-800">
                                <Settings class="h-6 w-6 text-neutral-900 dark:text-neutral-100" />
                            </div>
                            <CardTitle>Sistemas</CardTitle>
                        </div>
                        <CardDescription>
                            Sistemas personalizados para gestão de negócios. Aplicações web robustas e escaláveis para automatizar processos e otimizar operações.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" class="w-full" as-child>
                            <a href="/servicos/laravel">
                                Saiba Mais
                            </a>
                        </Button>
                    </CardContent>
                </Card>

                <Card class="transition-all hover:shadow-lg dark:hover:shadow-neutral-800">
                    <CardHeader>
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-lg bg-neutral-100 p-3 dark:bg-neutral-800">
                                <Globe class="h-6 w-6 text-neutral-900 dark:text-neutral-100" />
                            </div>
                            <CardTitle>Websites</CardTitle>
                        </div>
                        <CardDescription>
                            Sites institucionais e corporativos modernos. Presença digital profissional com design responsivo, SEO otimizado e alta performance.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" class="w-full" as-child>
                            <a href="/servicos/wordpress">
                                Saiba Mais
                            </a>
                        </Button>
                    </CardContent>
                </Card>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="container mx-auto border-x border-dashed border-neutral-200 dark:border-neutral-800 py-20">
            <div class="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-8 mb-16">
                <div class="mx-auto max-w-7xl px-4">
                    <h2 class="text-center text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        Benefícios e Recursos
                    </h2>
                </div>
            </div>
            <div class="mx-auto max-w-7xl px-4">
                <div class="mx-auto max-w-full"></div>
                <!-- Benefit 1 -->
                <div
                    ref="benefit1Ref"
                    class="mb-20 grid gap-8 md:grid-cols-2 md:items-center"
                    :class="{
                        'opacity-0 translate-x-[-20px] transition-all duration-700 ease-out': !benefit1.isVisible,
                        'opacity-100 translate-x-0': benefit1.isVisible,
                    }"
                >
                    <div class="order-2 md:order-1">
                        <div class="aspect-video overflow-hidden rounded-lg bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-neutral-800 dark:to-neutral-900">
                            <div class="flex h-full items-center justify-center">
                                <div class="text-center">
                                    <div class="mb-4 text-6xl">🚀</div>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">Imagem ilustrativa</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="order-1 md:order-2">
                        <h3 class="mb-4 text-2xl font-bold text-neutral-900 dark:text-neutral-100">
                            Performance Otimizada
                        </h3>
                        <p class="mb-4 text-lg text-neutral-600 dark:text-neutral-400">
                            Desenvolvemos aplicações web de alta performance, otimizadas para velocidade e eficiência. Nossas soluções garantem tempos de carregamento rápidos e experiência fluida para seus usuários.
                        </p>
                        <ul class="space-y-2 text-neutral-700 dark:text-neutral-300">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>Otimização de código e assets</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>Lazy loading e code splitting</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>Cache inteligente e CDN</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Benefit 2 -->
                <div
                    ref="benefit2Ref"
                    class="mb-20 grid gap-8 md:grid-cols-2 md:items-center"
                    :class="{
                        'opacity-0 translate-x-[20px] transition-all duration-700 ease-out': !benefit2.isVisible,
                        'opacity-100 translate-x-0': benefit2.isVisible,
                    }"
                >
                    <div>
                        <h3 class="mb-4 text-2xl font-bold text-neutral-900 dark:text-neutral-100">
                            Design Moderno e Responsivo
                        </h3>
                        <p class="mb-4 text-lg text-neutral-600 dark:text-neutral-400">
                            Criamos interfaces modernas e totalmente responsivas que funcionam perfeitamente em todos os dispositivos. Design pensado para proporcionar a melhor experiência do usuário.
                        </p>
                        <ul class="space-y-2 text-neutral-700 dark:text-neutral-300">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>Mobile-first approach</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>UI/UX otimizado</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>Dark mode nativo</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <div class="aspect-video overflow-hidden rounded-lg bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-neutral-800 dark:to-neutral-900">
                            <div class="flex h-full items-center justify-center">
                                <div class="text-center">
                                    <div class="mb-4 text-6xl">🎨</div>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">Imagem ilustrativa</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Benefit 3 -->
                <div
                    ref="benefit3Ref"
                    class="grid gap-8 md:grid-cols-2 md:items-center"
                    :class="{
                        'opacity-0 translate-x-[-20px] transition-all duration-700 ease-out': !benefit3.isVisible,
                        'opacity-100 translate-x-0': benefit3.isVisible,
                    }"
                >
                    <div class="order-2 md:order-1">
                        <div class="aspect-video overflow-hidden rounded-lg bg-gradient-to-br from-neutral-100 to-neutral-200 dark:from-neutral-800 dark:to-neutral-900">
                            <div class="flex h-full items-center justify-center">
                                <div class="text-center">
                                    <div class="mb-4 text-6xl">🔒</div>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">Imagem ilustrativa</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="order-1 md:order-2">
                        <h3 class="mb-4 text-2xl font-bold text-neutral-900 dark:text-neutral-100">
                            Segurança e Confiabilidade
                        </h3>
                        <p class="mb-4 text-lg text-neutral-600 dark:text-neutral-400">
                            Priorizamos a segurança em todas as nossas soluções. Implementamos as melhores práticas de segurança e garantimos que seus dados estejam sempre protegidos.
                        </p>
                        <ul class="space-y-2 text-neutral-700 dark:text-neutral-300">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>SSL/HTTPS obrigatório</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>Backup automático</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                <span>Monitoramento 24/7</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Painel Gerenciável Section -->
        <section class="container mx-auto border-x border-dashed border-neutral-200 dark:border-neutral-800 py-20">
            <div class="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-8 mb-16">
                <div class="mx-auto max-w-7xl px-4">
                    <h2 class="text-center text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        Painel Gerenciável
                    </h2>
                </div>
            </div>
            <div class="mx-auto max-w-7xl px-4">
                <div
                    ref="painelRef"
                    class="grid gap-8 md:grid-cols-2 md:items-center"
                    :class="{
                        'opacity-0 translate-y-[20px] transition-all duration-700 ease-out': !painel.isVisible,
                        'opacity-100 translate-y-0': painel.isVisible,
                    }"
                >
                    <div class="order-2 md:order-1">
                        <h3 class="mb-4 text-2xl font-bold text-neutral-900 dark:text-neutral-100">
                            Controle Total do Seu Site
                        </h3>
                        <p class="mb-6 text-lg text-neutral-600 dark:text-neutral-400">
                            Desenvolvemos sites profissionais gerenciáveis que permitem que você tenha total controle sobre o conteúdo da sua página. Isso significa que você mesmo poderá fazer atualizações sempre que quiser — sem depender de ninguém.
                        </p>
                        <p class="mb-6 text-lg text-neutral-600 dark:text-neutral-400">
                            Nosso painel administrativo intuitivo permite adicionar ou editar textos, imagens, vídeos e até criar novas páginas, de forma simples e rápida.
                        </p>
                        <p class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">
                            Você mesmo poderá alimentar o site com:
                        </p>
                    </div>
                    <div class="order-1 md:order-2 grid gap-4 grid-cols-1 sm:grid-cols-3">
                        <div class="flex flex-col items-center gap-3 rounded-lg border border-neutral-200 bg-neutral-50 p-6 dark:border-neutral-800 dark:bg-neutral-900/50">
                            <div class="rounded-full bg-blue-100 p-4 dark:bg-blue-900/30">
                                <Image class="h-8 w-8 text-blue-600 dark:text-blue-400" />
                            </div>
                            <h4 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Fotos</h4>
                            <p class="text-center text-sm text-neutral-600 dark:text-neutral-400">
                                Adicione e gerencie imagens facilmente
                            </p>
                        </div>
                        <div class="flex flex-col items-center gap-3 rounded-lg border border-neutral-200 bg-neutral-50 p-6 dark:border-neutral-800 dark:bg-neutral-900/50">
                            <div class="rounded-full bg-purple-100 p-4 dark:bg-purple-900/30">
                                <Video class="h-8 w-8 text-purple-600 dark:text-purple-400" />
                            </div>
                            <h4 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Vídeos</h4>
                            <p class="text-center text-sm text-neutral-600 dark:text-neutral-400">
                                Incorpore vídeos do YouTube ou Vimeo
                            </p>
                        </div>
                        <div class="flex flex-col items-center gap-3 rounded-lg border border-neutral-200 bg-neutral-50 p-6 dark:border-neutral-800 dark:bg-neutral-900/50">
                            <div class="rounded-full bg-green-100 p-4 dark:bg-green-900/30">
                                <FileText class="h-8 w-8 text-green-600 dark:text-green-400" />
                            </div>
                            <h4 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Textos</h4>
                            <p class="text-center text-sm text-neutral-600 dark:text-neutral-400">
                                Edite conteúdos com editor visual
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Clientes e Avaliações Section -->
        <section class="container mx-auto border-x border-dashed border-neutral-200 dark:border-neutral-800 py-20 bg-neutral-50 dark:bg-neutral-900/30">
            <div class="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-8 mb-16">
                <div class="mx-auto max-w-7xl px-4">
                    <h2 class="text-center text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        Clientes e Avaliações
                    </h2>
                </div>
            </div>
            <div class="mx-auto max-w-7xl px-4">
                <p class="mb-12 text-center text-lg text-neutral-600 dark:text-neutral-400">
                    Temos clientes satisfeitos espalhados pelo Brasil inteiro.
                </p>
                <div
                    ref="depoimentosRef"
                    class="grid gap-6 md:grid-cols-2 lg:grid-cols-3"
                    :class="{
                        'opacity-0 translate-y-[20px] transition-all duration-700 ease-out': !depoimentos.isVisible,
                        'opacity-100 translate-y-0': depoimentos.isVisible,
                    }"
                >
                    <Card class="transition-all hover:shadow-lg dark:hover:shadow-neutral-800">
                        <CardHeader>
                            <div class="mb-4 flex items-center gap-1">
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                            </div>
                            <CardDescription class="text-base text-neutral-700 dark:text-neutral-300">
                                "Com a agência, tivemos um upgrade incrível do nosso site. Todo o processo de desenvolvimento foi extremamente simplificado, mas sem deixar de atender todas as nossas demandas."
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-blue-400 to-blue-600 text-white">
                                    <Users class="h-6 w-6" />
                                </div>
                                <div>
                                    <p class="font-semibold text-neutral-900 dark:text-neutral-100">Daniele Neves</p>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">Aldanth</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card class="transition-all hover:shadow-lg dark:hover:shadow-neutral-800">
                        <CardHeader>
                            <div class="mb-4 flex items-center gap-1">
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                            </div>
                            <CardDescription class="text-base text-neutral-700 dark:text-neutral-300">
                                "Estamos muito satisfeitos com todo o processo de criação de site. A equipe foi sempre muito atenciosa, com bons prazos e entregas de qualidade."
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-purple-400 to-purple-600 text-white">
                                    <Users class="h-6 w-6" />
                                </div>
                                <div>
                                    <p class="font-semibold text-neutral-900 dark:text-neutral-100">Essential</p>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">Cliente Satisfeito</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card class="transition-all hover:shadow-lg dark:hover:shadow-neutral-800">
                        <CardHeader>
                            <div class="mb-4 flex items-center gap-1">
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                                <Star class="h-5 w-5 fill-yellow-400 text-yellow-400" />
                            </div>
                            <CardDescription class="text-base text-neutral-700 dark:text-neutral-300">
                                "Profissionalismo e qualidade excepcionais. O site superou nossas expectativas e o suporte pós-entrega é impecável. Recomendo sem hesitação!"
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-green-400 to-green-600 text-white">
                                    <Users class="h-6 w-6" />
                                </div>
                                <div>
                                    <p class="font-semibold text-neutral-900 dark:text-neutral-100">Tech Solutions</p>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">Empresa de Tecnologia</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>

        <!-- Nossos Planos Section -->
        <section class="container mx-auto border-x border-dashed border-neutral-200 dark:border-neutral-800 py-20">
            <div class="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-8 mb-16">
                <div class="mx-auto max-w-7xl px-4">
                    <h2 class="text-center text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        Nossos Planos
                    </h2>
                </div>
            </div>
            <div class="mx-auto max-w-7xl px-4">
                <div
                    ref="planosRef"
                    class="grid gap-8 md:grid-cols-2"
                    :class="{
                        'opacity-0 translate-y-[20px] transition-all duration-700 ease-out': !planos.isVisible,
                        'opacity-100 translate-y-0': planos.isVisible,
                    }"
                >
                    <Card class="transition-all hover:shadow-xl dark:hover:shadow-neutral-800">
                        <CardHeader>
                            <CardTitle class="mb-2 text-2xl">Site Expresso</CardTitle>
                            <CardDescription class="text-base">
                                Site entregue em até 5 dias, feito a partir de um modelo de layout.
                            </CardDescription>
                            <div class="mt-4">
                                <span class="text-3xl font-bold text-neutral-900 dark:text-neutral-100">A partir de</span>
                                <div class="mt-2">
                                    <span class="text-4xl font-bold text-neutral-900 dark:text-neutral-100">R$ 609</span>
                                </div>
                                <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
                                    + Hospedagem e suporte mensal
                                </p>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <ul class="mb-6 space-y-3 text-neutral-700 dark:text-neutral-300">
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Criação de site profissional com modelo de layout</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Site responsivo (desktop, tablet, celular)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>One page ou Multipage</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Editor visual de arrasta e solta</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Google friendly</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Formulários simples</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Conformidade com a LGPD</span>
                                </li>
                            </ul>
                            <Button class="w-full" size="lg">
                                Peça um Orçamento
                            </Button>
                        </CardContent>
                    </Card>

                    <Card class="transition-all hover:shadow-xl dark:hover:shadow-neutral-800 border-2 border-neutral-300 dark:border-neutral-700">
                        <CardHeader>
                            <CardTitle class="mb-2 text-2xl">Site Sob Medida</CardTitle>
                            <CardDescription class="text-base">
                                Site feito de forma artesanal, com layout do zero e gestor de projeto exclusivo.
                            </CardDescription>
                            <div class="mt-4">
                                <span class="text-3xl font-bold text-neutral-900 dark:text-neutral-100">Sob</span>
                                <div class="mt-2">
                                    <span class="text-4xl font-bold text-neutral-900 dark:text-neutral-100">Orçamento</span>
                                </div>
                                <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
                                    Pagamento único
                                </p>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <ul class="mb-6 space-y-3 text-neutral-700 dark:text-neutral-300">
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Criação de site profissional com layout sob medida</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Site Responsivo (desktop, tablet, celular)</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Todos os tipos de sites</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Integrações customizadas</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Otimização SEO para Google</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Formulários inteligentes</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Treinamento para uso do site</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 text-green-600 dark:text-green-400">✓</span>
                                    <span>Conformidade com a LGPD</span>
                                </li>
                            </ul>
                            <Button class="w-full" size="lg" variant="default">
                                Peça um Orçamento
                            </Button>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>

        <!-- Por que escolher nossa agência Section -->
        <section class="container mx-auto border-x border-dashed border-neutral-200 dark:border-neutral-800 py-20 bg-neutral-50 dark:bg-neutral-900/30">
            <div class="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-8 mb-12">
                <div class="mx-auto max-w-4xl px-4">
                    <h2 class="text-center text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                        Por que escolher nossa agência?
                    </h2>
                </div>
            </div>
            <div class="mx-auto max-w-4xl px-4">
                <div
                    ref="diferencialRef"
                    class="text-center"
                    :class="{
                        'opacity-0 translate-y-[20px] transition-all duration-700 ease-out': !diferencial.isVisible,
                        'opacity-100 translate-y-0': diferencial.isVisible,
                    }"
                >
                    <p class="mb-6 text-lg leading-relaxed text-neutral-700 dark:text-neutral-300">
                        Criar um site sozinho até parece uma boa ideia... até você perceber que perdeu três semanas escolhendo um template, mais um mês brigando com plugins e, no fim, o site ainda demora 10 segundos para carregar.
                    </p>
                    <p class="mb-6 text-lg leading-relaxed text-neutral-700 dark:text-neutral-300">
                        Ao contratar uma agência especializada em desenvolvimento de sites, você ganha tempo para focar no seu negócio enquanto nosso time cuida de tudo: design, programação, SEO, integrações e até automações!
                    </p>
                    <p class="mb-8 text-lg leading-relaxed text-neutral-700 dark:text-neutral-300">
                        E não para por aí: um site profissional abre espaço para integrações e automações que fazem o trabalho pesado por você e aumentam seus resultados.
                    </p>
                    <div class="grid gap-6 md:grid-cols-2">
                        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-800 dark:bg-neutral-900/50">
                            <h3 class="mb-3 text-xl font-semibold text-neutral-900 dark:text-neutral-100">
                                Integrações Inteligentes
                            </h3>
                            <p class="text-neutral-600 dark:text-neutral-400">
                                Imagine receber leads do formulário e eles já entrarem direto no seu CRM — como RD Station, HubSpot ou Pipedrive — prontos para o time comercial agir.
                            </p>
                        </div>
                        <div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-800 dark:bg-neutral-900/50">
                            <h3 class="mb-3 text-xl font-semibold text-neutral-900 dark:text-neutral-100">
                                Automações Avançadas
                            </h3>
                            <p class="text-neutral-600 dark:text-neutral-400">
                                Integramos gateways de pagamento como Pix, PagSeguro e Mercado Pago, calculamos frete automático e sincronizamos loja física e virtual.
                            </p>
                        </div>
                    </div>
                    <p class="mt-8 text-lg font-semibold text-neutral-900 dark:text-neutral-100">
                        Mais do que simplesmente "fazer um site", criamos uma presença digital profissional que conversa com todos os seus sistemas e trabalha para você 24 horas por dia.
                    </p>
                    <div class="mt-8 flex flex-col items-center gap-4 sm:flex-row sm:justify-center">
                        <div class="text-center">
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">Contrato assinado e pagamento facilitado!</p>
                            <p class="mt-1 text-sm font-medium text-neutral-900 dark:text-neutral-100">Trabalhamos com contrato assinado e pagamentos parcelados via boleto bancário.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <PublicFooter />

    <!-- Chatbot -->
    <Chatbot />
</template>

