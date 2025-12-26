<x-mail::message>
# Réinitialisation de votre mot de passe

Bonjour {{ $user->name }},

Vous avez demandé la réinitialisation de votre mot de passe pour votre compte Agrivision.

<x-mail::button :url="$url" color="primary">
Réinitialiser le mot de passe
</x-mail::button>

Ce lien expirera dans 60 minutes.

Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
