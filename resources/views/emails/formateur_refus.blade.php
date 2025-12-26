<p>Bonjour Mr/Mme {{ $user->nom }},</p>
<p>Nous sommes désolés, votre demande pour devenir formateur a été refusée.</p>
@if($motif)
<p>Motif : {{ $motif }}</p>
@endif