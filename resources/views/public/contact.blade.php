@extends('layouts.app')

@section('title', 'Contact - Rotary Club')

@section('content')
<!-- Style intégré directement -->
<style>
    .contact-container {
        display: flex;
        justify-content: center; /* centre horizontalement */
        align-items: center;     /* centre verticalement si nécessaire */
        margin-top: 50px;
        margin-bottom: 50px;
    }

    .contact-form {
        width: 100%;
        max-width: 600px;       /* largeur max du formulaire */
        padding: 30px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background-color: #f9f9f9;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .contact-form h1 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 28px;
        color: #333;
    }

    .contact-form label {
        font-weight: 500;
        margin-bottom: 5px;
        display: block;
        color: #555;
    }

    .contact-form input,
    .contact-form textarea {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }

    .contact-form button {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        color: #fff;
        font-size: 18px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .contact-form button:hover {
        background-color: #0056b3;
    }
</style>

<div class="contact-container">
    <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
        @csrf
        <h1>Contactez-nous</h1>
        <div>
            <label>Nom complet</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Message</label>
            <textarea name="message" rows="5" required></textarea>
        </div>
        <button type="submit">Envoyer</button>
    </form>
</div>
@endsection
