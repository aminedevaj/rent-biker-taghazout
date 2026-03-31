<!DOCTYPE html>
<html lang="fr">
<head>

  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Rent | contrat</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Image 3.png') }}">
<style>
    @page { margin: 10px; }
    body {
        font-family: 'Helvetica', 'Arial', sans-serif;
        font-size: 11px;
        color: #000;
        margin: 0;
        padding: 10px;
    }
    .container { border: 1.5px solid #000; padding: 10px; }
    
    /* Header */
    .header-table { width: 100%; margin-bottom: 15px; }
    h1 { text-align: center; font-size: 18px; margin: 0; text-transform: uppercase; }
    .subtitle { text-align: center; font-size: 14px; font-weight: bold; }

    /* Boxes */
    .section-grid { width: 100%; border-collapse: separate; border-spacing: 5px; }
    .box { 
        border: 1px solid #000; 
        padding: 8px; 
        height: 110px; 
        vertical-align: top; 
        position: relative; 
    }
    .title { font-weight: bold; border-bottom: 1px solid #eee; margin-bottom: 5px; font-size: 12px; }
    
    /* Watermark for empty second driver */
    .watermark {
        position: absolute;
        top: 30%;
        left: 10%;
        font-size: 40px;
        color: rgba(200, 200, 200, 0.4);
        transform: rotate(-30deg);
        font-weight: bold;
        z-index: 0;
    }

    /* Car Diagram Section */
    .damage-section { border: 1px solid #000; padding: 5px; margin: 5px; text-align: center; }
    .car-diagrams { width: 100%; margin-top: 5px; }
    
    /* Info Location */
    .info-table { width: 100%; }
    .info-table td { width: 50%; vertical-align: top; }

    /* Signatures */
    .sign-table { width: 100%; margin-top: 12px; border-collapse: collapse; }
    .sign-table td { border: 1px solid #000; width: 33.33%; height: 50px; text-align: center; vertical-align: top; padding-top: 5px; }
    
    .rtl { direction: rtl; font-family: 'aealarabiya', sans-serif; font-size: 12px; margin-top: 5px; }
    .fuel-gauge { float: right; border: 1px dashed #000; padding: 2px 5px; border-radius: 10px; }
</style>
</head>
<body>

<div class="container">
    <table class="header-table">
        <tr>
            <td width="20%">
                @if(file_exists(public_path('images/_Image 1 (1).jpg')))
                    <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/_Image 1 (1).jpg'))) }}" width="100">
                @else
                    
                    <small>Elite Rent</small>
                @endif
            </td>
            <td>
                <h1>CONTRAT DE LOCATION DE VOITURES</h1>
                <div class="subtitle">sans chauffeur</div>
            </td>
        </tr>
    </table>

    <table class="section-grid">
        <tr>
            <td class="box">
                <div class="title">INFO LOCATAIRE</div>
                <strong>Nom Prénom :</strong> {{ $reservation->fullname ?? '' }}<br>
                <strong>N° Permi :</strong> {{ $reservation->permit ?? '' }}<br>
                <strong>Téléphone :</strong> {{ $reservation->phone ?? '' }}<br>
                <strong>CIN :</strong> {{ $reservation->cin ?? '' }}<br>
                <strong>ADDRESS :</strong> {{ $reservation->address ?? '' }}
            </td>
            <td class="box">
                <div class="title">INFO LOUEUR</div>
                <strong>Agence :</strong> {{ $owner['agency'] ?? 'Elite Rent' }}<br>
                <strong>Téléphone 1 :</strong> {{ $owner['phone1'] ?? '+212 7 00 04 09 93' }}<br>
                <strong>Téléphone 2 :</strong> {{ $owner['phone2'] ?? '+212 7 00 04 09 94' }}<br>
                <strong>ADDRESS :</strong> {{ $owner['address'] ?? 'IMM 8 MAG 2 RDC AL MAJD 5 WISLANE' }}<br>
                <strong>Ville :</strong> {{ $owner['city'] ?? 'Meknes' }}
            </td>
        </tr>
        <tr>
            <td class="box">
                <div class="title">INFO 2ème CONDUCTEUR</div>
              
                Nom Prénom : {{ $secondDriver['name'] ?? '' }}<br>
                N° Permi : {{ $secondDriver['license'] ?? '' }}<br>
                CIN : {{ $secondDriver['cin'] ?? '' }}
            </td>
            <td class="box">
                <div class="title">INFO VEHICULE</div>
                @php $carData = json_decode($reservation->car, true); @endphp
                <strong>MARQUE :</strong> {{ $carData['brand'] ?? 'Volkswagen' }}<br>
                <strong>MODELE :</strong> {{ $carData['model'] ?? 'Golf' }}<br>
                <strong>IMMAT :</strong> {{ $carData['matriculation'] ?? '23397-b-20' }}<br>
                <strong>CARBURANT :</strong> {{ $carData['fuel_type'] ?? 'DIESEL' }}<br>
                KILOMETRAGE DEPART : ..........................<br>
                KILOMETRAGE RETOUR : ..........................
            </td>
        </tr>
    </table>

    <div class="damage-section">
     
       
<img src="{{ public_path('images/cc.jpg') }}" style="width: 500rem; margin-top: 2px;">

       

    
    </div>

    <div class="box" style="height: auto; text-align: center; margin: 5px 0;">
        Le locataire est seul responsable de délits contraventions de la circulation routiere.<br>
        <div class="rtl">المكتري هو المسؤول الوحيد عن الغرامات المالية الناتجة عن المخالفات الطرقية وكذا المتابعة الجمركية المقامة ضده.</div>
    </div>

    <div class="box" style="height: auto;">
        <table class="info-table">
            <tr>
                <td>
                    <div class="title">INFORMATION LOCATION &nbsp;&nbsp;&nbsp; <span style="font-weight: normal;"></span></div>
                    PRIX RESERVATION :<br>
                    RESTE A PAYER :<br>
                    Date et Heur Départ : <br>
                    Date et Heur Retour :
                </td>
                <td>
                    <div class="title">PRIX ADDITIONNEL</div>
                    Date et Heur Départ : .......................... <br/>
                    Date et Heur Retour : ..........................
                </td>
            </tr>
        </table>
    </div>

    <table class="sign-table">
        <tr>
            <td>Signature du locataire</td>
            <td>Signature 2ème locataire</td>
            <td>Signature du propriétaire</td>
        </tr>
    </table>
</div>

</body>
</html>