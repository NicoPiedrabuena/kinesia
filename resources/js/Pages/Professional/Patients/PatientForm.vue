<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ patient: { type: Object, default: null } });
const value = (key, fallback = '') => props.patient?.[key] ?? fallback;
const form = useForm({
    first_name: value('first_name'), last_name: value('last_name'), birth_date: value('birth_date')?.slice(0, 10) ?? '',
    occupation: value('occupation'), physical_activity: value('physical_activity'), sedentary_hours: value('sedentary_hours'),
    sleep_hours: value('sleep_hours'), food_quality: value('food_quality'), injury_history: value('injury_history'),
    medications: value('medications'), notes: value('notes'),
});
const submit = () => props.patient
    ? form.patch(route('professional.patients.update', props.patient.id))
    : form.post(route('professional.patients.store'));
const inputClass = 'mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500';
</script>
<template>
    <form class="space-y-8" @submit.prevent="submit">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-semibold">Datos personales</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div><InputLabel for="first_name" value="Nombre *" /><TextInput id="first_name" v-model="form.first_name" :class="inputClass" required autofocus /><InputError class="mt-2" :message="form.errors.first_name" /></div>
                <div><InputLabel for="last_name" value="Apellido *" /><TextInput id="last_name" v-model="form.last_name" :class="inputClass" required /><InputError class="mt-2" :message="form.errors.last_name" /></div>
                <div><InputLabel for="birth_date" value="Fecha de nacimiento" /><TextInput id="birth_date" v-model="form.birth_date" type="date" :class="inputClass" /><InputError class="mt-2" :message="form.errors.birth_date" /></div>
                <div><InputLabel for="occupation" value="Ocupación" /><TextInput id="occupation" v-model="form.occupation" :class="inputClass" /><InputError class="mt-2" :message="form.errors.occupation" /></div>
            </div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-semibold">Hábitos y actividad</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2"><InputLabel for="physical_activity" value="Actividad física / deporte" /><textarea id="physical_activity" v-model="form.physical_activity" rows="3" :class="inputClass" /><InputError class="mt-2" :message="form.errors.physical_activity" /></div>
                <div><InputLabel for="sedentary_hours" value="Horas sentado por día" /><TextInput id="sedentary_hours" v-model="form.sedentary_hours" type="number" min="0" max="24" step="0.5" :class="inputClass" /><InputError class="mt-2" :message="form.errors.sedentary_hours" /></div>
                <div><InputLabel for="sleep_hours" value="Horas de sueño" /><TextInput id="sleep_hours" v-model="form.sleep_hours" type="number" min="0" max="24" step="0.5" :class="inputClass" /><InputError class="mt-2" :message="form.errors.sleep_hours" /></div>
                <div><InputLabel for="food_quality" value="Alimentación" /><select id="food_quality" v-model="form.food_quality" :class="inputClass"><option value="">Sin especificar</option><option value="very_good">Muy buena</option><option value="good">Buena</option><option value="regular">Regular</option><option value="bad">Mala</option><option value="very_bad">Muy mala</option></select><InputError class="mt-2" :message="form.errors.food_quality" /></div>
            </div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-semibold">Antecedentes</h2>
            <div class="mt-5 space-y-5"><div><InputLabel for="injury_history" value="Antecedentes de lesiones" /><textarea id="injury_history" v-model="form.injury_history" rows="3" :class="inputClass" /><InputError class="mt-2" :message="form.errors.injury_history" /></div><div><InputLabel for="medications" value="Medicación" /><textarea id="medications" v-model="form.medications" rows="3" :class="inputClass" /><InputError class="mt-2" :message="form.errors.medications" /></div><div><InputLabel for="notes" value="Observaciones" /><textarea id="notes" v-model="form.notes" rows="4" :class="inputClass" /><InputError class="mt-2" :message="form.errors.notes" /></div></div>
        </section>
        <div class="flex justify-end gap-3"><Link :href="patient ? route('professional.patients.show', patient.id) : route('professional.patients.index')" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Cancelar</Link><PrimaryButton :disabled="form.processing">{{ patient ? 'Guardar cambios' : 'Crear paciente' }}</PrimaryButton></div>
    </form>
</template>
