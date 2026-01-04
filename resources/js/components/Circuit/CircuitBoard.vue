<script setup lang="ts">
import { ref, onMounted, nextTick, onUnmounted } from 'vue';

interface CircuitPath {
    id: string;
    path: string;
    delay: number;
    duration: number;
    endX?: number;
    endY?: number;
    startX?: number;
    startY?: number;
    gradientType?: 'blue' | 'pink' | 'orange';
}

const paths: CircuitPath[] = [
    {
        id: 'path-1',
        path: 'M 589.116 217.06 H 308.008 C 301.409 217.06 296.016 222.453 296.016 229.052 V 409',
        delay: 0,
        duration: 1.8,
        startX: 589.116,
        startY: 217.06,
        endX: 296.016,
        endY: 409,
        gradientType: 'blue',
    },
    {
        id: 'path-2',
        path: 'M 589.116 186.464 H 266.86 C 260.26 186.464 254.867 181.071 254.867 174.472 V 108.454 C 254.867 101.855 249.474 96.462 242.875 96.462 H 7.18555',
        delay: 0.15,
        duration: 1.2,
        startX: 589.116,
        startY: 186.464,
        endX: 7.18555,
        endY: 96.462,
        gradientType: 'blue',
    },
    {
        id: 'path-3',
        path: 'M 619.811 246.492 V 340.889 C 619.811 347.488 614.418 352.881 607.819 352.881 H 324.922 C 318.323 352.881 312.93 358.274 312.93 364.873 V 409.014',
        delay: 0.3,
        duration: 1.2,
        startX: 619.811,
        startY: 246.492,
        endX: 312.93,
        endY: 409.014,
        gradientType: 'pink',
    },
    {
        id: 'path-4',
        path: 'M 650.118 246.492 V 376.962',
        delay: 0.45,
        duration: 1.0,
        startX: 650.118,
        startY: 246.492,
        endX: 650.118,
        endY: 376.962,
        gradientType: 'pink',
    },
    {
        id: 'path-5',
        path: 'M 680.411 246.492 V 282.288 C 680.411 288.887 685.804 294.28 692.403 294.28 H 801.222 C 807.822 294.28 813.215 299.673 813.215 306.272 V 409',
        delay: 0.6,
        duration: 1.2,
        startX: 680.411,
        startY: 246.492,
        endX: 813.215,
        endY: 409,
        gradientType: 'orange',
    },
    {
        id: 'path-6',
        path: 'M 711.12 217.06 H 915.934 C 922.533 217.06 927.926 222.453 927.926 229.052 V 409',
        delay: 0.75,
        duration: 1.2,
        startX: 711.12,
        startY: 217.06,
        endX: 927.926,
        endY: 409,
        gradientType: 'orange',
    },
    {
        id: 'path-7',
        path: 'M 711.12 186.464 H 1042.39 C 1048.99 186.464 1054.38 191.857 1054.38 198.456 V 376.643',
        delay: 0.9,
        duration: 1.2,
        startX: 711.12,
        startY: 186.464,
        endX: 1054.38,
        endY: 376.643,
        gradientType: 'orange',
    },
    {
        id: 'path-8',
        path: 'M 711.12 155.867 H 1287.5 C 1294.1 155.867 1299.5 161.26 1299.5 167.859 V 409',
        delay: 1.05,
        duration: 1.2,
        startX: 711.12,
        startY: 155.867,
        endX: 1299.5,
        endY: 409,
        gradientType: 'orange',
    },
    {
        id: 'path-9',
        path: 'M 589.116 155.867 H 421.846 C 415.247 155.867 409.854 150.474 409.854 143.875 V 68.2221 C 409.854 61.6231 404.46 56.2302 397.861 56.2302 H 275.247',
        delay: 1.2,
        duration: 1.2,
        startX: 589.116,
        startY: 155.867,
        endX: 275.247,
        endY: 56.2302,
        gradientType: 'blue',
    },
    {
        id: 'path-10',
        path: 'M 619.811 124.494 V 58.7672',
        delay: 1.35,
        duration: 0.8,
        startX: 619.811,
        startY: 124.494,
        endX: 619.811,
        endY: 58.7672,
        gradientType: 'pink',
    },
    {
        id: 'path-11',
        path: 'M 650.118 124.494 V 7.16742',
        delay: 1.5,
        duration: 0.8,
        startX: 650.118,
        startY: 124.494,
        endX: 650.118,
        endY: 7.16742,
        gradientType: 'pink',
    },
    {
        id: 'path-12',
        path: 'M 680.411 124.494 V 110.325 C 680.411 103.726 685.804 98.3336 692.403 98.3336 H 795.455',
        delay: 1.65,
        duration: 1.2,
        startX: 680.411,
        startY: 124.494,
        endX: 795.455,
        endY: 98.3336,
        gradientType: 'orange',
    },
];

