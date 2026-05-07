<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Attestation informations CEE</title>

    <style>
        @page {
            margin: 22px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
            line-height: 1.32;
        }

        .top-reference {
            background: #e7e7e7;
            padding: 7px 9px;
            font-weight: bold;
            margin-bottom: 14px;
            font-size: 11px;
        }

        .question {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 13px;
        }

        .question td {
            vertical-align: top;
        }

        .question-text {
            width: 72%;
            padding-right: 16px;
            font-weight: bold;
        }

        .question-number {
            display: inline-block;
            width: 22px;
            font-weight: bold;
        }

        .question-label {
            display: inline;
        }

        .answer-zone {
            width: 28%;
        }

        .answer-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .answer-table td {
            text-align: center;
            font-weight: bold;
            padding: 0 4px 3px;
            font-size: 10.5px;
        }

        .box {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #111;
            line-height: 9px;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
        }

        .subline {
            margin-top: 8px;
            padding-left: 22px;
            font-weight: bold;
        }

        .answer-line {
            margin-top: 6px;
            margin-left: 22px;
            min-height: 16px;
            border-bottom: 1px solid #333;
            font-weight: normal;
            padding: 2px 4px 1px;
        }

        .answer-line.large {
            min-height: 25px;
        }

        .empty-space {
            min-height: 18px;
        }

        .signature-block {
            margin-top: 22px;
            background: #d9d9d9;
            padding: 14px 14px 46px;
        }

        .signature-title {
            margin: 0 0 18px;
            font-weight: bold;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .signature-table td {
            padding: 7px 0 12px;
            vertical-align: top;
            font-size: 11px;
        }

        .sig-label {
            width: 95px;
            font-weight: bold;
            white-space: nowrap;
        }

        .sig-label-large {
            width: 150px;
            font-weight: bold;
            white-space: nowrap;
        }

        .sig-value {
            font-weight: normal;
            padding-left: 6px;
        }
    </style>
</head>

<body>

@php
    $checked = function ($field, $value) use ($data) {
        return isset($data[$field]) && $data[$field] === $value ? 'X' : '';
    };

    $value = function ($field) use ($data) {
        return $data[$field] ?? '';
    };
@endphp

<div class="top-reference">
    Nos références : {{ $value('references') }}
</div>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">1°</span>
            <span class="question-label">
                Avez-vous signé un devis avec prime de CEE du demandeur TOTALENERGIES Electricité et Gaz France ?
            </span>
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Oui</td>
                    <td>Non</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q1_devis_prime_cee', 'Oui') }}</span></td>
                    <td><span class="box">{{ $checked('q1_devis_prime_cee', 'Non') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">2°</span>
            <span class="question-label">
                La date de signature du devis est-elle la suivante ?
            </span>

            <div class="subline">27/12/2024</div>
            <div class="subline">Si non, précisez la date</div>

            @if(!empty($data['q2_date_si_non']))
                <div class="answer-line">{{ $value('q2_date_si_non') }}</div>
            @else
                <div class="empty-space"></div>
            @endif
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Oui</td>
                    <td>Non</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q2_date_signature_correcte', 'Oui') }}</span></td>
                    <td><span class="box">{{ $checked('q2_date_signature_correcte', 'Non') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">3°</span>
            <span class="question-label">
                S’agit-il d’un éclairage public ou privé ?
            </span>
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Public</td>
                    <td>Privé</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q3_type_eclairage', 'Public') }}</span></td>
                    <td><span class="box">{{ $checked('q3_type_eclairage', 'Privé') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">4°</span>
            <span class="question-label">
                Est-ce que les nouveaux luminaires installés viennent bien en remplacement de luminaires préexistants ?
            </span>
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Oui</td>
                    <td>Non</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q4_remplacement_luminaires', 'Oui') }}</span></td>
                    <td><span class="box">{{ $checked('q4_remplacement_luminaires', 'Non') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">5°</span>
            <span class="question-label">
                Le cas échéant, quel type d’éclairage précédent était installé sur le site et combien de luminaires ?
            </span>

            @if(!empty($data['q5_type_eclairage_precedent']))
                <div class="answer-line large">{{ $value('q5_type_eclairage_precedent') }}</div>
            @else
                <div class="empty-space"></div>
            @endif
        </td>

        <td class="answer-zone"></td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">6°</span>
            <span class="question-label">
                L’installation actuelle est-elle raccordée au réseau électrique ?
            </span>
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Oui</td>
                    <td>Non</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q6_raccorde_reseau', 'Oui') }}</span></td>
                    <td><span class="box">{{ $checked('q6_raccorde_reseau', 'Non') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">7°</span>
            <span class="question-label">
                L’installation actuelle est-elle sur piquets solaires ?
            </span>
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Oui</td>
                    <td>Non</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q7_piquets_solaires', 'Oui') }}</span></td>
                    <td><span class="box">{{ $checked('q7_piquets_solaires', 'Non') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">8°</span>
            <span class="question-label">
                Est-ce que la société ci-dessous a réalisé l’installation ?
            </span>

            <div class="subline">LE POLE ENERGIE</div>
            <div class="subline">Si non, quelle société est intervenue ?</div>

            @if(!empty($data['q8_societe_si_non']))
                <div class="answer-line">{{ $value('q8_societe_si_non') }}</div>
            @else
                <div class="empty-space"></div>
            @endif
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Oui</td>
                    <td>Non</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q8_societe_realisation', 'Oui') }}</span></td>
                    <td><span class="box">{{ $checked('q8_societe_realisation', 'Non') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">9°</span>
            <span class="question-label">
                Quel est le nombre de luminaires réellement installé ?
            </span>

            @if(!empty($data['q9_nombre_luminaires']))
                <div class="answer-line">{{ $value('q9_nombre_luminaires') }}</div>
            @else
                <div class="empty-space"></div>
            @endif
        </td>

        <td class="answer-zone"></td>
    </tr>
</table>

<table class="question">
    <tr>
        <td class="question-text">
            <span class="question-number">10°</span>
            <span class="question-label">
                Certains luminaires ont-ils été installés en intérieur ?
            </span>
        </td>

        <td class="answer-zone">
            <table class="answer-table">
                <tr>
                    <td>Oui</td>
                    <td>Non</td>
                </tr>
                <tr>
                    <td><span class="box">{{ $checked('q10_luminaires_interieur', 'Oui') }}</span></td>
                    <td><span class="box">{{ $checked('q10_luminaires_interieur', 'Non') }}</span></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<div class="signature-block">
    <p class="signature-title">
        J’atteste sur l’honneur l’exactitude des informations données.
    </p>

    <table class="signature-table">
        <tr>
            <td class="sig-label">NOM :</td>
            <td class="sig-value">{{ $value('nom') }}</td>

            <td class="sig-label">Prénom :</td>
            <td class="sig-value">{{ $value('prenom') }}</td>
        </tr>

        <tr>
            <td class="sig-label-large">Date de signature :</td>
            <td class="sig-value">{{ $value('date_signature_formatee') }}</td>

            <td class="sig-label">Signature :</td>
            <td class="sig-value">{{ $value('signature') }}</td>
        </tr>
    </table>
</div>

</body>
</html>
