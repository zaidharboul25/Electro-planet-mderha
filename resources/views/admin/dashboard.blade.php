@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Statistiques -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Clients</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($stats['total_clients']) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Produits</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($stats['total_products']) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Commandes</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($stats['total_orders']) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Chiffre d'affaires</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($stats['total_revenue'], 2) }} MAD</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-euro-sign fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Alertes -->
    <div class="col-xl-6 col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Alertes
                </h6>
            </div>
            <div class="card-body">
                @if($stats['pending_orders'] > 0)
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-clock me-2"></i>
                        <div>
                            <strong>{{ $stats['pending_orders'] }}</strong> commande(s) en attente de traitement
                        </div>
                    </div>
                @endif
                
                @if($stats['low_stock_products'] > 0)
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="fas fa-box-open me-2"></i>
                        <div>
                            <strong>{{ $stats['low_stock_products'] }}</strong> produit(s) en rupture de stock
                        </div>
                    </div>
                @endif
                
                @if($stats['pending_orders'] == 0 && $stats['low_stock_products'] == 0)
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <div>
                            Aucune alerte pour le moment
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Produits les plus vendus -->
    <div class="col-xl-6 col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-trophy me-2"></i>
                    Produits les plus vendus
                </h6>
            </div>
            <div class="card-body">
                @if($top_products->count() > 0)
                    @foreach($top_products as $product)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    {{ $loop->iteration }}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold">{{ $product->nom }}</div>
                                <div class="text-muted small">{{ $product->total_sold }} unités vendues</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Aucune donnée de vente disponible</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique des commandes -->
    <div class="col-xl-8 col-lg-7">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>
                    Commandes par mois (6 derniers mois)
                </h6>
            </div>
            <div class="card-body">
                <canvas id="ordersChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Commandes récentes -->
    <div class="col-xl-4 col-lg-5">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>
                    Commandes récentes
                </h6>
            </div>
            <div class="card-body">
                @if($recent_orders->count() > 0)
                    @foreach($recent_orders as $order)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-{{ $order->statut == 'pending' ? 'warning' : ($order->statut == 'delivered' ? 'success' : 'info') }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-shopping-cart fa-sm"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold">Commande #{{ $order->order_number }}</div>
                                <div class="text-muted small">
                                    {{ $order->client->nom ?? 'Client supprimé' }} - 
                                    {{ number_format($order->grand_total, 2) }} MAD
                                </div>
                                <div class="text-muted small">
                                    {{ $order->placed_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Aucune commande récente</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Graphique des commandes par mois
const ctx = document.getElementById('ordersChart').getContext('2d');
const ordersData = @json($orders_by_month);

const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
const labels = [];
const data = [];

// Créer les labels pour les 6 derniers mois
for (let i = 5; i >= 0; i--) {
    const date = new Date();
    date.setMonth(date.getMonth() - i);
    labels.push(months[date.getMonth()]);
    
    // Trouver les données correspondantes
    const monthData = ordersData.find(item => 
        item.month == (date.getMonth() + 1) && item.year == date.getFullYear()
    );
    data.push(monthData ? monthData.count : 0);
}

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Commandes',
            data: data,
            borderColor: 'rgb(102, 126, 234)',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>
@endsection
