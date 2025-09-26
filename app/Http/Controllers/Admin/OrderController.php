<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index()
    {
        try {
            $orders = Commande::with(['client', 'lignesCommande.produit'])
                ->orderBy('placed_at', 'desc')
                ->paginate(15);
        } catch (\Exception $e) {
            $orders = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                15,
                1,
                ['path' => request()->url(), 'pageName' => 'page']
            );
        }
        
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Commande $order)
    {
        $order->load(['client', 'lignesCommande.produit', 'payments']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Commande $order)
    {
        $request->validate([
            'statut' => 'required|in:pending,paid,processing,shipped,delivered,cancelled,returned',
        ]);

        $order->update(['statut' => $request->statut]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Statut de la commande mis à jour avec succès.');
    }

    public function filter(Request $request)
    {
        $query = Commande::with(['client', 'lignesCommande.produit']);

        if ($request->filled('status')) {
            $query->where('statut', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('placed_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('placed_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('placed_at', 'desc')->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Générer une facture PDF
     */
    public function generateInvoice(Commande $order)
    {
        $order->load(['client', 'lignesCommande.produit', 'payments']);
        
        // Données pour la facture
        $invoiceData = [
            'order' => $order,
            'company' => [
                'name' => 'ElectroShop',
                'address' => '123 Avenue Mohammed V',
                'city' => 'Casablanca, 20000',
                'phone' => '+212 5 22 12 34 56',
                'email' => 'contact@electroshop.com'
            ],
            'invoice_number' => 'FACT-' . $order->order_number,
            'invoice_date' => now()->format('d/m/Y'),
        ];

        try {
            $pdf = Pdf::loadView('admin.orders.invoice', $invoiceData);
            return $pdf->download('facture-' . $order->order_number . '.pdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la génération de la facture : ' . $e->getMessage());
        }
    }

    /**
     * Envoyer un email de confirmation
     */
    public function sendEmail(Request $request, Commande $order)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'email_type' => 'required|in:confirmation,shipped,delivered,custom'
        ]);

        $order->load(['client', 'lignesCommande.produit']);

        try {
            // Préparer les données pour l'email
            $emailData = [
                'order' => $order,
                'subject' => $request->subject,
                'messageContent' => $request->message, // Renommer pour éviter le conflit
                'email_type' => $request->email_type
            ];

            // Envoyer l'email
            Mail::send('admin.emails.order-notification', $emailData, function ($mailMessage) use ($order, $request) {
                $mailMessage->to($order->client->email, $order->client->prenom . ' ' . $order->client->nom)
                        ->subject($request->subject);
            });

            return redirect()->back()->with('success', 'Email envoyé avec succès à ' . $order->client->email);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'envoi de l\'email : ' . $e->getMessage());
        }
    }

    /**
     * Afficher le formulaire d'envoi d'email
     */
    public function showEmailForm(Commande $order)
    {
        $order->load(['client', 'lignesCommande.produit']);
        
        // Templates d'emails prédéfinis
        $emailTemplates = [
            'confirmation' => [
                'subject' => 'Confirmation de votre commande #' . $order->order_number,
                'message' => 'Bonjour ' . $order->client->prenom . ',\n\nNous vous confirmons la réception de votre commande #' . $order->order_number . '.\n\nVotre commande est en cours de traitement et vous recevrez un email dès qu\'elle sera expédiée.\n\nMerci pour votre confiance !'
            ],
            'shipped' => [
                'subject' => 'Votre commande #' . $order->order_number . ' a été expédiée',
                'message' => 'Bonjour ' . $order->client->prenom . ',\n\nExcellente nouvelle ! Votre commande #' . $order->order_number . ' a été expédiée.\n\nVous devriez la recevoir dans les 2-3 jours ouvrés.\n\nMerci pour votre patience !'
            ],
            'delivered' => [
                'subject' => 'Livraison confirmée - Commande #' . $order->order_number,
                'message' => 'Bonjour ' . $order->client->prenom . ',\n\nNous espérons que vous êtes satisfait de votre commande #' . $order->order_number . '.\n\nN\'hésitez pas à nous faire part de votre avis ou à nous contacter si vous avez des questions.\n\nÀ bientôt !'
            ]
        ];

        return view('admin.orders.send-email', compact('order', 'emailTemplates'));
    }
}