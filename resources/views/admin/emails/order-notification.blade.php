<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px 20px;
        }
        .order-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .order-info h3 {
            color: #007bff;
            margin-top: 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .info-label {
            font-weight: bold;
            color: #666;
        }
        .info-value {
            color: #333;
        }
        .message-content {
            white-space: pre-line;
            font-size: 16px;
            line-height: 1.8;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .footer p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .header {
                padding: 20px 15px;
            }
            .content {
                padding: 20px 15px;
            }
            .order-info {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- En-tête -->
        <div class="header">
            <div class="logo">ElectroShop</div>
            <h1>{{ $subject }}</h1>
        </div>

        <!-- Contenu principal -->
        <div class="content">
            <div class="message-content">{{ $messageContent }}</div>

            <!-- Informations de la commande -->
            <div class="order-info">
                <h3><i class="fas fa-receipt"></i> Détails de votre commande</h3>
                <div class="info-row">
                    <span class="info-label">Numéro de commande :</span>
                    <span class="info-value">{{ $order->order_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date de commande :</span>
                    <span class="info-value">{{ $order->placed_at->format('d/m/Y à H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Statut actuel :</span>
                    <span class="info-value">{{ ucfirst($order->statut) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Montant total :</span>
                    <span class="info-value"><strong>{{ number_format($order->grand_total, 2) }} MAD</strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nombre d'articles :</span>
                    <span class="info-value">{{ $order->lignesCommande->count() }}</span>
                </div>
            </div>

            <!-- Articles commandés -->
            @if($order->lignesCommande->count() > 0)
                <div style="margin: 20px 0;">
                    <h4 style="color: #007bff;">Articles commandés :</h4>
                    @foreach($order->lignesCommande as $ligne)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong>{{ $ligne->produit->nom }}</strong>
                                <br>
                                <small style="color: #666;">Quantité: {{ $ligne->quantite }}</small>
                            </div>
                            <div style="text-align: right;">
                                <strong>{{ number_format($ligne->prix_unitaire * $ligne->quantite, 2) }} MAD</strong>
                                <br>
                                <small style="color: #666;">{{ number_format($ligne->prix_unitaire, 2) }} MAD × {{ $ligne->quantite }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Actions -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('orders.show', $order->order_id) }}" class="btn">
                    Voir ma commande
                </a>
            </div>
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <p><strong>ElectroShop</strong></p>
            <p>123 Avenue Mohammed V, Casablanca, 20000</p>
            <p>Tél: +212 5 22 12 34 56 | Email: contact@electroshop.com</p>
            <p>Merci pour votre confiance !</p>
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #dee2e6;">
            <p style="font-size: 12px; color: #999;">
                Cet email a été envoyé automatiquement le {{ now()->format('d/m/Y à H:i') }}<br>
                Si vous ne souhaitez plus recevoir ces notifications, 
                <a href="mailto:contact@electroshop.com" style="color: #007bff;">contactez-nous</a>
            </p>
        </div>
    </div>
</body>
</html>
