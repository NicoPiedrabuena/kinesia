<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
defineProps({ title: { type: String, default: 'Inicio' } });
const mobileMenuOpen = ref(false);
const user = computed(() => usePage().props.auth.user);
const initials = computed(() => user.value.name.split(' ').slice(0, 2).map((part) => part[0]).join('').toUpperCase());
const navigation = [
    ['Inicio', 'professional.dashboard'], ['Agenda', 'professional.appointments.*'], ['Pacientes', 'professional.patients.*'],
    ['Evaluaciones', 'professional.evaluations'], ['Evoluciones', 'professional.evolutions'], ['Ejercicios', 'professional.exercises.*'],
    ['Rutinas', 'professional.routines.*'], ['Seguimiento', 'professional.tracking'],
];
</script>
<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
            <div class="flex h-16 items-center justify-between px-4 lg:px-8">
                <div class="flex items-center gap-3"><button class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Abrir menú" @click="mobileMenuOpen = !mobileMenuOpen"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg></button><Link :href="route('professional.dashboard')" class="flex items-center gap-2 font-semibold text-teal-700"><span class="grid h-9 w-9 place-items-center rounded-xl bg-teal-600 text-lg text-white">K</span><span class="text-xl">Kinesia</span></Link></div>
                <div class="flex items-center gap-3"><div class="hidden text-right sm:block"><p class="text-sm font-medium">{{ user.name }}</p><p class="text-xs text-slate-500">Profesional</p></div><div class="grid h-9 w-9 place-items-center rounded-full bg-teal-100 text-sm font-semibold text-teal-700">{{ initials }}</div></div>
            </div>
        </header>
        <div v-if="mobileMenuOpen" class="fixed inset-0 z-20 bg-slate-950/30 lg:hidden" @click="mobileMenuOpen = false" />
        <div class="flex">
            <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-16 left-0 z-20 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform lg:sticky lg:top-16 lg:h-[calc(100vh-4rem)] lg:translate-x-0">
                <nav class="flex-1 space-y-1 overflow-y-auto p-4"><Link v-for="item in navigation" :key="item[1]" :href="route(item[1].replace('.*', '.index'))" class="flex rounded-xl px-4 py-2.5 text-sm font-medium transition" :class="route().current(item[1]) ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'" @click="mobileMenuOpen = false">{{ item[0] }}</Link></nav>
                <div class="space-y-1 border-t border-slate-200 p-4"><Link :href="route('profile.edit')" class="flex rounded-xl px-4 py-2.5 text-sm font-medium" :class="route().current('profile.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50'">Configuración y perfil</Link><Link :href="route('logout')" method="post" as="button" class="flex w-full rounded-xl px-4 py-2.5 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">Cerrar sesión</Link></div>
            </aside>
            <main class="min-w-0 flex-1 p-4 sm:p-6 lg:p-8"><div class="mx-auto max-w-6xl"><div class="mb-6"><p class="text-sm text-slate-500">Área profesional</p><h1 class="mt-1 text-2xl font-semibold tracking-tight">{{ title }}</h1></div><slot /></div></main>
        </div>
    </div>
</template>
