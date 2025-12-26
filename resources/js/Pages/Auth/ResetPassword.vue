<template>
    <div class="auth-page min-h-screen flex flex-col">
        <NavBar />

        <section class="flex-1 flex items-center justify-center bg-gray-900">
            <div
                class="auth-layout flex flex-col md:flex-row bg-gray-800 rounded-2xl shadow-lg overflow-hidden max-w-5xl w-full"
            >
                <!-- Image Column -->
                <div
                    class="auth-images hidden md:flex flex-col justify-center items-center bg-gray-700 p-8 w-1/2"
                >
                    <div class="welcome-text text-center mb-6">
                        <h1 class="text-3xl font-bold text-white">
                            Réinitialisation du mot de passe
                        </h1>
                        <p class="text-gray-300 mt-2">
                            Entrez votre nouveau mot de passe ci-dessous.
                        </p>
                    </div>
                    <img
                        :src="connexion_image"
                        alt="Image connexion"
                        class="rounded-lg"
                    />
                </div>

                <!-- Form Column -->
                <div class="auth-form flex-1 p-8">
                    <h2 class="text-2xl font-bold text-white mb-6 text-center">
                        Nouveau mot de passe
                    </h2>

                    <div
                        v-if="page.props.flash.status"
                        class="bg-green-600 text-white p-3 rounded mb-4 text-center"
                    >
                        {{ page.props.flash.status }}
                    </div>
                    <div
                        v-if="page.props.errors.email"
                        class="bg-red-600 text-white p-3 rounded mb-4 text-center"
                    >
                        {{ page.props.errors.email }}
                    </div>

                    <form @submit.prevent="submitForm">
                        <input type="hidden" v-model="token" />

                        <div class="mb-4">
                            <label class="block text-white mb-2">Email</label>
                            <input
                                type="email"
                                v-model="email"
                                required
                                class="w-full p-3 rounded border border-gray-600 bg-gray-900 text-white focus:outline-none focus:border-yellow-500"
                            />
                        </div>

                        <div class="mb-4">
                            <label class="block text-white mb-2"
                                >Nouveau mot de passe</label
                            >
                            <input
                                type="password"
                                v-model="password"
                                required
                                class="w-full p-3 rounded border border-gray-600 bg-gray-900 text-white focus:outline-none focus:border-yellow-500"
                            />
                        </div>

                        <div class="mb-6">
                            <label class="block text-white mb-2"
                                >Confirmer le mot de passe</label
                            >
                            <input
                                type="password"
                                v-model="password_confirmation"
                                required
                                class="w-full p-3 rounded border border-gray-600 bg-gray-900 text-white focus:outline-none focus:border-yellow-500"
                            />
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-yellow-500 text-gray-900 font-bold py-3 rounded hover:bg-yellow-600 transition"
                        >
                            Réinitialiser
                        </button>
                    </form>

                    <p class="text-center text-gray-400 mt-4">
                        <Link href="/login" class="hover:text-yellow-500"
                            >Retour à la connexion</Link
                        >
                    </p>
                </div>
            </div>
        </section>

        <Footer />
    </div>
</template>

<script setup>
import NavBar from "../../Pages/NavBar.vue";
import Footer from "../../Pages/Footer.vue";
import { Link, usePage, useForm } from "@inertiajs/vue3";
import connexion_image from "../../../images/login1.jpg";
import { ref } from "vue";
import { router } from "@inertiajs/vue3";

const page = usePage();
const props = page.props.value;

const token = ref(props.token || "");
const email = ref(props.email || "");
const password = ref("");
const password_confirmation = ref("");

const form = useForm({
    token: props.token || "",
    email: props.email || "",
    password: "",
    password_confirmation: "",
});

const submitForm = () => {
    form.token = token.value;
    form.email = email.value;
    form.password = password.value;
    form.password_confirmation = password_confirmation.value;

    form.post("/reset-password", {
        onSuccess: () => {
            // Reset form on success
            password.value = "";
            password_confirmation.value = "";
            // Redirect to login after successful password reset
            router.visit('/login');
        },
    });
};
</script>

<style scoped>
.auth-layout {
    min-height: 500px;
}
</style>
