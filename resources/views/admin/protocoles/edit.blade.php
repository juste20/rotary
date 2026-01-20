@extends('layouts.admin')

@section('page-title', 'Modifier le protocole')

@section('content')
<div class="card">

    <h2 style="margin-bottom:20px;">Modifier le protocole</h2>

    <form action="{{ route('admin.protocoles.update', $protocole) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Sélection du membre -->
        <div class="form-group">
            <label for="membre_id">Membre :</label>
            <select name="membre_id" id="membre_id" class="form-input" required>
                @foreach($membres as $membre)
                    <option value="{{ $membre->id }}" {{ $protocole->membre_id == $membre->id ? 'selected' : '' }}>
                        {{ $membre->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Statut -->
        <div class="form-group">
            <label for="statut">Statut :</label>
            <select name="statut" id="statut" class="form-input" required>
                <option value="Présent" {{ $protocole->statut == 'Présent' ? 'selected' : '' }}>Présent</option>
                <option value="Absent" {{ $protocole->statut == 'Absent' ? 'selected' : '' }}>Absent</option>
                <option value="Excusé" {{ $protocole->statut == 'Excusé' ? 'selected' : '' }}>Excusé</option>
            </select>
        </div>

        <button type="submit" class="btn btn-submit">Mettre à jour</button>
        <a href="{{ route('admin.protocoles.index') }}" class="btn btn-cancel">Annuler</a>
    </form>
</div>

<!-- Script pour ajouter dynamiquement des visiteurs -->
<script>
document.getElementById('addVisitorBtn').addEventListener('click', function() {
    const container = document.getElementById('visiteursContainer');
    const visitorHTML = `
        <div class="visitor-block" style="margin-bottom:10px; padding:10px; border:1px solid #ccc; border-radius:4px;">
            <input type="text" name="visiteurs[nom][]" placeholder="Nom" class="form-input" required style="margin-bottom:5px;">
            <input type="text" name="visiteurs[prenom][]" placeholder="Prénom" class="form-input" required style="margin-bottom:5px;">
            <input type="text" name="visiteurs[club][]" placeholder="Club de provenance" class="form-input" style="margin-bottom:5px;">
            <input type="text" name="visiteurs[poste][]" placeholder="Poste" class="form-input" style="margin-bottom:5px;">
            <input type="tel" name="visiteurs[telephone][]" placeholder="Téléphone" class="form-input" style="margin-bottom:5px;">
            <input type="email" name="visiteurs[email][]" placeholder="Email" class="form-input">
        </div>
    `;
    container.insertAdjacentHTML('beforeend', visitorHTML);
});
</script>

<!-- Styles identiques au create -->
<style>
.form-group {
    margin-bottom:15px;
    display:flex;
    flex-direction:column;
}
.form-input {
    padding:8px;
    border-radius:4px;
    border:1px solid #ccc;
    width:100%;
    box-sizing:border-box;
}
.btn-submit {
    background-color:#28a745;
    color:white;
    padding:8px 16px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    margin-right:5px;
}
.btn-cancel {
    background-color:#6c757d;
    color:white;
    padding:8px 16px;
    border-radius:4px;
    text-decoration:none;
}
</style>
@endsection
