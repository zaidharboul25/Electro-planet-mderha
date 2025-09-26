<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture {{ $invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-info {
            float: left;
            width: 50%;
        }
        .invoice-info {
            float: right;
            width: 50%;
            text-align: right;
        }
        .clear {
            clear: both;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .invoice-number {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .client-info {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .client-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .totals {
            float: right;
            width: 300px;
            margin-top: 20px;
        }
        .total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding: 5px 0;
        }
        .total-final {
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #007bff;
            padding-top: 10px;
            margin-top: 10px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .logo {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <div class="company-info">
            <div class="logo">{{ $company['name'] }}</div>
            <div>{{ $company['address'] }}</div>
            <div>{{ $company['city'] }}</div>
            <div>Tél: {{ $company['phone'] }}</div>
            <div>Email: {{ $company['email'] }}</div>
        </div>
        <div class="invoice-info">
            <div class="invoice-title">FACTURE</div>
            <div class="invoice-number">{{ $invoice_number }}</div>
            <div>Date: {{ $invoice_date }}</div>
        </div>
        <div class="clear"></div>
    </div>

    <!-- Informations client -->
    <div class="client-info">
        <div class="client-title">Facturé à :</div>
        <div><strong>{{ $order->client->prenom }} {{ $order->client->nom }}</strong></div>
        <div>{{ $order->client->email }}</div>
        @if($order->client->telephone)
            <div>Tél: {{ $order->client->telephone }}</div>
        @endif
        @if($order->client->adresse)
            <div>{{ $order->client->adresse }}</div>
        @endif
    </div>

    <!-- Détails de la commande -->
    <div>
        <strong>Commande :</strong> {{ $order->order_number }}<br>
        <strong>Date de commande :</strong> {{ $order->placed_at->format('d/m/Y à H:i') }}<br>
        <strong>Statut :</strong> {{ ucfirst($order->statut) }}
    </div>

    <!-- Tableau des produits -->
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th class="text-right">Quantité</th>
                <th class="text-right">Prix unitaire</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->lignesCommande as $ligne)
                <tr>
                    <td>
                        <strong>{{ $ligne->produit->nom }}</strong>
                        @if($ligne->produit->description)
                            <br><small>{{ Str::limit($ligne->produit->description, 100) }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ $ligne->quantite }}</td>
                    <td class="text-right">{{ number_format($ligne->prix_unitaire, 2) }} MAD</td>
                    <td class="text-right">{{ number_format($ligne->prix_unitaire * $ligne->quantite, 2) }} MAD</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totaux -->
    <div class="totals">
        <div class="total-line">
            <span>Sous-total :</span>
            <span>{{ number_format($order->subtotal, 2) }} MAD</span>
        </div>
        @if($order->tax > 0)
            <div class="total-line">
                <span>TVA (10%) :</span>
                <span>{{ number_format($order->tax, 2) }} MAD</span>
            </div>
        @endif
        @if($order->shipping_cost > 0)
            <div class="total-line">
                <span>Frais de livraison :</span>
                <span>{{ number_format($order->shipping_cost, 2) }} MAD</span>
            </div>
        @else
            <div class="total-line">
                <span>Frais de livraison :</span>
                <span>Gratuit</span>
            </div>
        @endif
        @if($order->discount_total > 0)
            <div class="total-line">
                <span>Remise :</span>
                <span>-{{ number_format($order->discount_total, 2) }} MAD</span>
            </div>
        @endif
        <div class="total-line total-final">
            <span><strong>TOTAL :</strong></span>
            <span><strong>{{ number_format($order->grand_total, 2) }} MAD</strong></span>
        </div>
    </div>

    <div class="clear"></div>

    <!-- Informations de paiement -->
    @if($order->payments->count() > 0)
        <div style="margin-top: 30px;">
            <h4>Informations de paiement :</h4>
            @foreach($order->payments as $payment)
                <div style="margin-bottom: 10px;">
                    <strong>Méthode :</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}<br>
                    <strong>Statut :</strong> {{ ucfirst($payment->status) }}<br>
                    <strong>Montant :</strong> {{ number_format($payment->amount, 2) }} MAD<br>
                    @if($payment->transaction_id)
                        <strong>ID Transaction :</strong> {{ $payment->transaction_id }}<br>
                    @endif
                    @if($payment->paid_at)
                        <strong>Payé le :</strong> {{ $payment->paid_at->format('d/m/Y à H:i') }}
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- Pied de page -->
    <div class="footer">
        <p><strong>{{ $company['name'] }}</strong></p>
        <p>{{ $company['address'] }}, {{ $company['city'] }} | Tél: {{ $company['phone'] }} | Email: {{ $company['email'] }}</p>
        <p>Merci pour votre confiance !</p>
        <p><em>Cette facture a été générée automatiquement le {{ now()->format('d/m/Y à H:i') }}</em></p>
    </div>
</body>
</html>
