<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
const props = defineProps({ patients: Object, filters: Object });
const search = useForm({ search: props.filters.search ?? '' });
const submitSearch = () => search.get(route('professional.patients.index'), { preserveState: true, replace: true });
</script>
<template>
    <Head title="Pacientes" />
    <ProfessionalLayout title="Pacientes">
        <div v-if="$page.props.flash.success" class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $page.props.flash.success }}</div>
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><form class="flex max-w-md flex-1 gap-2" @submit.prevent="submitSearch"><input v-model="search.search" type="search" placeholder="Buscar por nombre o apellido" class="min-w-0 flex-1 rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500" /><button class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium">Buscar</button></form><Link :href="route('professional.patients.create')" class="rounded-xl bg-teal-600 px-4 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-teal-700">Nuevo paciente</Link></div>
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div v-if="patients.data.length" class="divide-y divide-slate-100"><Link v-for="patient in patients.data" :key="patient.id" :href="route('professional.patients.show', patient.id)" class="flex items-center justify-between gap-4 p-4 hover:bg-slate-50 sm:px-6"><div class="min-w-0"><p class="truncate font-medium">{{ patient.full_name }}</p><p class="mt-1 text-sm text-slate-500">{{ patient.age !== null ? `${patient.age} años` : 'Edad no informada' }}<span v-if="patient.occupation"> · {{ patient.occupation }}</span></p></div><span class="text-sm font-medium text-teal-700">Ver ficha →</span></Link></div>
            <div v-else class="px-6 py-16 text-center"><p class="font-medium">No encontramos pacientes</p><p class="mt-1 text-sm text-slate-500">{{ filters.search ? 'Probá con otra búsqueda.' : 'Creá tu primer paciente para comenzar.' }}</p></div>
        </section>
        <nav v-if="patients.last_page > 1" class="mt-5 flex flex-wrap gap-2"><Link v-for="link in patients.links" :key="link.label" :href="link.url ?? ''" class="rounded-lg border px-3 py-2 text-sm" :class="[link.active ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-300 bg-white', !link.url ? 'pointer-events-none opacity-40' : '']" v-html="link.label" /></nav>
    </ProfessionalLayout>
</template>
