<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Afficher le formulaire de paiement
     */
    public function create($orderId)
    {
        $commande = Commande::where('customer_id', Auth::guard('client')->id())
            ->where('order_id', $orderId)
            ->with(['lignesCommande.produit'])
            ->firstOrFail();
            
        if ($commande->statut !== 'pending') {
            return redirect()->route('orders.show', $commande->order_id)
                ->with('error', 'Cette commande a déjà été traitée.');
        }
        
        return view('client.payment.create', compact('commande'));
    }
    
    /**
     * Traiter le paiement
     */
    public function process(Request $request, $orderId)
    {
        $request->validate([
            'payment_method' => 'required|in:carte_bancaire,paypal,paybox',
            'card_number' => 'required_if:payment_method,carte_bancaire|string|size:16',
            'expiry_date' => 'required_if:payment_method,carte_bancaire|string|size:5',
            'cvv' => 'required_if:payment_method,carte_bancaire|string|size:3',
        ]);
        
        $commande = Commande::where('customer_id', Auth::guard('client')->id())
            ->where('order_id', $orderId)
            ->firstOrFail();
            
        if ($commande->statut !== 'pending') {
            return redirect()->back()->with('error', 'Cette commande a déjà été traitée.');
        }
        
        // Créer l'enregistrement de paiement
        $payment = new Payment();
        $payment->order_id = $commande->order_id;
        $payment->payment_method = $request->payment_method;
        $payment->status = 'initiated';
        $payment->amount = $commande->grand_total;
        $payment->transaction_id = 'TXN-' . strtoupper(substr(md5(uniqid()), 0, 12));
        $payment->save();
        
        // Simuler le traitement du paiement (dans un vrai projet, intégrer avec un service de paiement)
        $this->simulatePayment($payment);
        
        if ($payment->status === 'captured') {
            // Mettre à jour le statut de la commande
            $commande->statut = 'processing';
            $commande->save();
            
            return redirect()->route('payment.success', $payment->payment_id)
                ->with('success', 'Paiement effectué avec succès!');
        } else {
            return redirect()->route('payment.failed', $payment->payment_id)
                ->with('error', 'Le paiement a échoué. Veuillez réessayer.');
        }
    }
    
    /**
     * Page de succès du paiement
     */
    public function success($paymentId)
    {
        $payment = Payment::where('order_id', function($query) {
            $query->select('order_id')
                  ->from('Commande')
                  ->where('customer_id', Auth::guard('client')->id());
        })->findOrFail($paymentId);
        
        $commande = $payment->commande;
        
        return view('client.payment.success', compact('payment', 'commande'));
    }
    
    /**
     * Page d'échec du paiement
     */
    public function failed($paymentId)
    {
        $payment = Payment::where('order_id', function($query) {
            $query->select('order_id')
                  ->from('Commande')
                  ->where('customer_id', Auth::guard('client')->id());
        })->findOrFail($paymentId);
        
        $commande = $payment->commande;
        
        return view('client.payment.failed', compact('payment', 'commande'));
    }
    
    /**
     * Simuler le traitement du paiement (à remplacer par une vraie intégration)
     */
    private function simulatePayment(Payment $payment)
    {
        // Simuler un délai de traitement
        sleep(2);
        
        // Simuler un taux de succès de 90%
        if (rand(1, 10) <= 9) {
            $payment->status = 'captured';
            $payment->paid_at = now();
            $payment->save();
        } else {
            $payment->status = 'failed';
            $payment->save();
        }
    }
}
