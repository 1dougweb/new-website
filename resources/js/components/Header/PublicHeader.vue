<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { home, login, register, logout } from '@/routes';
import { edit } from '@/routes/profile';
import { useWindowScroll } from '@vueuse/core';
import { Menu, X, Home, Info, Briefcase, Image, Mail, Globe, ShoppingCart, Settings, Search, TrendingUp, ChevronDown, LogOut, User } from 'lucide-vue-next';
import { Sheet, SheetContent } from '@/components/ui/sheet';
import { useInitials } from '@/composables/useInitials';
import { router } from '@inertiajs/vue3';
import SearchModal from '@/components/Search/SearchModal.vue';
import { useSearch } from '@/composables/useSearch';
import { urlIsActive, toUrl } from '@/lib/utils';

const { y } = useWindowScroll();
const isScrolled = computed(() => y.value > 50);
const isMenuOpen = ref(false);
const isServicesOpen = ref(false);
const { getInitials } = useInitials();

const page = usePage();
const user = computed(() => page.props.auth?.user);
const { open: openSearch } = useSearch();

// Menu items principais
const mainNavItems = [
    { href: '/', label: 'Home', icon: Home },
    { href: '/sobre', label: 'Sobre', icon: Info },
    { href: '/showcase', label: 'Showcase', icon: Image },
    { href: '/contato', label: 'Contato', icon: Mail },
];

// Serviços com submenu
const servicesItems = [
    { href: '/servicos/wordpress', label: 'Criação de sites', icon: Globe, description: 'Sites modernos e responsivos' },
    { href: '/servicos/lojas-virtuais', label: 'e-Commerce', icon: ShoppingCart, description: 'Lojas virtuais completas' },
    { href: '/servicos/laravel', label: 'Sistemas', icon: Settings, description: 'Sistemas personalizados' },
    { href: '/servicos/blogs', label: 'Otimização SEO', icon: Search, description: 'Melhore seu posicionamento' },
    { href: '/servicos/vuejs', label: 'Gestão de tráfego', icon: TrendingUp, description: 'Aumente suas conversões' },
];

// Função para verificar se um link está ativo
const isActive = (href: string) => {
    const currentUrl = page.url;
    const hrefUrl = toUrl(href);

    // Se for a página inicial, só destaca se for exatamente "/"
    if (hrefUrl === '/') {
        return currentUrl === '/';
    }

    // Para outras páginas, verifica se corresponde exatamente ou começa com o href
    return currentUrl === hrefUrl || currentUrl.startsWith(hrefUrl + '/');
};

// Verificar se estamos em uma página de serviços
const isServicesActive = computed(() => {
    const currentUrl = page.url;
    return servicesItems.some(service =>
        currentUrl === toUrl(service.href) || currentUrl.startsWith(toUrl(service.href) + '/')
    );
});

const toggleMenu = () => {
    isMenuOpen.value = !isMenuOpen.value;
};

const closeMenu = () => {
    isMenuOpen.value = false;
};

const handleLogout = () => {
    router.flushAll();
    closeMenu();
};
</script>

