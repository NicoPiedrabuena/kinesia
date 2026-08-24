<script setup>
import { Link, usePage } from '@inertiajs/vue3';
defineProps({ title: { type: String, default: 'Inicio' } });
const user = usePage().props.auth.user;
const navigation = [['Inicio', 'patient.dashboard'], ['Mi rutina', 'patient.routines.index'], ['Calendario', 'patient.calendar'], ['Progreso', 'patient.progress'], ['Profesional', 'patient.professional']];
</script>
<template>
    <div class="min-h-screen bg-teal-50 pb-24 text-slate-900"><header class="bg-teal-700 text-white shadow-sm"><div class="mx-auto flex max-w-lg items-center justify-between px-4 py-4"><Link :href="route('patient.dashboard')" class="text-xl font-semibold">Kinesia</Link><div class="text-right"><p class="text-sm font-medium">{{ user.name }}</p><Link :href="route('logout')" method="post" as="button" class="text-xs text-teal-100 underline">Cerrar sesión</Link></div></div></header><main class="mx-auto max-w-lg px-4 py-6"><h1 class="mb-5 text-2xl font-semibold">{{ title }}</h1><slot /></main><nav class="fixed inset-x-0 bottom-0 z-20 border-t border-slate-200 bg-white"><div class="mx-auto flex max-w-lg justify-around px-1 py-2"><Link v-for="item in navigation" :key="item[1]" :href="route(item[1])" class="max-w-20 rounded-lg px-2 py-2 text-center text-[11px] font-medium" :class="route().current(item[1]) ? 'bg-teal-50 text-teal-700' : 'text-slate-500'">{{ item[0] }}</Link></div></nav></div>
</template>
