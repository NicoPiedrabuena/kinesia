<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    professional: {
        type: Object,
        required: true,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    first_name: props.professional.first_name,
    last_name: props.professional.last_name,
    email: user.email,
    phone: props.professional.phone ?? '',
    license_number: props.professional.license_number ?? '',
    specialty: props.professional.specialty ?? '',
    social_links: {
        instagram: props.professional.social_links?.instagram ?? '',
        linkedin: props.professional.social_links?.linkedin ?? '',
    },
    contact_details: {
        address: props.professional.contact_details?.address ?? '',
    },
});
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">Perfil profesional</h2>

            <p class="mt-1 text-sm text-gray-600">
                Actualizá tus datos profesionales y de contacto.
            </p>
        </header>

        <form
            @submit.prevent="form.patch(route('profile.update'))"
            class="mt-6 space-y-6"
        >
            <div>
                <InputLabel for="first_name" value="Nombre" />

                <TextInput
                    id="first_name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.first_name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.first_name" />
            </div>

            <div>
                <InputLabel for="last_name" value="Apellido" />
                <TextInput id="last_name" v-model="form.last_name" type="text" class="mt-1 block w-full" required autocomplete="family-name" />
                <InputError class="mt-2" :message="form.errors.last_name" />
            </div>

            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <InputLabel for="phone" value="Teléfono" />
                    <TextInput id="phone" v-model="form.phone" type="tel" class="mt-1 block w-full" autocomplete="tel" />
                    <InputError class="mt-2" :message="form.errors.phone" />
                </div>
                <div>
                    <InputLabel for="license_number" value="Matrícula" />
                    <TextInput id="license_number" v-model="form.license_number" type="text" class="mt-1 block w-full" />
                    <InputError class="mt-2" :message="form.errors.license_number" />
                </div>
            </div>

            <div>
                <InputLabel for="specialty" value="Especialidad" />
                <TextInput id="specialty" v-model="form.specialty" type="text" class="mt-1 block w-full" />
                <InputError class="mt-2" :message="form.errors.specialty" />
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <InputLabel for="instagram" value="Instagram (URL)" />
                    <TextInput id="instagram" v-model="form.social_links.instagram" type="url" class="mt-1 block w-full" />
                    <InputError class="mt-2" :message="form.errors['social_links.instagram']" />
                </div>
                <div>
                    <InputLabel for="linkedin" value="LinkedIn (URL)" />
                    <TextInput id="linkedin" v-model="form.social_links.linkedin" type="url" class="mt-1 block w-full" />
                    <InputError class="mt-2" :message="form.errors['social_links.linkedin']" />
                </div>
            </div>

            <div>
                <InputLabel for="address" value="Dirección / datos de contacto" />
                <TextInput id="address" v-model="form.contact_details.address" type="text" class="mt-1 block w-full" />
                <InputError class="mt-2" :message="form.errors['contact_details.address']" />
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="mt-2 text-sm text-gray-800">
                    Your email address is unverified.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-green-600"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">Guardar</PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-gray-600"
                    >
                        Guardado.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