<template>
    <!-- Header inicial (sem sombra) -->
    <Transition
        enter-active-class="transition-all duration-400 ease-out delay-200"
        enter-from-class="opacity-0 -translate-y-full"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition-all duration-300 ease-in"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 -translate-y-full"
    >
        <header
            v-if="!isScrolled"
            class="fixed top-0 left-0 right-0 z-50 border bg-white/80 dark:bg-neutral-950/95 backdrop-blur-sm"
        >
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-8 px-4 py-4">
                <Link :href="home()" class="text-xl font-bold">
                    <!-- Logo preto (light mode) -->
                    <svg
                        class="block dark:hidden h-3 w-auto sm:h-4 md:h-5"
                        viewBox="0 0 237 23"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="xMidYMid meet"
                    >
                        <g clip-path="url(#clip0_8_4)">
                            <path
                                d="M3.79054 4.89618C3.79054 4.12931 4.24101 3.64667 5.10441 3.64667C5.77475 3.64667 6.16087 3.93625 6.45046 4.57442L12.7517 18.3674C13.6473 20.8289 15.0255 22.368 18.034 22.368C21.3589 22.368 22.9945 20.4803 22.9945 17.6327V0.386117H19.187V17.4718C19.187 18.2065 18.7097 18.6892 17.9053 18.6892C17.2028 18.6892 16.7845 18.303 16.5271 17.7936L10.2258 4.00061C9.33025 1.53911 7.9842 0 4.9757 0C1.61863 0 0.0151672 1.88769 0.0151672 4.70313V21.9819H3.79054V4.89618ZM28.1696 0.386117V21.9819H31.9449V0.386117H28.1696ZM46.1187 0.386117C39.8496 0.386117 36.3585 3.93625 36.3585 11.2028C36.3585 18.4317 39.8121 21.9872 46.1187 21.9872H54.4685V18.2119H46.1187C41.925 18.2119 40.1338 16.1311 40.1338 11.2028C40.1338 6.24223 41.9572 4.16149 46.1187 4.16149H54.4685V0.386117H46.1187ZM65.4138 0.386117C60.3246 0.386117 58.1848 2.81544 58.1848 6.27441C58.1848 8.63938 59.2091 10.3072 61.2255 11.1384C59.2413 11.9696 58.1205 13.6321 58.1205 16.099C58.1205 19.456 60.2012 21.9872 65.3173 21.9872H76.2626V18.2119H65.3173C63.1078 18.2119 62.0514 17.1876 62.0514 15.493C62.0514 13.734 63.1722 12.8706 65.3441 12.8706H76.0642V9.44915H65.4406C63.2634 9.44915 62.1479 8.6501 62.1479 6.89112C62.1479 5.22867 63.14 4.17221 65.4138 4.17221H76.2305V0.396843H65.4138V0.386117ZM91.4928 0.386117C90.2755 0.386117 89.7017 0.959931 89.7017 2.1451V20.2229C89.7017 21.4081 90.2755 21.9819 91.4928 21.9819H99.1079C105.441 21.9819 108.836 18.4639 108.836 11.1974C108.836 3.90408 105.415 0.380755 99.1079 0.380755H91.4928V0.386117ZM93.477 4.54761C93.477 4.25802 93.6057 4.16149 93.8953 4.16149H99.1133C103.307 4.16149 105.066 6.24223 105.066 11.1706C105.066 16.1311 103.307 18.2119 99.1133 18.2119H93.8953C93.6057 18.2119 93.477 18.1153 93.477 17.8258V4.54761ZM119.717 0.386117C114.628 0.386117 112.488 2.81544 112.488 6.27441C112.488 8.63938 113.512 10.3072 115.529 11.1384C113.544 11.9696 112.424 13.6321 112.424 16.099C112.424 19.456 114.504 21.9872 119.62 21.9872H130.566V18.2119H119.62C117.411 18.2119 116.355 17.1876 116.355 15.493C116.355 13.734 117.475 12.8706 119.647 12.8706H130.367V9.44915H119.744C117.566 9.44915 116.451 8.6501 116.451 6.89112C116.451 5.22867 117.443 4.17221 119.717 4.17221H130.534V0.396843H119.717V0.386117ZM141.184 0.386117C136.384 0.386117 134.464 3.0085 134.464 6.59081C134.464 9.59931 135.811 12.8277 141.57 12.8277H146.595C149.25 12.8277 149.984 14.1094 149.984 15.5144C149.984 17.0803 149.057 18.2011 147.008 18.2011H134.851V21.9765H146.879C151.808 21.9765 153.76 19.2898 153.76 15.6431C153.76 12.5381 152.381 9.27754 146.498 9.27754H141.441C138.916 9.27754 138.24 8.02803 138.24 6.71952C138.24 5.21795 139.103 4.16149 141.055 4.16149H152.124V0.386117H141.179H141.184ZM157.948 0.386117V21.9819H161.723V0.386117H157.948ZM175.897 0.386117C169.628 0.386117 166.137 3.93625 166.137 11.2028C166.137 18.4317 169.59 21.9872 175.897 21.9872H179.227C184.059 21.9872 185.947 19.0109 185.947 15.2356C185.947 11.4924 184.059 9.12203 180.219 9.12203H175.034V12.4201H179.833C181.592 12.4201 182.488 13.4444 182.488 15.1712C182.488 16.9302 181.592 18.2119 179.479 18.2119H175.897C171.703 18.2119 169.912 16.1311 169.912 11.2028C169.912 6.24223 171.736 4.16149 175.897 4.16149H184.794V0.386117H175.897ZM194.007 4.89618C194.007 4.12931 194.457 3.64667 195.321 3.64667C195.991 3.64667 196.377 3.93625 196.667 4.57442L202.968 18.3674C203.864 20.8289 205.242 22.368 208.25 22.368C211.575 22.368 213.211 20.4803 213.211 17.6327V0.386117H209.403V17.4718C209.403 18.2065 208.926 18.6892 208.122 18.6892C207.419 18.6892 207.001 18.303 206.744 17.7936L200.442 4.00061C199.547 1.53911 198.201 0 195.192 0C191.835 0 190.232 1.88769 190.232 4.70313V21.9819H194.007V4.89618ZM224.113 0.386117C219.314 0.386117 217.394 3.0085 217.394 6.59081C217.394 9.59931 218.74 12.8277 224.5 12.8277H229.524C232.179 12.8277 232.914 14.1094 232.914 15.5144C232.914 17.0803 231.986 18.2011 229.937 18.2011H217.78V21.9765H229.809C234.737 21.9765 236.689 19.2898 236.689 15.6431C236.689 12.5381 235.311 9.27754 229.428 9.27754H224.371C221.845 9.27754 221.169 8.02803 221.169 6.71952C221.169 5.21795 222.033 4.16149 223.985 4.16149H235.053V0.386117H224.108H224.113Z"
                                fill="black"
                            />
                        </g>
                        <defs>
                            <clipPath id="clip0_8_4">
                                <rect width="236.704" height="22.368" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <!-- Logo branco (dark mode) -->
                    <svg
                        class="hidden dark:block h-3 w-auto sm:h-4 md:h-5"
                        viewBox="0 0 237 23"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="xMidYMid meet"
                    >
                        <g clip-path="url(#clip0_8_4_dark)">
                            <path
                                d="M3.79054 4.89618C3.79054 4.12931 4.24101 3.64667 5.10441 3.64667C5.77475 3.64667 6.16087 3.93625 6.45046 4.57442L12.7517 18.3674C13.6473 20.8289 15.0255 22.368 18.034 22.368C21.3589 22.368 22.9945 20.4803 22.9945 17.6327V0.386117H19.187V17.4718C19.187 18.2065 18.7097 18.6892 17.9053 18.6892C17.2028 18.6892 16.7845 18.303 16.5271 17.7936L10.2258 4.00061C9.33025 1.53911 7.9842 0 4.9757 0C1.61863 0 0.0151672 1.88769 0.0151672 4.70313V21.9819H3.79054V4.89618ZM28.1696 0.386117V21.9819H31.9449V0.386117H28.1696ZM46.1187 0.386117C39.8496 0.386117 36.3585 3.93625 36.3585 11.2028C36.3585 18.4317 39.8121 21.9872 46.1187 21.9872H54.4685V18.2119H46.1187C41.925 18.2119 40.1338 16.1311 40.1338 11.2028C40.1338 6.24223 41.9572 4.16149 46.1187 4.16149H54.4685V0.386117H46.1187ZM65.4138 0.386117C60.3246 0.386117 58.1848 2.81544 58.1848 6.27441C58.1848 8.63938 59.2091 10.3072 61.2255 11.1384C59.2413 11.9696 58.1205 13.6321 58.1205 16.099C58.1205 19.456 60.2012 21.9872 65.3173 21.9872H76.2626V18.2119H65.3173C63.1078 18.2119 62.0514 17.1876 62.0514 15.493C62.0514 13.734 63.1722 12.8706 65.3441 12.8706H76.0642V9.44915H65.4406C63.2634 9.44915 62.1479 8.6501 62.1479 6.89112C62.1479 5.22867 63.14 4.17221 65.4138 4.17221H76.2305V0.396843H65.4138V0.386117ZM91.4928 0.386117C90.2755 0.386117 89.7017 0.959931 89.7017 2.1451V20.2229C89.7017 21.4081 90.2755 21.9819 91.4928 21.9819H99.1079C105.441 21.9819 108.836 18.4639 108.836 11.1974C108.836 3.90408 105.415 0.380755 99.1079 0.380755H91.4928V0.386117ZM93.477 4.54761C93.477 4.25802 93.6057 4.16149 93.8953 4.16149H99.1133C103.307 4.16149 105.066 6.24223 105.066 11.1706C105.066 16.1311 103.307 18.2119 99.1133 18.2119H93.8953C93.6057 18.2119 93.477 18.1153 93.477 17.8258V4.54761ZM119.717 0.386117C114.628 0.386117 112.488 2.81544 112.488 6.27441C112.488 8.63938 113.512 10.3072 115.529 11.1384C113.544 11.9696 112.424 13.6321 112.424 16.099C112.424 19.456 114.504 21.9872 119.62 21.9872H130.566V18.2119H119.62C117.411 18.2119 116.355 17.1876 116.355 15.493C116.355 13.734 117.475 12.8706 119.647 12.8706H130.367V9.44915H119.744C117.566 9.44915 116.451 8.6501 116.451 6.89112C116.451 5.22867 117.443 4.17221 119.717 4.17221H130.534V0.396843H119.717V0.386117ZM141.184 0.386117C136.384 0.386117 134.464 3.0085 134.464 6.59081C134.464 9.59931 135.811 12.8277 141.57 12.8277H146.595C149.25 12.8277 149.984 14.1094 149.984 15.5144C149.984 17.0803 149.057 18.2011 147.008 18.2011H134.851V21.9765H146.879C151.808 21.9765 153.76 19.2898 153.76 15.6431C153.76 12.5381 152.381 9.27754 146.498 9.27754H141.441C138.916 9.27754 138.24 8.02803 138.24 6.71952C138.24 5.21795 139.103 4.16149 141.055 4.16149H152.124V0.386117H141.179H141.184ZM157.948 0.386117V21.9819H161.723V0.386117H157.948ZM175.897 0.386117C169.628 0.386117 166.137 3.93625 166.137 11.2028C166.137 18.4317 169.59 21.9872 175.897 21.9872H179.227C184.059 21.9872 185.947 19.0109 185.947 15.2356C185.947 11.4924 184.059 9.12203 180.219 9.12203H175.034V12.4201H179.833C181.592 12.4201 182.488 13.4444 182.488 15.1712C182.488 16.9302 181.592 18.2119 179.479 18.2119H175.897C171.703 18.2119 169.912 16.1311 169.912 11.2028C169.912 6.24223 171.736 4.16149 175.897 4.16149H184.794V0.386117H175.897ZM194.007 4.89618C194.007 4.12931 194.457 3.64667 195.321 3.64667C195.991 3.64667 196.377 3.93625 196.667 4.57442L202.968 18.3674C203.864 20.8289 205.242 22.368 208.25 22.368C211.575 22.368 213.211 20.4803 213.211 17.6327V0.386117H209.403V17.4718C209.403 18.2065 208.926 18.6892 208.122 18.6892C207.419 18.6892 207.001 18.303 206.744 17.7936L200.442 4.00061C199.547 1.53911 198.201 0 195.192 0C191.835 0 190.232 1.88769 190.232 4.70313V21.9819H194.007V4.89618ZM224.113 0.386117C219.314 0.386117 217.394 3.0085 217.394 6.59081C217.394 9.59931 218.74 12.8277 224.5 12.8277H229.524C232.179 12.8277 232.914 14.1094 232.914 15.5144C232.914 17.0803 231.986 18.2011 229.937 18.2011H217.78V21.9765H229.809C234.737 21.9765 236.689 19.2898 236.689 15.6431C236.689 12.5381 235.311 9.27754 229.428 9.27754H224.371C221.845 9.27754 221.169 8.02803 221.169 6.71952C221.169 5.21795 222.033 4.16149 223.985 4.16149H235.053V0.386117H224.108H224.113Z"
                                fill="white"
                            />
                        </g>
                        <defs>
                            <clipPath id="clip0_8_4_dark">
                                <rect width="236.704" height="22.368" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </Link>

                <!-- Menu Desktop -->

                <nav class="hidden items-center gap-1 md:flex">

                    <!-- Search Button -->
                    <Button
                        variant="ghost"
                        size="sm"
                        class="hidden md:flex items-center gap-2 text-neutral-600 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-100 cursor-pointer"
                        @click="openSearch()"
                    >
                        <Search class="h-4 w-4" />
                        <span class="text-sm">Buscar</span>
                        <kbd class="pointer-events-none hidden h-5 select-none items-center gap-1 rounded border bg-neutral-100 px-1.5 font-mono text-[10px] font-medium text-neutral-500 opacity-100 sm:flex dark:bg-neutral-800 dark:text-neutral-400">
                            <span class="text-xs">⌘</span>K
                        </kbd>
                    </Button>

                    <Link
                        v-for="item in mainNavItems"
                        :key="item.href"
                        :href="item.href"
                        :class="[
                            'group flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-all',
                            isActive(item.href)
                                ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                                : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-neutral-100'
                        ]"
                    >
                        <component :is="item.icon" class="h-4 w-4 transition-transform group-hover:scale-110" />
                        <span>{{ item.label }}</span>
                    </Link>

                    <!-- Dropdown Serviços -->
                    <DropdownMenu v-model:open="isServicesOpen">
                        <DropdownMenuTrigger
                            as-child
                            :class="[
                                'group flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-all',
                                isServicesActive
                                    ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                                    : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-neutral-100'
                            ]"
                        >
                            <button class="flex items-center gap-1.5">
                                <Briefcase class="h-4 w-4 transition-transform group-hover:scale-110" />
                                <span>Serviços</span>
                                <ChevronDown
                                    class="h-3.5 w-3.5 transition-transform duration-200"
                                    :class="{ 'rotate-180': isServicesOpen }"
                                />
                            </button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent
                            align="end"
                            class="w-[500px] p-4 bg-white/95 dark:bg-neutral-950/95 backdrop-blur-md border border-neutral-200/50 dark:border-neutral-800/50 shadow-xl"
                        >
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <Link
                                    v-for="service in servicesItems"
                                    :key="service.href"
                                    :href="service.href"
                                    class="group flex items-start gap-3 rounded-lg p-3 transition-all hover:bg-neutral-100 dark:hover:bg-neutral-800/50"
                                    @click="isServicesOpen = false"
                                >
                                    <div class="mt-0.5 rounded-lg bg-neutral-100 p-2 transition-all group-hover:bg-neutral-200 dark:bg-neutral-800 dark:group-hover:bg-neutral-700">
                                        <component :is="service.icon" class="h-5 w-5 text-neutral-700 dark:text-neutral-300" />
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-neutral-900 dark:text-neutral-100">
                                            {{ service.label }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-neutral-600 dark:text-neutral-400">
                                            {{ service.description }}
                                        </p>
                                    </div>
                                </Link>
                            </div>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <div class="hidden md:block">
                        <Button size="sm" variant="outline" class="rounded-full">
                            Orçamento
                        </Button>
                    </div>
                </nav>

                <!-- Menu Hamburger Mobile -->
                <Button
                    variant="ghost"
                    size="icon"
                    class="md:hidden"
                    @click="toggleMenu"
                >
                    <Menu class="h-6 w-6" />
                </Button>
            </div>

        </header>
    </Transition>

    <!-- Header após scroll (com border rounded full e transparência) -->
    <Transition
        enter-active-class="transition-all duration-500 ease-out delay-200"
        enter-from-class="opacity-0 translate-y-[-20px] scale-95"
        enter-to-class="opacity-100 translate-y-0 scale-100"
        leave-active-class="transition-all duration-300 ease-in"
        leave-from-class="opacity-100 translate-y-0 scale-100"
        leave-to-class="opacity-0 translate-y-[-20px] scale-95"
    >
        <header
            v-if="isScrolled"
            class="fixed top-4 left-1/2 z-50 -translate-x-1/2 transform mx-auto w-full max-w-7xl"
        >
            <div
                class="flex items-center justify-between gap-8 rounded-full border border-neutral-200/50 bg-white/70 backdrop-blur-md px-4 py-3 dark:border-neutral-800/50 dark:bg-neutral-950/80"
            >
                <Link :href="home()" class="text-xl font-bold">
                    <!-- Logo preto (light mode) -->
                    <svg
                        class="block dark:hidden h-3 w-auto sm:h-4"
                        viewBox="0 0 138 13"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="xMidYMid meet"
                    >
                        <g clip-path="url(#clip0_8_4_scrolled)">
                            <path
                                d="M2.20991 2.8456C2.20991 2.3999 2.47254 2.1194 2.97591 2.1194C3.36672 2.1194 3.59183 2.2877 3.76066 2.65859L7.43431 10.6749C7.95644 12.1055 8.75995 13 10.5139 13C12.4524 13 13.4059 11.9029 13.4059 10.2479V0.224407H11.1861V10.1544C11.1861 10.5814 10.9079 10.8619 10.4389 10.8619C10.0293 10.8619 9.78545 10.6375 9.63538 10.3414L5.96173 2.3251C5.4396 0.89451 4.65485 0 2.90087 0C0.943677 0 0.0088501 1.0971 0.0088501 2.7334V12.7756H2.20991V2.8456ZM16.423 0.224407V12.7756H18.6241V0.224407H16.423ZM26.8875 0.224407C23.2326 0.224407 21.1972 2.2877 21.1972 6.51091C21.1972 10.7123 23.2107 12.7787 26.8875 12.7787H31.7554V10.5845H26.8875C24.4425 10.5845 23.3983 9.37521 23.3983 6.51091C23.3983 3.62791 24.4613 2.4186 26.8875 2.4186H31.7554V0.224407H26.8875ZM38.1367 0.224407C35.1696 0.224407 33.9221 1.6363 33.9221 3.64661C33.9221 5.0211 34.5193 5.99041 35.6948 6.47351C34.538 6.95661 33.8846 7.9228 33.8846 9.35651C33.8846 11.3076 35.0977 12.7787 38.0804 12.7787H44.4616V10.5845H38.0804C36.7923 10.5845 36.1763 9.98921 36.1763 9.00432C36.1763 7.98202 36.8298 7.48022 38.096 7.48022H44.3459V5.49173H38.1523C36.8829 5.49173 36.2326 5.02733 36.2326 4.00503C36.2326 3.03884 36.811 2.42484 38.1367 2.42484H44.4428V0.23064H38.1367V0.224407ZM53.3409 0.224407C52.6312 0.224407 52.2966 0.5579 52.2966 1.2467V11.7533C52.2966 12.4421 52.6312 12.7756 53.3409 12.7756H57.7805C61.4729 12.7756 63.452 10.731 63.452 6.50779C63.452 2.269 61.4573 0.22129 57.7805 0.22129H53.3409V0.224407ZM54.4977 2.64301C54.4977 2.47471 54.5727 2.4186 54.7416 2.4186H57.7836C60.2286 2.4186 61.2541 3.62791 61.2541 6.49221C61.2541 9.37521 60.2286 10.5845 57.7836 10.5845H54.7416C54.5727 10.5845 54.4977 10.5284 54.4977 10.3601V2.64301ZM69.7957 0.224407C66.8286 0.224407 65.5812 1.6363 65.5812 3.64661C65.5812 5.0211 66.1783 5.99041 67.3539 6.47351C66.1971 6.95661 65.5436 7.9228 65.5436 9.35651C65.5436 11.3076 66.7567 12.7787 69.7394 12.7787H76.1206V10.5845H69.7394C68.4513 10.5845 67.8354 9.98921 67.8354 9.00432C67.8354 7.98202 68.4888 7.48022 69.7551 7.48022H76.005V5.49173H69.8113C68.542 5.49173 67.8917 5.02733 67.8917 4.00503C67.8917 3.03884 68.4701 2.42484 69.7957 2.42484H76.1019V0.23064H69.7957V0.224407ZM82.3111 0.224407C79.5129 0.224407 78.3936 1.7485 78.3936 3.8305C78.3936 5.579 79.1784 7.45529 82.5362 7.45529H85.4658C87.0134 7.45529 87.4417 8.20019 87.4417 9.01678C87.4417 9.92688 86.9008 10.5783 85.7065 10.5783H78.6187V12.7725H85.6315C88.5047 12.7725 89.6428 11.211 89.6428 9.09158C89.6428 7.28698 88.8393 5.39199 85.4095 5.39199H82.4612C80.9886 5.39199 80.5947 4.66579 80.5947 3.9053C80.5947 3.03261 81.098 2.4186 82.2361 2.4186H88.6892V0.224407H82.308H82.3111ZM92.0846 0.224407V12.7756H94.2857V0.224407H92.0846ZM102.549 0.224407C98.8941 0.224407 96.8588 2.2877 96.8588 6.51091C96.8588 10.7123 98.8723 12.7787 102.549 12.7787H104.491C107.308 12.7787 108.408 11.0489 108.408 8.85471C108.408 6.67921 107.308 5.30161 105.069 5.30161H102.046V7.21841H104.844C105.869 7.21841 106.392 7.81371 106.392 8.81731C106.392 9.83961 105.869 10.5845 104.638 10.5845H102.549C100.104 10.5845 99.0598 9.37521 99.0598 6.51091C99.0598 3.62791 100.123 2.4186 102.549 2.4186H107.736V0.224407H102.549ZM113.107 2.8456C113.107 2.3999 113.37 2.1194 113.873 2.1194C114.264 2.1194 114.489 2.2877 114.658 2.65859L118.332 10.6749C118.854 12.1055 119.657 13 121.411 13C123.35 13 124.303 11.9029 124.303 10.2479V0.224407H122.083V10.1544C122.083 10.5814 121.805 10.8619 121.336 10.8619C120.927 10.8619 120.683 10.6375 120.533 10.3414L116.859 2.3251C116.337 0.89451 115.552 0 113.798 0C111.841 0 110.906 1.0971 110.906 2.7334V12.7756H113.107V2.8456ZM130.659 0.224407C127.861 0.224407 126.742 1.7485 126.742 3.8305C126.742 5.579 127.527 7.45529 130.885 7.45529H133.814C135.362 7.45529 135.79 8.20019 135.79 9.01678C135.79 9.92688 135.249 10.5783 134.055 10.5783H126.967V12.7725H133.98C136.853 12.7725 137.991 11.211 137.991 9.09158C137.991 7.28698 137.188 5.39199 133.758 5.39199H130.81C129.337 5.39199 128.943 4.66579 128.943 3.9053C128.943 3.03261 129.446 2.4186 130.584 2.4186H137.038V0.224407H130.656H130.659Z"
                                fill="black"
                            />
                        </g>
                        <defs>
                            <clipPath id="clip0_8_4_scrolled">
                                <rect width="138" height="13" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <!-- Logo branco (dark mode) -->
                    <svg
                        class="hidden dark:block h-3 w-auto sm:h-4"
                        viewBox="0 0 138 13"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="xMidYMid meet"
                    >
                        <g clip-path="url(#clip0_8_4_scrolled_dark)">
                            <path
                                d="M2.20991 2.8456C2.20991 2.3999 2.47254 2.1194 2.97591 2.1194C3.36672 2.1194 3.59183 2.2877 3.76066 2.65859L7.43431 10.6749C7.95644 12.1055 8.75995 13 10.5139 13C12.4524 13 13.4059 11.9029 13.4059 10.2479V0.224407H11.1861V10.1544C11.1861 10.5814 10.9079 10.8619 10.4389 10.8619C10.0293 10.8619 9.78545 10.6375 9.63538 10.3414L5.96173 2.3251C5.4396 0.89451 4.65485 0 2.90087 0C0.943677 0 0.0088501 1.0971 0.0088501 2.7334V12.7756H2.20991V2.8456ZM16.423 0.224407V12.7756H18.6241V0.224407H16.423ZM26.8875 0.224407C23.2326 0.224407 21.1972 2.2877 21.1972 6.51091C21.1972 10.7123 23.2107 12.7787 26.8875 12.7787H31.7554V10.5845H26.8875C24.4425 10.5845 23.3983 9.37521 23.3983 6.51091C23.3983 3.62791 24.4613 2.4186 26.8875 2.4186H31.7554V0.224407H26.8875ZM38.1367 0.224407C35.1696 0.224407 33.9221 1.6363 33.9221 3.64661C33.9221 5.0211 34.5193 5.99041 35.6948 6.47351C34.538 6.95661 33.8846 7.9228 33.8846 9.35651C33.8846 11.3076 35.0977 12.7787 38.0804 12.7787H44.4616V10.5845H38.0804C36.7923 10.5845 36.1763 9.98921 36.1763 9.00432C36.1763 7.98202 36.8298 7.48022 38.096 7.48022H44.3459V5.49173H38.1523C36.8829 5.49173 36.2326 5.02733 36.2326 4.00503C36.2326 3.03884 36.811 2.42484 38.1367 2.42484H44.4428V0.23064H38.1367V0.224407ZM53.3409 0.224407C52.6312 0.224407 52.2966 0.5579 52.2966 1.2467V11.7533C52.2966 12.4421 52.6312 12.7756 53.3409 12.7756H57.7805C61.4729 12.7756 63.452 10.731 63.452 6.50779C63.452 2.269 61.4573 0.22129 57.7805 0.22129H53.3409V0.224407ZM54.4977 2.64301C54.4977 2.47471 54.5727 2.4186 54.7416 2.4186H57.7836C60.2286 2.4186 61.2541 3.62791 61.2541 6.49221C61.2541 9.37521 60.2286 10.5845 57.7836 10.5845H54.7416C54.5727 10.5845 54.4977 10.5284 54.4977 10.3601V2.64301ZM69.7957 0.224407C66.8286 0.224407 65.5812 1.6363 65.5812 3.64661C65.5812 5.0211 66.1783 5.99041 67.3539 6.47351C66.1971 6.95661 65.5436 7.9228 65.5436 9.35651C65.5436 11.3076 66.7567 12.7787 69.7394 12.7787H76.1206V10.5845H69.7394C68.4513 10.5845 67.8354 9.98921 67.8354 9.00432C67.8354 7.98202 68.4888 7.48022 69.7551 7.48022H76.005V5.49173H69.8113C68.542 5.49173 67.8917 5.02733 67.8917 4.00503C67.8917 3.03884 68.4701 2.42484 69.7957 2.42484H76.1019V0.23064H69.7957V0.224407ZM82.3111 0.224407C79.5129 0.224407 78.3936 1.7485 78.3936 3.8305C78.3936 5.579 79.1784 7.45529 82.5362 7.45529H85.4658C87.0134 7.45529 87.4417 8.20019 87.4417 9.01678C87.4417 9.92688 86.9008 10.5783 85.7065 10.5783H78.6187V12.7725H85.6315C88.5047 12.7725 89.6428 11.211 89.6428 9.09158C89.6428 7.28698 88.8393 5.39199 85.4095 5.39199H82.4612C80.9886 5.39199 80.5947 4.66579 80.5947 3.9053C80.5947 3.03261 81.098 2.4186 82.2361 2.4186H88.6892V0.224407H82.308H82.3111ZM92.0846 0.224407V12.7756H94.2857V0.224407H92.0846ZM102.549 0.224407C98.8941 0.224407 96.8588 2.2877 96.8588 6.51091C96.8588 10.7123 98.8723 12.7787 102.549 12.7787H104.491C107.308 12.7787 108.408 11.0489 108.408 8.85471C108.408 6.67921 107.308 5.30161 105.069 5.30161H102.046V7.21841H104.844C105.869 7.21841 106.392 7.81371 106.392 8.81731C106.392 9.83961 105.869 10.5845 104.638 10.5845H102.549C100.104 10.5845 99.0598 9.37521 99.0598 6.51091C99.0598 3.62791 100.123 2.4186 102.549 2.4186H107.736V0.224407H102.549ZM113.107 2.8456C113.107 2.3999 113.37 2.1194 113.873 2.1194C114.264 2.1194 114.489 2.2877 114.658 2.65859L118.332 10.6749C118.854 12.1055 119.657 13 121.411 13C123.35 13 124.303 11.9029 124.303 10.2479V0.224407H122.083V10.1544C122.083 10.5814 121.805 10.8619 121.336 10.8619C120.927 10.8619 120.683 10.6375 120.533 10.3414L116.859 2.3251C116.337 0.89451 115.552 0 113.798 0C111.841 0 110.906 1.0971 110.906 2.7334V12.7756H113.107V2.8456ZM130.659 0.224407C127.861 0.224407 126.742 1.7485 126.742 3.8305C126.742 5.579 127.527 7.45529 130.885 7.45529H133.814C135.362 7.45529 135.79 8.20019 135.79 9.01678C135.79 9.92688 135.249 10.5783 134.055 10.5783H126.967V12.7725H133.98C136.853 12.7725 137.991 11.211 137.991 9.09158C137.991 7.28698 137.188 5.39199 133.758 5.39199H130.81C129.337 5.39199 128.943 4.66579 128.943 3.9053C128.943 3.03261 129.446 2.4186 130.584 2.4186H137.038V0.224407H130.656H130.659Z"
                                fill="white"
                            />
                        </g>
                        <defs>
                            <clipPath id="clip0_8_4_scrolled_dark">
                                <rect width="138" height="13" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </Link>

                <!-- Menu Desktop e Botões -->
                <div class="hidden items-center gap-2 md:flex">
                    <nav class="flex items-center gap-1">
                        <!-- Search Button -->
                            <Button
                                variant="ghost"
                                size="sm"
                                class="flex items-center gap-2 text-neutral-600 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-100 cursor-pointer"
                                @click="openSearch()"
                            >
                                <Search class="h-4 w-4" />
                                <span class="text-sm">Buscar</span>
                                <kbd class="pointer-events-none hidden h-5 select-none items-center gap-1 rounded border bg-neutral-100 px-1.5 font-mono text-[10px] font-medium text-neutral-500 opacity-100 sm:flex dark:bg-neutral-800 dark:text-neutral-400">
                                    <span class="text-xs">⌘</span>K
                                </kbd>
                            </Button>
                        <Link
                            v-for="item in mainNavItems"
                            :key="item.href"
                            :href="item.href"
                            :class="[
                                'group flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-all',
                                isActive(item.href)
                                    ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                                    : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-neutral-100'
                            ]"
                        >
                            <component :is="item.icon" class="h-4 w-4 transition-transform group-hover:scale-110" />
                            <span>{{ item.label }}</span>
                        </Link>

                        <!-- Dropdown Serviços -->
                        <DropdownMenu v-model:open="isServicesOpen">
                            <DropdownMenuTrigger
                                as-child
                                :class="[
                                    'group flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium transition-all',
                                    isServicesActive
                                        ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                                        : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-neutral-100'
                                ]"
                            >
                                <button class="flex items-center gap-1.5">
                                    <Briefcase class="h-4 w-4 transition-transform group-hover:scale-110" />
                                    <span>Serviços</span>
                                    <ChevronDown
                                        class="h-3.5 w-3.5 transition-transform duration-200"
                                        :class="{ 'rotate-180': isServicesOpen }"
                                    />
                                </button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent
                                align="end"
                                class="w-[500px] p-4 bg-white/95 dark:bg-neutral-950/95 backdrop-blur-md border border-neutral-200/50 dark:border-neutral-800/50 shadow-xl"
                            >
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <Link
                                        v-for="service in servicesItems"
                                        :key="service.href"
                                        :href="service.href"
                                        class="group flex items-start gap-3 rounded-lg p-3 transition-all hover:bg-neutral-100 dark:hover:bg-neutral-800/50"
                                        @click="isServicesOpen = false"
                                    >
                                        <div class="mt-0.5 rounded-lg bg-neutral-100 p-2 transition-all group-hover:bg-neutral-200 dark:bg-neutral-800 dark:group-hover:bg-neutral-700">
                                            <component :is="service.icon" class="h-5 w-5 text-neutral-700 dark:text-neutral-300" />
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-semibold text-neutral-900 dark:text-neutral-100">
                                                {{ service.label }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-neutral-600 dark:text-neutral-400">
                                                {{ service.description }}
                                            </p>
                                        </div>
                                    </Link>
                                </div>
                            </DropdownMenuContent>
                        </DropdownMenu>

                        <Button size="sm" variant="outline" class="rounded-full">
                            Orçamento
                        </Button>
                    </nav>
                </div>

                <!-- Menu Hamburger Mobile -->
                <Button
                    variant="ghost"
                    size="icon"
                    class="md:hidden"
                    @click="toggleMenu"
                >
                    <Menu class="h-6 w-6" />
                </Button>
            </div>
        </header>
    </Transition>

    <!-- Offcanvas Mobile (compartilhado entre ambos os headers) -->
    <Sheet :open="isMenuOpen" @update:open="isMenuOpen = $event">
        <SheetContent
            side="right"
            class="w-[320px] p-0 bg-white/95 dark:bg-neutral-950/95 backdrop-blur-md border-l border-neutral-200/50 dark:border-neutral-800/50"
        >
            <div class="flex h-full flex-col">
                <!-- Header do Offcanvas -->
                <div class="flex items-center justify-between border-b border-neutral-200/50 dark:border-neutral-800/50 px-6 py-4">
                    <Link :href="home()" @click="closeMenu" class="text-xl font-bold">
                        <!-- Logo preto (light mode) -->
                        <svg
                            class="block dark:hidden h-5 w-auto"
                            viewBox="0 0 237 23"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            preserveAspectRatio="xMidYMid meet"
                        >
                            <g clip-path="url(#clip0_8_4)">
                                <path
                                    d="M3.79054 4.89618C3.79054 4.12931 4.24101 3.64667 5.10441 3.64667C5.77475 3.64667 6.16087 3.93625 6.45046 4.57442L12.7517 18.3674C13.6473 20.8289 15.0255 22.368 18.034 22.368C21.3589 22.368 22.9945 20.4803 22.9945 17.6327V0.386117H19.187V17.4718C19.187 18.2065 18.7097 18.6892 17.9053 18.6892C17.2028 18.6892 16.7845 18.303 16.5271 17.7936L10.2258 4.00061C9.33025 1.53911 7.9842 0 4.9757 0C1.61863 0 0.0151672 1.88769 0.0151672 4.70313V21.9819H3.79054V4.89618ZM28.1696 0.386117V21.9819H31.9449V0.386117H28.1696ZM46.1187 0.386117C39.8496 0.386117 36.3585 3.93625 36.3585 11.2028C36.3585 18.4317 39.8121 21.9872 46.1187 21.9872H54.4685V18.2119H46.1187C41.925 18.2119 40.1338 16.1311 40.1338 11.2028C40.1338 6.24223 41.9572 4.16149 46.1187 4.16149H54.4685V0.386117H46.1187ZM65.4138 0.386117C60.3246 0.386117 58.1848 2.81544 58.1848 6.27441C58.1848 8.63938 59.2091 10.3072 61.2255 11.1384C59.2413 11.9696 58.1205 13.6321 58.1205 16.099C58.1205 19.456 60.2012 21.9872 65.3173 21.9872H76.2626V18.2119H65.3173C63.1078 18.2119 62.0514 17.1876 62.0514 15.493C62.0514 13.734 63.1722 12.8706 65.3441 12.8706H76.0642V9.44915H65.4406C63.2634 9.44915 62.1479 8.6501 62.1479 6.89112C62.1479 5.22867 63.14 4.17221 65.4138 4.17221H76.2305V0.396843H65.4138V0.386117ZM91.4928 0.386117C90.2755 0.386117 89.7017 0.959931 89.7017 2.1451V20.2229C89.7017 21.4081 90.2755 21.9819 91.4928 21.9819H99.1079C105.441 21.9819 108.836 18.4639 108.836 11.1974C108.836 3.90408 105.415 0.380755 99.1079 0.380755H91.4928V0.386117ZM93.477 4.54761C93.477 4.25802 93.6057 4.16149 93.8953 4.16149H99.1133C103.307 4.16149 105.066 6.24223 105.066 11.1706C105.066 16.1311 103.307 18.2119 99.1133 18.2119H93.8953C93.6057 18.2119 93.477 18.1153 93.477 17.8258V4.54761ZM119.717 0.386117C114.628 0.386117 112.488 2.81544 112.488 6.27441C112.488 8.63938 113.512 10.3072 115.529 11.1384C113.544 11.9696 112.424 13.6321 112.424 16.099C112.424 19.456 114.504 21.9872 119.62 21.9872H130.566V18.2119H119.62C117.411 18.2119 116.355 17.1876 116.355 15.493C116.355 13.734 117.475 12.8706 119.647 12.8706H130.367V9.44915H119.744C117.566 9.44915 116.451 8.6501 116.451 6.89112C116.451 5.22867 117.443 4.17221 119.717 4.17221H130.534V0.396843H119.717V0.386117ZM141.184 0.386117C136.384 0.386117 134.464 3.0085 134.464 6.59081C134.464 9.59931 135.811 12.8277 141.57 12.8277H146.595C149.25 12.8277 149.984 14.1094 149.984 15.5144C149.984 17.0803 149.057 18.2011 147.008 18.2011H134.851V21.9765H146.879C151.808 21.9765 153.76 19.2898 153.76 15.6431C153.76 12.5381 152.381 9.27754 146.498 9.27754H141.441C138.916 9.27754 138.24 8.02803 138.24 6.71952C138.24 5.21795 139.103 4.16149 141.055 4.16149H152.124V0.386117H141.179H141.184ZM157.948 0.386117V21.9819H161.723V0.386117H157.948ZM175.897 0.386117C169.628 0.386117 166.137 3.93625 166.137 11.2028C166.137 18.4317 169.59 21.9872 175.897 21.9872H179.227C184.059 21.9872 185.947 19.0109 185.947 15.2356C185.947 11.4924 184.059 9.12203 180.219 9.12203H175.034V12.4201H179.833C181.592 12.4201 182.488 13.4444 182.488 15.1712C182.488 16.9302 181.592 18.2119 179.479 18.2119H175.897C171.703 18.2119 169.912 16.1311 169.912 11.2028C169.912 6.24223 171.736 4.16149 175.897 4.16149H184.794V0.386117H175.897ZM194.007 4.89618C194.007 4.12931 194.457 3.64667 195.321 3.64667C195.991 3.64667 196.377 3.93625 196.667 4.57442L202.968 18.3674C203.864 20.8289 205.242 22.368 208.25 22.368C211.575 22.368 213.211 20.4803 213.211 17.6327V0.386117H209.403V17.4718C209.403 18.2065 208.926 18.6892 208.122 18.6892C207.419 18.6892 207.001 18.303 206.744 17.7936L200.442 4.00061C199.547 1.53911 198.201 0 195.192 0C191.835 0 190.232 1.88769 190.232 4.70313V21.9819H194.007V4.89618ZM224.113 0.386117C219.314 0.386117 217.394 3.0085 217.394 6.59081C217.394 9.59931 218.74 12.8277 224.5 12.8277H229.524C232.179 12.8277 232.914 14.1094 232.914 15.5144C232.914 17.0803 231.986 18.2011 229.937 18.2011H217.78V21.9765H229.809C234.737 21.9765 236.689 19.2898 236.689 15.6431C236.689 12.5381 235.311 9.27754 229.428 9.27754H224.371C221.845 9.27754 221.169 8.02803 221.169 6.71952C221.169 5.21795 222.033 4.16149 223.985 4.16149H235.053V0.386117H224.108H224.113Z"
                                    fill="black"
                                />
                            </g>
                            <defs>
                                <clipPath id="clip0_8_4">
                                    <rect width="236.704" height="22.368" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                        <!-- Logo branco (dark mode) -->
                        <svg
                            class="hidden dark:block h-5 w-auto"
                            viewBox="0 0 237 23"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            preserveAspectRatio="xMidYMid meet"
                        >
                            <g clip-path="url(#clip0_8_4_dark)">
                                <path
                                    d="M3.79054 4.89618C3.79054 4.12931 4.24101 3.64667 5.10441 3.64667C5.77475 3.64667 6.16087 3.93625 6.45046 4.57442L12.7517 18.3674C13.6473 20.8289 15.0255 22.368 18.034 22.368C21.3589 22.368 22.9945 20.4803 22.9945 17.6327V0.386117H19.187V17.4718C19.187 18.2065 18.7097 18.6892 17.9053 18.6892C17.2028 18.6892 16.7845 18.303 16.5271 17.7936L10.2258 4.00061C9.33025 1.53911 7.9842 0 4.9757 0C1.61863 0 0.0151672 1.88769 0.0151672 4.70313V21.9819H3.79054V4.89618ZM28.1696 0.386117V21.9819H31.9449V0.386117H28.1696ZM46.1187 0.386117C39.8496 0.386117 36.3585 3.93625 36.3585 11.2028C36.3585 18.4317 39.8121 21.9872 46.1187 21.9872H54.4685V18.2119H46.1187C41.925 18.2119 40.1338 16.1311 40.1338 11.2028C40.1338 6.24223 41.9572 4.16149 46.1187 4.16149H54.4685V0.386117H46.1187ZM65.4138 0.386117C60.3246 0.386117 58.1848 2.81544 58.1848 6.27441C58.1848 8.63938 59.2091 10.3072 61.2255 11.1384C59.2413 11.9696 58.1205 13.6321 58.1205 16.099C58.1205 19.456 60.2012 21.9872 65.3173 21.9872H76.2626V18.2119H65.3173C63.1078 18.2119 62.0514 17.1876 62.0514 15.493C62.0514 13.734 63.1722 12.8706 65.3441 12.8706H76.0642V9.44915H65.4406C63.2634 9.44915 62.1479 8.6501 62.1479 6.89112C62.1479 5.22867 63.14 4.17221 65.4138 4.17221H76.2305V0.396843H65.4138V0.386117ZM91.4928 0.386117C90.2755 0.386117 89.7017 0.959931 89.7017 2.1451V20.2229C89.7017 21.4081 90.2755 21.9819 91.4928 21.9819H99.1079C105.441 21.9819 108.836 18.4639 108.836 11.1974C108.836 3.90408 105.415 0.380755 99.1079 0.380755H91.4928V0.386117ZM93.477 4.54761C93.477 4.25802 93.6057 4.16149 93.8953 4.16149H99.1133C103.307 4.16149 105.066 6.24223 105.066 11.1706C105.066 16.1311 103.307 18.2119 99.1133 18.2119H93.8953C93.6057 18.2119 93.477 18.1153 93.477 17.8258V4.54761ZM119.717 0.386117C114.628 0.386117 112.488 2.81544 112.488 6.27441C112.488 8.63938 113.512 10.3072 115.529 11.1384C113.544 11.9696 112.424 13.6321 112.424 16.099C112.424 19.456 114.504 21.9872 119.62 21.9872H130.566V18.2119H119.62C117.411 18.2119 116.355 17.1876 116.355 15.493C116.355 13.734 117.475 12.8706 119.647 12.8706H130.367V9.44915H119.744C117.566 9.44915 116.451 8.6501 116.451 6.89112C116.451 5.22867 117.443 4.17221 119.717 4.17221H130.534V0.396843H119.717V0.386117ZM141.184 0.386117C136.384 0.386117 134.464 3.0085 134.464 6.59081C134.464 9.59931 135.811 12.8277 141.57 12.8277H146.595C149.25 12.8277 149.984 14.1094 149.984 15.5144C149.984 17.0803 149.057 18.2011 147.008 18.2011H134.851V21.9765H146.879C151.808 21.9765 153.76 19.2898 153.76 15.6431C153.76 12.5381 152.381 9.27754 146.498 9.27754H141.441C138.916 9.27754 138.24 8.02803 138.24 6.71952C138.24 5.21795 139.103 4.16149 141.055 4.16149H152.124V0.386117H141.179H141.184ZM157.948 0.386117V21.9819H161.723V0.386117H157.948ZM175.897 0.386117C169.628 0.386117 166.137 3.93625 166.137 11.2028C166.137 18.4317 169.59 21.9872 175.897 21.9872H179.227C184.059 21.9872 185.947 19.0109 185.947 15.2356C185.947 11.4924 184.059 9.12203 180.219 9.12203H175.034V12.4201H179.833C181.592 12.4201 182.488 13.4444 182.488 15.1712C182.488 16.9302 181.592 18.2119 179.479 18.2119H175.897C171.703 18.2119 169.912 16.1311 169.912 11.2028C169.912 6.24223 171.736 4.16149 175.897 4.16149H184.794V0.386117H175.897ZM194.007 4.89618C194.007 4.12931 194.457 3.64667 195.321 3.64667C195.991 3.64667 196.377 3.93625 196.667 4.57442L202.968 18.3674C203.864 20.8289 205.242 22.368 208.25 22.368C211.575 22.368 213.211 20.4803 213.211 17.6327V0.386117H209.403V17.4718C209.403 18.2065 208.926 18.6892 208.122 18.6892C207.419 18.6892 207.001 18.303 206.744 17.7936L200.442 4.00061C199.547 1.53911 198.201 0 195.192 0C191.835 0 190.232 1.88769 190.232 4.70313V21.9819H194.007V4.89618ZM224.113 0.386117C219.314 0.386117 217.394 3.0085 217.394 6.59081C217.394 9.59931 218.74 12.8277 224.5 12.8277H229.524C232.179 12.8277 232.914 14.1094 232.914 15.5144C232.914 17.0803 231.986 18.2011 229.937 18.2011H217.78V21.9765H229.809C234.737 21.9765 236.689 19.2898 236.689 15.6431C236.689 12.5381 235.311 9.27754 229.428 9.27754H224.371C221.845 9.27754 221.169 8.02803 221.169 6.71952C221.169 5.21795 222.033 4.16149 223.985 4.16149H235.053V0.386117H224.108H224.113Z"
                                    fill="white"
                                />
                            </g>
                            <defs>
                                <clipPath id="clip0_8_4_dark">
                                    <rect width="236.704" height="22.368" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </Link>
                </div>

                <!-- Menu Navigation -->
                <div class="flex-1 overflow-y-auto px-6 py-4">
                    <nav class="space-y-1">
                        <Link
                            v-for="item in mainNavItems"
                            :key="item.href"
                            :href="item.href"
                            @click="closeMenu"
                            :class="[
                                'group flex items-center gap-3 rounded-lg px-3 py-2.5 text-base font-medium transition-all',
                                isActive(item.href)
                                    ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                                    : 'text-neutral-700 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-neutral-100'
                            ]"
                        >
                            <component :is="item.icon" class="h-5 w-5" />
                            <span>{{ item.label }}</span>
                        </Link>

                        <!-- Serviços no Mobile -->
                        <div class="space-y-1">
                            <div
                                :class="[
                                    'flex items-center gap-3 rounded-lg px-3 py-2.5 text-base font-medium transition-all',
                                    isServicesActive
                                        ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                                        : 'text-neutral-700 dark:text-neutral-300'
                                ]"
                            >
                                <Briefcase class="h-5 w-5" />
                                <span>Serviços</span>
                            </div>
                            <div class="ml-8 space-y-1">
                                <Link
                                    v-for="service in servicesItems"
                                    :key="service.href"
                                    :href="service.href"
                                    @click="closeMenu"
                                    :class="[
                                        'group flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-all',
                                        isActive(service.href)
                                            ? 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
                                            : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-neutral-100'
                                    ]"
                                >
                                    <component :is="service.icon" class="h-4 w-4" />
                                    <span>{{ service.label }}</span>
                                </Link>
                            </div>
                        </div>
                    </nav>
                </div>

                <!-- Seção de Autenticação -->
                <div class="border-t border-neutral-200/50 dark:border-neutral-800/50 px-6 py-4">
                    <template v-if="user">
                        <!-- Usuário Logado -->
                        <div class="mb-4 flex items-center gap-3 rounded-lg p-3 bg-neutral-100 dark:bg-neutral-800/50">
                            <Avatar class="h-10 w-10">
                                <AvatarImage v-if="user.avatar" :src="user.avatar" :alt="user.name" />
                                <AvatarFallback class="bg-neutral-200 dark:bg-neutral-700 text-neutral-900 dark:text-neutral-100">
                                    {{ getInitials(user.name) }}
                                </AvatarFallback>
                            </Avatar>
                            <div class="flex-1 min-w-0">
                                <p class="truncate text-sm font-semibold text-neutral-900 dark:text-neutral-100">
                                    {{ user.name }}
                                </p>
                                <p class="truncate text-xs text-neutral-600 dark:text-neutral-400">
                                    {{ user.email }}
                                </p>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <Link
                                :href="edit()"
                                @click="closeMenu"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-neutral-700 transition-all hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-neutral-100"
                            >
                                <Settings class="h-4 w-4" />
                                <span>Configurações</span>
                            </Link>
                            <Link
                                :href="logout()"
                                @click="handleLogout"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-red-600 transition-all hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/20"
                            >
                                <LogOut class="h-4 w-4" />
                                <span>Sair</span>
                            </Link>
                        </div>
                    </template>
                    <template v-else>
                        <!-- Usuário Não Logado -->
                        <div class="space-y-2">
                            <Link
                                :href="login()"
                                @click="closeMenu"
                                class="flex w-full items-center justify-center gap-2 rounded-lg bg-neutral-900 px-4 py-2.5 text-sm font-medium text-white transition-all hover:bg-neutral-800 dark:bg-neutral-100 dark:text-neutral-900 dark:hover:bg-neutral-200"
                            >
                                <User class="h-4 w-4" />
                                <span>Entrar</span>
                            </Link>
                            <Link
                                :href="register()"
                                @click="closeMenu"
                                class="flex w-full items-center justify-center gap-2 rounded-lg border border-neutral-300 bg-white px-4 py-2.5 text-sm font-medium text-neutral-900 transition-all hover:bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 dark:hover:bg-neutral-700"
                            >
                                <span>Registrar</span>
                            </Link>
                        </div>
                    </template>
                </div>
            </div>
        </SheetContent>
    </Sheet>

    <!-- Spacer para evitar que o conteúdo fique atrás do header fixo -->
    <div class="h-16" />

    <!-- Search Modal -->
    <SearchModal />
</template>
