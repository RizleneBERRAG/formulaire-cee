<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire CEE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/formulaire-cee.css') }}">
</head>
<body>

<main class="page-wrapper">

    <section class="form-card">

        <div class="form-header">
            <p class="eyebrow">Formulaire CEE</p>
            <h1>Attestation d’informations luminaire</h1>
            <p>
                Remplissez les champs ci-dessous. Les réponses seront ensuite reprises automatiquement
                dans un PDF au même format que le document original.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Il manque certaines informations :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('formulaire.pdf') }}" method="POST" class="cee-form">
            @csrf

            <div class="field full">
                <label for="references">Nos références</label>
                <input
                    type="text"
                    id="references"
                    name="references"
                    value="{{ old('references') }}"
                    placeholder="Ex : 10232OBL/81433 - LPE-2024..."
                >
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>1°</span>
                    <p>Avez-vous signé un devis avec prime de CEE du demandeur TOTALENERGIES Electricité et Gaz France ?</p>
                </div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q1_devis_prime_cee" value="Oui" {{ old('q1_devis_prime_cee') === 'Oui' ? 'checked' : '' }} required>
                        Oui
                    </label>

                    <label>
                        <input type="radio" name="q1_devis_prime_cee" value="Non" {{ old('q1_devis_prime_cee') === 'Non' ? 'checked' : '' }}>
                        Non
                    </label>
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>2°</span>
                    <p>La date de signature du devis est-elle la suivante ?</p>
                </div>

                <div class="fixed-date">27/12/2024</div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q2_date_signature_correcte" value="Oui" {{ old('q2_date_signature_correcte') === 'Oui' ? 'checked' : '' }} required>
                        Oui
                    </label>

                    <label>
                        <input type="radio" name="q2_date_signature_correcte" value="Non" {{ old('q2_date_signature_correcte') === 'Non' ? 'checked' : '' }}>
                        Non
                    </label>
                </div>

                <div class="field inline-field">
                    <label for="q2_date_si_non">Si non, précisez la date</label>
                    <input
                        type="text"
                        id="q2_date_si_non"
                        name="q2_date_si_non"
                        value="{{ old('q2_date_si_non') }}"
                        placeholder="Ex : 28/12/2024"
                    >
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>3°</span>
                    <p>S’agit-il d’un éclairage public ou privé ?</p>
                </div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q3_type_eclairage" value="Public" {{ old('q3_type_eclairage') === 'Public' ? 'checked' : '' }} required>
                        Public
                    </label>

                    <label>
                        <input type="radio" name="q3_type_eclairage" value="Privé" {{ old('q3_type_eclairage') === 'Privé' ? 'checked' : '' }}>
                        Privé
                    </label>
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>4°</span>
                    <p>Est-ce que les nouveaux luminaires installés viennent bien en remplacement de luminaires préexistants ?</p>
                </div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q4_remplacement_luminaires" value="Oui" {{ old('q4_remplacement_luminaires') === 'Oui' ? 'checked' : '' }} required>
                        Oui
                    </label>

                    <label>
                        <input type="radio" name="q4_remplacement_luminaires" value="Non" {{ old('q4_remplacement_luminaires') === 'Non' ? 'checked' : '' }}>
                        Non
                    </label>
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>5°</span>
                    <p>Le cas échéant, quel type d’éclairage précédent était installé sur le site et combien de luminaires ?</p>
                </div>

                <div class="field full">
                    <textarea
                        name="q5_type_eclairage_precedent"
                        rows="3"
                        placeholder="Ex : anciens luminaires LED, 12 luminaires..."
                    >{{ old('q5_type_eclairage_precedent') }}</textarea>
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>6°</span>
                    <p>L’installation actuelle est-elle raccordée au réseau électrique ?</p>
                </div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q6_raccorde_reseau" value="Oui" {{ old('q6_raccorde_reseau') === 'Oui' ? 'checked' : '' }} required>
                        Oui
                    </label>

                    <label>
                        <input type="radio" name="q6_raccorde_reseau" value="Non" {{ old('q6_raccorde_reseau') === 'Non' ? 'checked' : '' }}>
                        Non
                    </label>
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>7°</span>
                    <p>L’installation actuelle est-elle sur piquets solaires ?</p>
                </div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q7_piquets_solaires" value="Oui" {{ old('q7_piquets_solaires') === 'Oui' ? 'checked' : '' }} required>
                        Oui
                    </label>

                    <label>
                        <input type="radio" name="q7_piquets_solaires" value="Non" {{ old('q7_piquets_solaires') === 'Non' ? 'checked' : '' }}>
                        Non
                    </label>
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>8°</span>
                    <p>Est-ce que la société ci-dessous a réalisé l’installation ?</p>
                </div>

                <div class="company-name">LE POLE ENERGIE</div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q8_societe_realisation" value="Oui" {{ old('q8_societe_realisation') === 'Oui' ? 'checked' : '' }} required>
                        Oui
                    </label>

                    <label>
                        <input type="radio" name="q8_societe_realisation" value="Non" {{ old('q8_societe_realisation') === 'Non' ? 'checked' : '' }}>
                        Non
                    </label>
                </div>

                <div class="field inline-field">
                    <label for="q8_societe_si_non">Si non, quelle société est intervenue ?</label>
                    <input
                        type="text"
                        id="q8_societe_si_non"
                        name="q8_societe_si_non"
                        value="{{ old('q8_societe_si_non') }}"
                        placeholder="Nom de la société"
                    >
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>9°</span>
                    <p>Quel est le nombre de luminaires réellement installé ?</p>
                </div>

                <div class="field short-field">
                    <input
                        type="text"
                        name="q9_nombre_luminaires"
                        value="{{ old('q9_nombre_luminaires') }}"
                        placeholder="Ex : 12"
                    >
                </div>
            </div>

            <div class="question-block">
                <div class="question-text">
                    <span>10°</span>
                    <p>Certains luminaires ont-ils été installés en intérieur ?</p>
                </div>

                <div class="radio-row">
                    <label>
                        <input type="radio" name="q10_luminaires_interieur" value="Oui" {{ old('q10_luminaires_interieur') === 'Oui' ? 'checked' : '' }} required>
                        Oui
                    </label>

                    <label>
                        <input type="radio" name="q10_luminaires_interieur" value="Non" {{ old('q10_luminaires_interieur') === 'Non' ? 'checked' : '' }}>
                        Non
                    </label>
                </div>
            </div>

            <div class="signature-box">
                <p>J’atteste sur l’honneur l’exactitude des informations données.</p>

                <div class="signature-grid">
                    <div class="field">
                        <label for="nom">Nom <span class="optional"></span></label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            value="{{ old('nom') }}"
                            placeholder="Nom"
                        >
                    </div>

                    <div class="field">
                        <label for="prenom">Prénom <span class="optional"></span></label>
                        <input
                            type="text"
                            id="prenom"
                            name="prenom"
                            value="{{ old('prenom') }}"
                            placeholder="Prénom"
                        >
                    </div>

                    <div class="field">
                        <label for="date_signature">Date de signature <span class="optional"></span></label>
                        <input
                            type="date"
                            id="date_signature"
                            name="date_signature"
                            value="{{ old('date_signature') }}"
                            placeholder="jj/mm/aaaa"
                        >
                    </div>

                    <div class="field">
                        <label for="signature">Signature <span class="optional"></span></label>
                        <input
                            type="text"
                            id="signature"
                            name="signature"
                            value="{{ old('signature') }}"
                            placeholder="Signature"
                        >
                    </div>
                </div>
            </div>

            <div class="actions">
                <button type="submit">Générer le PDF</button>
            </div>

        </form>

    </section>

</main>

</body>
</html>
