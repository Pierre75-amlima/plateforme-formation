<template>
    <div class="auth-page">
        <NavBar />
        <section>
            <div class="auth-layout">
                <div class="auth-form">
                    <h2>Mot de passe oublié</h2>
                    <p>
                        Entrez votre adresse e-mail pour recevoir un lien de
                        réinitialisation.
                    </p>

                    <form @submit.prevent="sendResetLink">
                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input
                                type="email"
                                id="email"
                                v-model="email"
                                required
                            />
                        </div>

                        <button
                            type="submit"
                            class="btn-primary"
                            :disabled="form.processing"
                        >
                            Envoyer le lien
                        </button>

                        <p v-if="page.props.flash.status" class="success-message">
                            {{ page.props.flash.status }}
                        </p>
                        <p v-if="page.props.errors.email" class="error-message">
                            {{ page.props.errors.email }}
                        </p>
                    </form>

                    <p><Link href="/login">← Retour à la connexion</Link></p>
                </div>
            </div>
        </section>
        <Footer />
    </div>
</template>

<script setup>
import NavBar from "/resources/js/Pages/NavBar.vue";
import Footer from "/resources/js/Pages/Footer.vue";
import { usePage, useForm, Link } from "@inertiajs/vue3";
import { ref } from "vue";

const page = usePage();
const email = ref("");

const form = useForm({
    email: "",
});

const sendResetLink = () => {
    form.email = email.value;
    form.post("/forgot-password", {
        onSuccess: () => {
            // Reset form on success
            email.value = "";
        },
    });
};
</script>

<style>
.success-message {
    color: green;
    margin-top: 10px;
}
.error-message {
    color: red;
    margin-top: 10px;
}
</style>
