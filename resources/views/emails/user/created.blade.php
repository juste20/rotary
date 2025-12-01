@component('mail::message')

# Bonjour {{ $user->name }},

Votre compte sur la plateforme du **Rotary Club** a été créé par l’administrateur.

Voici vos identifiants de connexion :

**Email :** {{ $user->email }}  
**Mot de passe provisoire :** {{ $password }}

@component('mail::button', ['url' => url('/login')])
Se connecter
@endcomponent

Une fois connecté, pensez à modifier votre mot de passe.

Merci,  
L’équipe Rotary Club

@endcomponent