const pathRefs = ref<Record<string, SVGPathElement>>({});
const pathLengths = ref<Record<string, number>>({});
const gradientRefs = ref<Record<string, SVGLinearGradientElement>>({});
const animationFrameId = ref<number | null>(null);
const startTime = ref<number | null>(null);
const isMobile = ref(false);

const checkMobile = () => {
    isMobile.value = window.innerWidth < 768;
};

// Tamanho do segmento animado (aumentado)
const SEGMENT_LENGTH = 100;

// Função para detectar curvas e criar keyTimes com desaceleração
const getAnimationKeyTimes = (pathConfig: CircuitPath, pathElement: SVGPathElement | null): string => {
    const totalDuration = pathConfig.duration + 2;
    const animationDuration = pathConfig.duration;
    const endTime = animationDuration / totalDuration;
    const pauseTime = (animationDuration + 0.05) / totalDuration;

    // Retornar keyTimes simples e confiáveis
    // 0 = início, endTime = fim da animação, pauseTime = início da pausa, 1 = reset
    return `0;${endTime};${pauseTime};1`;
};

const getGradientUrl = (pathConfig: CircuitPath): string => {
    // Mapear cada path para seu gradiente específico
    const gradientMap: Record<string, string> = {
        'path-1': 'url(#blue-pulse-1)',
        'path-2': 'url(#blue-pulse-2)',
        'path-3': 'url(#pink-pulse-1)',
        'path-4': 'url(#pink-pulse-2)',
        'path-5': 'url(#orange-pulse-1)',
        'path-6': 'url(#orange-pulse-2)',
        'path-7': 'url(#orange-pulse-3)',
        'path-8': 'url(#orange-pulse-4)',
        'path-9': 'url(#blue-pulse-3)',
        'path-10': 'url(#pink-pulse-3)',
        'path-11': 'url(#pink-pulse-4)',
        'path-12': 'url(#orange-pulse-5)',
    };
    return gradientMap[pathConfig.id] || 'url(#pink-pulse-1)';
};

