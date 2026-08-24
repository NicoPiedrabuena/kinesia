<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
const props = defineProps({ exercises: Object, filters: Object, options: Object });
const filters = reactive({ search: props.filters.search ?? '', category: props.filters.category ?? '', body_area: props.filters.body_area ?? '', origin: props.filters.origin ?? '', status: props.filters.status ?? '' });
const apply = () => router.get(route('professional.exercises.index'), filters, { preserveState: true, replace: true });
const image = (exercise) => exercise.media.find((item) => item.type === 'image');
</script>
<template>
    <Head title="Ejercicios" />
    <ProfessionalLayout title="Biblioteca de ejercicios">
        <div v-if="$page.props.flash.success" class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $page.props.flash.success }}</div>
        <div class="mb-5 flex justify-end"><Link :href="route('professional.exercises.create')" class="rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Nuevo ejercicio</Link></div>
        <form class="mb-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-6" @submit.prevent="apply">
            <input v-model="filters.search" type="search" placeholder="Buscar ejercicio" class="rounded-xl border-slate-300 text-sm lg:col-span-2" />
            <select v-model="filters.category" class="rounded-xl border-slate-300 text-sm"><option value="">Categorías</option><option v-for="item in options.categories" :key="item">{{ item }}</option></select>
            <select v-model="filters.body_area" class="rounded-xl border-slate-300 text-sm"><option value="">Zonas</option><option v-for="item in options.bodyAreas" :key="item">{{ item }}</option></select>
            <select v-model="filters.origin" class="rounded-xl border-slate-300 text-sm"><option value="">Todos</option><option value="system">Del sistema</option><option value="mine">Mis ejercicios</option></select>
            <div class="flex gap-2"><select v-model="filters.status" class="min-w-0 flex-1 rounded-xl border-slate-300 text-sm"><option value="">Estado</option><option value="active">Activos</option><option value="inactive">Inactivos</option></select><button class="rounded-xl border border-slate-300 px-3 text-sm font-medium">Filtrar</button></div>
        </form>
        <div v-if="exercises.data.length" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <Link v-for="exercise in exercises.data" :key="exercise.id" :href="route('professional.exercises.show', exercise.id)" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <img v-if="image(exercise)" :src="route('professional.exercise-media.show', image(exercise).id)" class="h-40 w-full object-cover" alt="" />
                <div v-else class="grid h-40 place-items-center bg-gradient-to-br from-teal-50 to-sky-50 text-4xl text-teal-600">↗</div>
                <div class="p-4"><div class="flex items-start justify-between gap-3"><h2 class="font-semibold">{{ exercise.name }}</h2><span class="rounded-full px-2 py-1 text-xs" :class="exercise.active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'">{{ exercise.active ? 'Activo' : 'Inactivo' }}</span></div><p class="mt-2 text-sm text-slate-500">{{ exercise.category }} · {{ exercise.body_area }}</p><p class="mt-3 text-xs font-medium uppercase tracking-wide" :class="exercise.professional_id ? 'text-sky-700' : 'text-violet-700'">{{ exercise.professional_id ? 'Propio' : 'Sistema' }}</p></div>
            </Link>
        </div>
        <div v-else class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center"><p class="font-medium">No encontramos ejercicios</p><p class="mt-1 text-sm text-slate-500">Ajustá los filtros o creá uno nuevo.</p></div>
        <nav v-if="exercises.last_page > 1" class="mt-5 flex flex-wrap gap-2"><Link v-for="link in exercises.links" :key="link.label" :href="link.url ?? ''" class="rounded-lg border px-3 py-2 text-sm" :class="[link.active ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-300 bg-white', !link.url ? 'pointer-events-none opacity-40' : '']" v-html="link.label" /></nav>
    </ProfessionalLayout>
</template>
