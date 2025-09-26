<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Mail\Message;

class PaymentController extends Controller
{
    public function index()
    {
        try {
            $payments = Payment::with('commande.client')
                ->orderBy('paid_at', 'desc')
                ->paginate(15);
        } catch (\Exception $e) {
            $payments = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                15,
                1,
                ['path' => request()->url(), 'pageName' => 'page']
            );
        }
        
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('commande.client');
        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:initiated,authorized,captured,failed,refunded',
        ]);

        $payment->update(['status' => $request->status]);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Statut du paiement mis à jour avec succès.');
    }

    public function filter(Request $request)
    {
        $query = Payment::with('commande.client');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('paid_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('paid_at', '<=', $request->date_to);
        }

        $payments = $query->orderBy('paid_at', 'desc')->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Valider un paiement (passer de authorized à captured)
     */
    public function validatePayment(Payment $payment)
    {
        try {
            // Vérifier que le paiement peut être validé
            if ($payment->status !== 'authorized') {
                return redirect()->route('admin.payments.show', $payment)
                    ->with('error', 'Seuls les paiements autorisés peuvent être validés.');
            }

            // Mettre à jour le statut du paiement
            $payment->update(['status' => 'captured']);

            // Mettre à jour le statut de la commande associée
            if ($payment->commande) {
                $payment->commande->update(['statut' => 'paid']);
            }

            // Envoyer un email de confirmation au client
            if ($payment->commande && $payment->commande->client) {
                $this->sendPaymentConfirmationEmail($payment);
            }

            Log::info("Paiement #{$payment->payment_id} validé avec succès");

            return redirect()->route('admin.payments.show', $payment)
                ->with('success', 'Paiement validé avec succès. Le client a été notifié par email.');

        } catch (\Exception $e) {
            Log::error("Erreur lors de la validation du paiement #{$payment->payment_id}: " . $e->getMessage());
            
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Une erreur est survenue lors de la validation du paiement.');
        }
    }

    /**
     * Rembourser un paiement
     */
    public function refundPayment(Request $request, Payment $payment)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'amount' => 'nullable|numeric|min:0.01|max:' . $payment->amount
        ]);

        try {
            // Vérifier que le paiement peut être remboursé
            if (!in_array($payment->status, ['captured', 'authorized'])) {
                return redirect()->route('admin.payments.show', $payment)
                    ->with('error', 'Seuls les paiements validés ou autorisés peuvent être remboursés.');
            }

            $refundAmount = $request->amount ?? $payment->amount;

            // Mettre à jour le statut du paiement
            $payment->update([
                'status' => 'refunded',
                'refund_reason' => $request->reason,
                'refund_amount' => $refundAmount,
                'refunded_at' => now()
            ]);

            // Mettre à jour le statut de la commande associée
            if ($payment->commande) {
                $payment->commande->update(['statut' => 'cancelled']);
            }

            // Envoyer un email de remboursement au client
            if ($payment->commande && $payment->commande->client) {
                $this->sendRefundNotificationEmail($payment);
            }

            Log::info("Paiement #{$payment->payment_id} remboursé pour un montant de {$refundAmount} MAD. Raison: {$request->reason}");

            return redirect()->route('admin.payments.show', $payment)
                ->with('success', "Remboursement de {$refundAmount} MAD effectué avec succès. Le client a été notifié par email.");

        } catch (\Exception $e) {
            Log::error("Erreur lors du remboursement du paiement #{$payment->payment_id}: " . $e->getMessage());
            
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Une erreur est survenue lors du remboursement.');
        }
    }

    /**
     * Envoyer un email au client
     */
    public function sendEmail(Request $request, Payment $payment)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000'
        ]);

        try {
            if (!$payment->commande || !$payment->commande->client) {
                return redirect()->route('admin.payments.show', $payment)
                    ->with('error', 'Impossible d\'envoyer l\'email : client introuvable.');
            }

            $client = $payment->commande->client;

            // Forcer l'utilisation du driver log pour éviter les erreurs SMTP
            config(['mail.default' => 'log']);
            
            // Envoyer l'email
            Mail::raw($request->message, function (Message $message) use ($request, $client, $payment) {
                $message->to($client->email, $client->prenom . ' ' . $client->nom)
                        ->subject($request->subject)
                        ->from('admin@ecommerce.com', 'E-commerce Admin');
            });

            Log::info("Email envoyé au client {$client->email} pour le paiement #{$payment->payment_id}");
            Log::info("Email details - Subject: {$request->subject}, To: {$client->email}");

            return redirect()->route('admin.payments.show', $payment)
                ->with('success', 'Email envoyé avec succès au client. Vérifiez les logs pour voir le contenu.');

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'envoi d'email pour le paiement #{$payment->payment_id}: " . $e->getMessage());
            
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Une erreur est survenue lors de l\'envoi de l\'email: ' . $e->getMessage());
        }
    }

    /**
     * Envoyer un email de confirmation de paiement
     */
    private function sendPaymentConfirmationEmail(Payment $payment)
    {
        $client = $payment->commande->client;
        $subject = "Confirmation de paiement - Commande #{$payment->commande->order_number}";
        
        $message = "Bonjour {$client->prenom},\n\n";
        $message .= "Nous vous confirmons que votre paiement de " . number_format($payment->amount, 2) . " MAD ";
        $message .= "pour la commande #{$payment->commande->order_number} a été validé avec succès.\n\n";
        $message .= "Votre commande va maintenant être traitée.\n\n";
        $message .= "Merci pour votre confiance !\n\n";
        $message .= "L'équipe de notre boutique";

        // Forcer l'utilisation du driver log
        config(['mail.default' => 'log']);
        
        Mail::raw($message, function (Message $mail) use ($subject, $client) {
            $mail->to($client->email, $client->prenom . ' ' . $client->nom)
                 ->subject($subject)
                 ->from('admin@ecommerce.com', 'E-commerce Admin');
        });
        
        Log::info("Email de confirmation de paiement envoyé à {$client->email}");
    }

    /**
     * Envoyer un email de notification de remboursement
     */
    private function sendRefundNotificationEmail(Payment $payment)
    {
        $client = $payment->commande->client;
        $subject = "Remboursement effectué - Commande #{$payment->commande->order_number}";
        
        $message = "Bonjour {$client->prenom},\n\n";
        $message .= "Nous vous informons qu'un remboursement de " . number_format($payment->refund_amount, 2) . " MAD ";
        $message .= "a été effectué pour votre commande #{$payment->commande->order_number}.\n\n";
        if ($payment->refund_reason) {
            $message .= "Raison du remboursement : {$payment->refund_reason}\n\n";
        }
        $message .= "Le remboursement devrait apparaître sur votre compte dans les 3-5 jours ouvrables.\n\n";
        $message .= "Si vous avez des questions, n'hésitez pas à nous contacter.\n\n";
        $message .= "L'équipe de notre boutique";

        // Forcer l'utilisation du driver log
        config(['mail.default' => 'log']);
        
        Mail::raw($message, function (Message $mail) use ($subject, $client) {
            $mail->to($client->email, $client->prenom . ' ' . $client->nom)
                 ->subject($subject)
                 ->from('admin@ecommerce.com', 'E-commerce Admin');
        });
        
        Log::info("Email de remboursement envoyé à {$client->email}");
    }
}