const updateGradients = () => {
    if (startTime.value === null) {
        startTime.value = performance.now();
    }

    const now = performance.now();
    const elapsed = (now - startTime.value) / 1000; // tempo em segundos

    paths.forEach((pathConfig) => {
        const pathElement = pathRefs.value[pathConfig.id];
        const gradientElement = gradientRefs.value[pathConfig.id];

        if (!pathElement || !gradientElement) {
            return;
        }

        // Calcular o progresso da animação considerando delay e duração
        const cycleTime = pathConfig.duration + 2; // duração total em segundos
        const cycleElapsed = (elapsed - pathConfig.delay) % cycleTime;

        // Se ainda não começou, usar posição inicial
        if (cycleElapsed < 0) {
            return;
        }

        // Progresso de 0 a 1 durante a duração da animação
        const progress = Math.max(0, Math.min(1, cycleElapsed / pathConfig.duration));

        // Calcular ponto atual ao longo do path
        const pathLength = pathLengths.value[pathConfig.id] || pathElement.getTotalLength();
        // Garantir que chegue até o final completo do path (progress = 1 significa 100% do path)
        const currentLength = progress * pathLength;

        // Obter ponto atual no path (ponta do segmento - onde está mais sólido)
        // Usar pathLength completo quando progress = 1 para garantir que chegue ao final
        const currentPoint = pathElement.getPointAtLength(Math.min(currentLength, pathLength));

        // Calcular ponto da calda (SEGMENT_LENGTH atrás do ponto atual - onde está transparente)
        const tailLength = Math.max(0, currentLength - SEGMENT_LENGTH);
        const tailPoint = pathElement.getPointAtLength(tailLength);

        // Atualizar coordenadas do gradiente para seguir o segmento animado
        // x1,y1 = ponta (sólida - offset 0 do gradiente), x2,y2 = calda (transparente - offset 1 do gradiente)
        // O gradiente vai da ponta sólida (x1,y1) para a calda transparente (x2,y2)
        gradientElement.setAttribute('x1', currentPoint.x.toString());
        gradientElement.setAttribute('y1', currentPoint.y.toString());
        gradientElement.setAttribute('x2', tailPoint.x.toString());
        gradientElement.setAttribute('y2', tailPoint.y.toString());
    });

    animationFrameId.value = requestAnimationFrame(updateGradients);
};

onMounted(() => {
    // Detectar se é mobile
    checkMobile();
    window.addEventListener('resize', checkMobile);

    nextTick(() => {
        paths.forEach((pathConfig) => {
            const pathElement = pathRefs.value[pathConfig.id];
            if (pathElement) {
                pathLengths.value[pathConfig.id] = pathElement.getTotalLength();
            }
        });

        // Iniciar animação dos gradientes
        updateGradients();
    });
});

onUnmounted(() => {
    if (animationFrameId.value !== null) {
        cancelAnimationFrame(animationFrameId.value);
    }
    window.removeEventListener('resize', checkMobile);
});
</script>

