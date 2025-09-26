<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Produit;
use App\Models\Commande;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistiques générales avec gestion des tables manquantes
        $stats = [
            'total_clients' => $this->safeCount(Client::class),
            'total_products' => $this->safeCount(Produit::class),
            'total_orders' => $this->safeCount(Commande::class),
            'total_revenue' => $this->safeSum(Payment::class, 'amount', ['status' => 'captured']),
            'pending_orders' => $this->safeCount(Commande::class, ['statut' => 'pending']),
            'low_stock_products' => $this->safeCount(Produit::class, ['stock' => '<', 'value' => 10]),
        ];

        // Commandes récentes
        $recent_orders = $this->safeQuery(function() {
            return Commande::with(['client', 'lignesCommande.produit'])
                ->orderBy('placed_at', 'desc')
                ->limit(5)
                ->get();
        }, collect());

        // Graphique des commandes par mois (6 derniers mois)
        $orders_by_month = $this->safeQuery(function() {
            return Commande::select(
                    DB::raw('MONTH(placed_at) as month'),
                    DB::raw('YEAR(placed_at) as year'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('placed_at', '>=', now()->subMonths(6))
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();
        }, collect());

        // Produits les plus vendus
        $top_products = $this->safeQuery(function() {
            return DB::table('LigneCommande')
                ->join('Produit', 'LigneCommande.id_produit', '=', 'Produit.id_produit')
                ->select('Produit.nom', DB::raw('SUM(LigneCommande.quantite) as total_sold'))
                ->groupBy('Produit.id_produit', 'Produit.nom')
                ->orderBy('total_sold', 'desc')
                ->limit(5)
                ->get();
        }, collect());

        return view('admin.dashboard', compact('stats', 'recent_orders', 'orders_by_month', 'top_products'));
    }

    private function safeCount($model, $conditions = [])
    {
        try {
            if (empty($conditions)) {
                return $model::count();
            }
            
            $query = $model::query();
            foreach ($conditions as $key => $value) {
                if ($key === 'value') continue;
                if ($key === 'stock' && isset($conditions['value'])) {
                    $query->where($key, $value, $conditions['value']);
                } else {
                    $query->where($key, $value);
                }
            }
            return $query->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function safeSum($model, $column, $conditions = [])
    {
        try {
            $query = $model::query();
            foreach ($conditions as $key => $value) {
                $query->where($key, $value);
            }
            return $query->sum($column);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function safeQuery($callback, $default = null)
    {
        try {
            return $callback();
        } catch (\Exception $e) {
            return $default;
        }
    }
}