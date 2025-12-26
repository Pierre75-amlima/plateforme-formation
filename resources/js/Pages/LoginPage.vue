<template>
    <div class="auth-page">
        <NavBar />
        <section>
            <div>
                <div class="auth-layout">
                    <!-- Image Column -->
                    <div class="auth-images">
                        <div class="welcome-text">
                            <h1>Bienvenue sur <span>Agrivision</span></h1>
                            <p>
                                Connectez-vous pour accéder à vos formations et
                                ressources.
                            </p>
                        </div>
                        <img :src="connexion_image" alt="Image de connexion" />
                    </div>

                    <!-- Form Column -->
                    <div class="auth-form">
                        <h2>Se connecter</h2>
                        <form @submit.prevent="login">
                            <div class="form-group">
                                <label for="email">Adresse e-mail</label>
                                <input
                                    type="email"
                                    id="email"
                                    v-model="email"
                                    required
                                />
                            </div>
                            <div class="form-group password-input">
                                <label for="motdepasse">Mot de passe</label>
                                <input
                                    :type="
                                        passwordVisible ? 'text' : 'password'
                                    "
                                    id="motdepasse"
                                    v-model="motdepasse"
                                    required
                                />
                                <font-awesome-icon
                                    :icon="passwordVisible ? faEye : faEyeSlash"
                                    class="eye-icon"
                                    @click="togglePasswordVisibility"
                                />
                            </div>
                            <div class="form-actions">
                                <button
                                    type="submit"
                                    class="btn-primary"
                                    :disabled="loading"
                                >
                                    Se connecter
                                </button>
                                <div class="remember-me">
                                    <input
                                        type="checkbox"
                                        id="remember"
                                        v-model="remember"
                                    />
                                    <label for="remember">Se souvenir de moi</label>
                                </div>
                            </div>
                            <div v-if="errorMessage" class="error-message">
                                {{ errorMessage }}
                            </div>
                        </form>
                        <p class="signup-link">
                            Pas encore de compte ?
                            <a href="/choixprofile">Inscrivez-vous</a>
                        </p>
                        <p class="forgot-password">
                            <Link href="/forgot-password"
                                >Mot de passe oublié ?</Link
                            >
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <Footer />
    </div>
</template>

<script>
import NavBar from "/resources/js/Pages/NavBar.vue";
import Footer from "/resources/js/Pages/Footer.vue";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { faEye, faEyeSlash } from "@fortawesome/free-solid-svg-icons";
import { Link } from "@inertiajs/vue3";
import axios from "axios";
import connexion_image from "../../images/login1.jpg";

export default {
    name: "LoginPage",
    components: {
        NavBar,
        Footer,
        FontAwesomeIcon,
        Link,
    },
    data() {
        return {
            email: "",
            motdepasse: "",
            remember: false,
            passwordVisible: false,
            loading: false,
            errorMessage: "",
            faEye,
            faEyeSlash,
            connexion_image,
        };
    },
    methods: {
        togglePasswordVisibility() {
            this.passwordVisible = !this.passwordVisible;
        },
        async login() {
            this.loading = true;
            this.errorMessage = "";
            try {
                const response = await axios.post("/login", {
                    email: this.email,
                    password: this.motdepasse,
                    remember: this.remember,
                }, { withCredentials: true });

                if (response.data.role === "apprenant") {
                    localStorage.setItem("apprenant_connected", "1");
                    // Redirection après login
                    const redirect = localStorage.getItem(
                        "after_login_redirect"
                    );
                    if (redirect) {
                        localStorage.removeItem("after_login_redirect");
                        window.location.href = redirect;
                    } else {
                        window.location.href = "/formation";
                    }
                    return;
                }
                if (response.data.role === "administrateur") {
                    window.location.href = "/dashboard-admin";
                    return;
                }
                if (response.data.role === "formateur") {
                    window.location.href = "/dashboard-trainer";
                    return;
                }
                if (response.data.role === "pending_formateur") {
                    localStorage.setItem("pending_formateur_email", this.email);
                    window.location.href = "/saisir-code"; // Redirige vers la saisie du code
                    return;
                }

                this.errorMessage =
                    response.data.message || "Erreur de connexion.";
                this.loading = false;
            } catch (error) {
                if (error.response && error.response.data.message) {
                    this.errorMessage = error.response.data.message;
                } else {
                    this.errorMessage = "Une erreur est survenue.";
                }
                this.loading = false;
            }
        },
    },
};
import "../Styles/Login.css";
</script>
<style>
.error-message {
    color: red;
    margin-top: 10px;
}
</style>