<template>
    <div class="relative flex items-center justify-center w-full" :class="{ 'overflow-hidden': !isMobile, 'overflow-visible': isMobile, isMobile }">
        <svg
            class="text-black dark:text-white md:translate-x-[calc(100%-1300px)]"
            :class="isMobile ? 'w-screen h-auto' : 'w-full h-auto max-w-full'"
            :viewBox="isMobile ? '450 0 400 409' : '0 0 1300 409'"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            preserveAspectRatio="xMidYMid meet"
        >
            <defs>
                <!-- Gradientes azuis -->
                <linearGradient
                    id="blue-pulse-1"
                    :ref="(el) => { if (el) gradientRefs['path-1'] = el as SVGLinearGradientElement }"
                    x1="589.116"
                    y1="217.06"
                    x2="296.016"
                    y2="409"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#2EB9DF" stop-opacity="0" />
                    <stop offset="0.05" stop-color="#2EB9DF" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#2EB9DF" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#2EB9DF" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#2EB9DF" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#2EB9DF" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#2EB9DF" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#2EB9DF" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="blue-pulse-2"
                    :ref="(el) => { if (el) gradientRefs['path-2'] = el as SVGLinearGradientElement }"
                    x1="589.116"
                    y1="186.464"
                    x2="7.18555"
                    y2="96.462"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#2EB9DF" stop-opacity="1" />
                    <stop offset="0.1" stop-color="#2EB9DF" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#2EB9DF" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#2EB9DF" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#2EB9DF" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#2EB9DF" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#2EB9DF" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#2EB9DF" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="blue-pulse-3"
                    :ref="(el) => { if (el) gradientRefs['path-9'] = el as SVGLinearGradientElement }"
                    x1="589.116"
                    y1="155.867"
                    x2="275.247"
                    y2="56.2302"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#2EB9DF" stop-opacity="0" />
                    <stop offset="0.05" stop-color="#2EB9DF" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#2EB9DF" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#2EB9DF" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#2EB9DF" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#2EB9DF" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#2EB9DF" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#2EB9DF" stop-opacity="0" />
                </linearGradient>

                <!-- Gradientes rosa -->
                <linearGradient
                    id="pink-pulse-1"
                    :ref="(el) => { if (el) gradientRefs['path-3'] = el as SVGLinearGradientElement }"
                    x1="619.811"
                    y1="246.492"
                    x2="312.93"
                    y2="409.014"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.056" stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.462" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#DF6CF6" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#0196FF" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#0196FF" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#0196FF" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#0196FF" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="pink-pulse-2"
                    :ref="(el) => { if (el) gradientRefs['path-4'] = el as SVGLinearGradientElement }"
                    x1="650.118"
                    y1="246.492"
                    x2="650.118"
                    y2="376.962"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.056" stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.462" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#DF6CF6" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#0196FF" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#0196FF" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#0196FF" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#0196FF" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="pink-pulse-3"
                    :ref="(el) => { if (el) gradientRefs['path-10'] = el as SVGLinearGradientElement }"
                    x1="619.811"
                    y1="124.494"
                    x2="619.811"
                    y2="58.7672"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.056" stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.462" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#DF6CF6" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#0196FF" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#0196FF" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#0196FF" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#0196FF" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="pink-pulse-4"
                    :ref="(el) => { if (el) gradientRefs['path-11'] = el as SVGLinearGradientElement }"
                    x1="650.118"
                    y1="124.494"
                    x2="650.118"
                    y2="7.16742"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.056" stop-color="#FF4A81" stop-opacity="1" />
                    <stop offset="0.462" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#DF6CF6" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#DF6CF6" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#0196FF" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#0196FF" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#0196FF" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#0196FF" stop-opacity="0" />
                </linearGradient>

                <!-- Gradientes laranja -->
                <linearGradient
                    id="orange-pulse-1"
                    :ref="(el) => { if (el) gradientRefs['path-5'] = el as SVGLinearGradientElement }"
                    x1="680.411"
                    y1="246.492"
                    x2="813.215"
                    y2="409"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.055" stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.373" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#F7CC4B" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#F7CC4B" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#F7CC4B" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#F7CC4B" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#F7CC4B" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="orange-pulse-2"
                    :ref="(el) => { if (el) gradientRefs['path-6'] = el as SVGLinearGradientElement }"
                    x1="711.12"
                    y1="217.06"
                    x2="927.926"
                    y2="409"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.055" stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.373" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#F7CC4B" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#F7CC4B" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#F7CC4B" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#F7CC4B" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#F7CC4B" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="orange-pulse-3"
                    :ref="(el) => { if (el) gradientRefs['path-7'] = el as SVGLinearGradientElement }"
                    x1="711.12"
                    y1="186.464"
                    x2="1054.38"
                    y2="376.643"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.055" stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.373" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#F7CC4B" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#F7CC4B" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#F7CC4B" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#F7CC4B" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#F7CC4B" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="orange-pulse-4"
                    :ref="(el) => { if (el) gradientRefs['path-8'] = el as SVGLinearGradientElement }"
                    x1="711.12"
                    y1="155.867"
                    x2="1299.5"
                    y2="409"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.055" stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.373" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#F7CC4B" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#F7CC4B" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#F7CC4B" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#F7CC4B" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#F7CC4B" stop-opacity="0" />
                </linearGradient>
                <linearGradient
                    id="orange-pulse-5"
                    :ref="(el) => { if (el) gradientRefs['path-12'] = el as SVGLinearGradientElement }"
                    x1="680.411"
                    y1="124.494"
                    x2="795.455"
                    y2="98.3336"
                    gradientUnits="userSpaceOnUse"
                >
                    <stop stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.055" stop-color="#FF7432" stop-opacity="1" />
                    <stop offset="0.373" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.5" stop-color="#F7CC4B" stop-opacity="1" />
                    <stop offset="0.6" stop-color="#F7CC4B" stop-opacity="0.8" />
                    <stop offset="0.7" stop-color="#F7CC4B" stop-opacity="0.4" />
                    <stop offset="0.8" stop-color="#F7CC4B" stop-opacity="0.2" />
                    <stop offset="0.9" stop-color="#F7CC4B" stop-opacity="0.1" />
                    <stop offset="1" stop-color="#F7CC4B" stop-opacity="0" />
                </linearGradient>
            </defs>

            <g clip-path="url(#clip0_24_78)">
                <path
                    d="M692.611 132.091H607.625C601.599 132.091 596.714 136.976 596.714 143.002V227.985C596.714 234.01 601.599 238.895 607.625 238.895H692.611C698.637 238.895 703.522 234.01 703.522 227.985V143.002C703.522 136.976 698.637 132.091 692.611 132.091Z"
                    fill="url(#paint0_linear_24_78)"
                />
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M670.443 174.014C670.457 174.07 670.47 174.125 670.47 174.181V183.178C670.47 183.414 670.346 183.635 670.138 183.746L662.582 188.1V196.709C662.582 196.944 662.457 197.166 662.249 197.277L646.486 206.344C646.444 206.372 646.416 206.372 646.375 206.385C646.361 206.385 646.347 206.399 646.333 206.399C646.278 206.413 646.222 206.427 646.167 206.427C646.111 206.427 646.056 206.413 646 206.399C645.987 206.399 645.973 206.385 645.945 206.372C645.903 206.358 645.876 206.344 645.834 206.33L630.084 197.263C629.876 197.152 629.752 196.931 629.752 196.695V169.717C629.752 169.661 629.766 169.606 629.779 169.55C629.779 169.536 629.793 169.509 629.807 169.495C629.821 169.467 629.835 169.425 629.849 169.398C629.863 169.37 629.876 169.356 629.89 169.342C629.904 169.315 629.932 169.287 629.946 169.259C629.96 169.245 629.987 169.231 630.015 169.217C630.043 169.204 630.057 169.176 630.084 169.162L637.959 164.629C638.056 164.573 638.167 164.546 638.292 164.546C638.403 164.546 638.514 164.573 638.625 164.629L646.499 169.162C646.527 169.176 646.541 169.204 646.569 169.217C646.597 169.231 646.61 169.245 646.638 169.273C646.666 169.301 646.68 169.328 646.694 169.356C646.707 169.37 646.721 169.398 646.735 169.412C646.749 169.439 646.763 169.481 646.777 169.509C646.791 169.522 646.791 169.55 646.804 169.564C646.818 169.62 646.832 169.675 646.832 169.73V186.588L653.404 182.804V174.181C653.404 174.125 653.418 174.07 653.432 174.014C653.432 174 653.445 173.973 653.459 173.959C653.473 173.931 653.487 173.889 653.501 173.862C653.515 173.834 653.529 173.82 653.542 173.806C653.556 173.779 653.584 173.751 653.598 173.737C653.612 173.723 653.639 173.709 653.667 173.682C653.695 173.668 653.709 173.64 653.737 173.626L661.611 169.093C661.708 169.037 661.819 169.01 661.944 169.01C662.055 169.01 662.166 169.037 662.277 169.093L670.152 173.626C670.179 173.64 670.207 173.668 670.221 173.682C670.235 173.695 670.263 173.709 670.29 173.737C670.318 173.765 670.332 173.792 670.346 173.82C670.36 173.834 670.373 173.862 670.387 173.876C670.401 173.903 670.415 173.945 670.429 173.973C670.443 173.987 670.443 174.014 670.457 174.028L670.443 174.014ZM669.153 182.804V175.317L666.394 176.898L662.582 179.088V186.575L669.153 182.79V182.804ZM661.279 196.334V188.848L657.535 190.983L646.832 197.083V204.639L661.279 196.321V196.334ZM631.083 170.867V196.334L645.529 204.653V197.097L637.987 192.827C637.959 192.813 637.945 192.785 637.918 192.772C637.904 192.758 637.876 192.744 637.848 192.73C637.821 192.702 637.807 192.688 637.793 192.661C637.779 192.633 637.751 192.619 637.737 192.591C637.724 192.564 637.71 192.536 637.696 192.508C637.682 192.48 637.668 192.467 637.668 192.439C637.654 192.411 637.654 192.369 637.654 192.342C637.654 192.314 637.64 192.286 637.64 192.272V174.666L633.828 172.475L631.069 170.895L631.083 170.867ZM638.306 165.96L631.748 169.744L638.306 173.529L644.864 169.744L638.306 165.973V165.96ZM641.716 189.541L645.529 187.351V170.881L642.77 172.462L638.957 174.652V191.122L641.716 189.541ZM661.944 170.424L655.386 174.208L661.944 177.993L668.502 174.208L661.944 170.437V170.424ZM661.292 179.116L657.48 176.926L654.721 175.345V182.831L658.533 185.022L661.292 186.602V179.116ZM646.194 195.974L655.816 190.484L660.627 187.739L654.069 183.968L646.513 188.321L639.637 192.286L646.194 196.002V195.974Z"
                    fill="white"
                />
                <path
                    d="M595.688 212.208H590.142C589.575 212.208 589.116 212.5 589.116 212.86V221.247C589.116 221.607 589.575 221.899 590.142 221.899H595.688C596.254 221.899 596.714 221.607 596.714 221.247V212.86C596.714 212.5 596.254 212.208 595.688 212.208Z"
                    fill="#808080"
                />
                <path
                    d="M595.688 181.611H590.142C589.575 181.611 589.116 181.903 589.116 182.263V190.65C589.116 191.01 589.575 191.302 590.142 191.302H595.688C596.254 191.302 596.714 191.01 596.714 190.65V182.263C596.714 181.903 596.254 181.611 595.688 181.611Z"
                    fill="#808080"
                />
                <path
                    d="M595.688 151.029H590.142C589.575 151.029 589.116 151.32 589.116 151.68V160.068C589.116 160.427 589.575 160.719 590.142 160.719H595.688C596.254 160.719 596.714 160.427 596.714 160.068V151.68C596.714 151.32 596.254 151.029 595.688 151.029Z"
                    fill="#808080"
                />
                <path
                    d="M710.094 212.208H704.548C703.982 212.208 703.522 212.5 703.522 212.86V221.247C703.522 221.607 703.982 221.899 704.548 221.899H710.094C710.661 221.899 711.12 221.607 711.12 221.247V212.86C711.12 212.5 710.661 212.208 710.094 212.208Z"
                    fill="#808080"
                />
                <path
                    d="M710.094 181.611H704.548C703.982 181.611 703.522 181.903 703.522 182.263V190.65C703.522 191.01 703.982 191.302 704.548 191.302H710.094C710.661 191.302 711.12 191.01 711.12 190.65V182.263C711.12 181.903 710.661 181.611 710.094 181.611Z"
                    fill="#808080"
                />
                <path
                    d="M710.094 151.029H704.548C703.982 151.029 703.522 151.32 703.522 151.68V160.068C703.522 160.427 703.982 160.719 704.548 160.719H710.094C710.661 160.719 711.12 160.427 711.12 160.068V151.68C711.12 151.32 710.661 151.029 710.094 151.029Z"
                    fill="#808080"
                />
                <path
                    d="M624.659 245.464L624.659 239.927C624.659 239.356 624.363 238.892 623.998 238.892L615.631 238.892C615.266 238.892 614.97 239.356 614.97 239.927L614.97 245.464C614.97 246.035 615.266 246.498 615.631 246.498L623.998 246.498C624.363 246.498 624.659 246.035 624.659 245.464Z"
                    fill="#808080"
                />
                <path
                    d="M654.959 245.464L654.959 239.927C654.959 239.356 654.663 238.892 654.298 238.892L645.931 238.892C645.566 238.892 645.27 239.356 645.27 239.927L645.27 245.464C645.27 246.035 645.566 246.498 645.931 246.498L654.298 246.498C654.663 246.498 654.959 246.035 654.959 245.464Z"
                    fill="#808080"
                />
                <path
                    d="M685.259 245.464L685.259 239.927C685.259 239.356 684.963 238.892 684.598 238.892L676.231 238.892C675.866 238.892 675.57 239.356 675.57 239.927L675.57 245.464C675.57 246.035 675.866 246.498 676.231 246.498L684.598 246.498C684.963 246.498 685.259 246.035 685.259 245.464Z"
                    fill="#808080"
                />
                <path
                    d="M624.659 131.06L624.659 125.524C624.659 124.952 624.363 124.489 623.998 124.489L615.631 124.489C615.266 124.489 614.97 124.952 614.97 125.524L614.97 131.06C614.97 131.632 615.266 132.095 615.631 132.095L623.998 132.095C624.363 132.095 624.659 131.632 624.659 131.06Z"
                    fill="#808080"
                />
                <path
                    d="M654.959 131.06L654.959 125.524C654.959 124.952 654.663 124.489 654.298 124.489L645.931 124.489C645.566 124.489 645.27 124.952 645.27 125.524L645.27 131.06C645.27 131.632 645.566 132.095 645.931 132.095L654.298 132.095C654.663 132.095 654.959 131.632 654.959 131.06Z"
                    fill="#808080"
                />
                <path
                    d="M685.259 131.06L685.259 125.524C685.259 124.952 684.963 124.489 684.598 124.489L676.231 124.489C675.866 124.489 675.57 124.952 675.57 125.524L675.57 131.06C675.57 131.632 675.866 132.095 676.231 132.095L684.598 132.095C684.963 132.095 685.259 131.632 685.259 131.06Z"
                    fill="#808080"
                />
                <g class="circuit-paths">
                    <path
                        v-for="pathConfig in paths"
                        :key="pathConfig.id"
                        :ref="(el) => { if (el) pathRefs[pathConfig.id] = el as SVGPathElement }"
                        :id="pathConfig.id"
                        :d="pathConfig.path"
                        fill="none"
                        stroke="#999999"
                        stroke-miterlimit="22.9256"
                    />
                </g>
                <g class="path-followers">
                    <path
                        v-for="pathConfig in paths"
                        :key="`follower-${pathConfig.id}`"
                        :d="pathConfig.path"
                        fill="none"
                        :stroke="getGradientUrl(pathConfig)"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        :stroke-dasharray="pathLengths[pathConfig.id] ? `${SEGMENT_LENGTH} ${pathLengths[pathConfig.id] + SEGMENT_LENGTH}` : `${SEGMENT_LENGTH} 1100`"
                        :stroke-dashoffset="pathLengths[pathConfig.id] ? `${SEGMENT_LENGTH}` : `${SEGMENT_LENGTH}`"
                        style="opacity: 0;"
                    >
                        <animate
                            attributeName="opacity"
                            values="0;1;1;0;0"
                            :keyTimes="`0;0.01;${pathConfig.duration / (pathConfig.duration + 2)};${(pathConfig.duration + 0.1) / (pathConfig.duration + 2)};1`"
                            :dur="`${pathConfig.duration + 2}s`"
                            :begin="`${pathConfig.delay}s`"
                            repeatCount="indefinite"
                        />
                        <animate
                            attributeName="stroke-dashoffset"
                            :values="pathLengths[pathConfig.id] ? `${SEGMENT_LENGTH};-${pathLengths[pathConfig.id]};-${pathLengths[pathConfig.id]};${SEGMENT_LENGTH}` : `${SEGMENT_LENGTH};-1000;-1000;${SEGMENT_LENGTH}`"
                            :keyTimes="`0;${pathConfig.duration / (pathConfig.duration + 2)};${(pathConfig.duration + 0.05) / (pathConfig.duration + 2)};1`"
                            :dur="`${pathConfig.duration + 2}s`"
                            :begin="`${pathConfig.delay}s`"
                            repeatCount="indefinite"
                            calcMode="linear"
                        />
                    </path>
                </g>
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M3.84441 93.1209C5.68834 93.1209 7.18565 94.6182 7.18565 96.462C7.18565 98.3059 5.68834 99.8031 3.84441 99.8031C2.00049 99.8031 0.503174 98.3059 0.503174 96.462C0.503174 94.6182 2.00049 93.1209 3.84441 93.1209Z"
                    stroke="#999999"
                    stroke-miterlimit="22.9256"
                />
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M650.118 376.962C651.962 376.962 653.459 378.459 653.459 380.303C653.459 382.146 651.962 383.644 650.118 383.644C648.274 383.644 646.777 382.146 646.777 380.303C646.777 378.459 648.274 376.962 650.118 376.962Z"
                    stroke="#999999"
                    stroke-miterlimit="22.9256"
                />
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M619.811 52.0851C621.655 52.0851 623.152 53.5823 623.152 55.4261C623.152 57.27 621.655 58.7672 619.811 58.7672C617.967 58.7672 616.47 57.27 616.47 55.4261C616.47 53.5823 617.967 52.0851 619.811 52.0851Z"
                    stroke="#999999"
                    stroke-miterlimit="22.9256"
                />
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M1054.38 376.629C1056.22 376.629 1057.72 378.126 1057.72 379.97C1057.72 381.814 1056.22 383.311 1054.38 383.311C1052.54 383.311 1051.04 381.814 1051.04 379.97C1051.04 378.126 1052.54 376.629 1054.38 376.629Z"
                    stroke="#999999"
                    stroke-miterlimit="22.9256"
                />
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M271.92 52.903C273.764 52.903 275.261 54.4002 275.261 56.2441C275.261 58.0879 273.764 59.5852 271.92 59.5852C270.076 59.5852 268.579 58.0879 268.579 56.2441C268.579 54.4002 270.076 52.903 271.92 52.903Z"
                    stroke="#999999"
                    stroke-miterlimit="22.9256"
                />
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M650.118 0.499084C651.962 0.499084 653.459 1.99634 653.459 3.84018C653.459 5.68402 651.962 7.18128 650.118 7.18128C648.274 7.18128 646.777 5.68402 646.777 3.84018C646.777 1.99634 648.274 0.499084 650.118 0.499084Z"
                    stroke="#999999"
                    stroke-miterlimit="22.9256"
                />
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M798.796 94.9925C800.64 94.9925 802.137 96.4897 802.137 98.3336C802.137 100.177 800.64 101.675 798.796 101.675C796.952 101.675 795.455 100.177 795.455 98.3336C795.455 96.4897 796.952 94.9925 798.796 94.9925Z"
                    stroke="#999999"
                    stroke-miterlimit="22.9256"
                />
            </g>
            <defs>
                <linearGradient id="paint0_linear_24_78" x1="644.78" y1="238.216" x2="644.78" y2="132.091" gradientUnits="userSpaceOnUse">
                    <stop />
                    <stop offset="1" stop-color="#1A1A1A" />
                </linearGradient>
                <clipPath id="clip0_24_78">
                    <rect width="1300" height="409" fill="white" />
                </clipPath>
            </defs>
        </svg>
    </div>
</template>
