# Project Symfony - Services

Ce projet Symfony utilise divers services pour gérer les fonctionnalités spécifiques de l'application. Ce document détaille la structure et l'utilisation de chaque service.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer

# Configurez votre base de données et vos services de paiement dans le fichier .env :

# .env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/db_name?serverVersion=5.7"
MAILER_DSN=smtp://localhost
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_CLIENT_SECRET=your_client_secret

# Services
# EmailHistoryService
Le service EmailHistoryService est utilisé pour gérer l'historique des emails envoyés aux utilisateurs.

# Méthodes
saveEmail($userEmail, $content) : Sauvegarde un email envoyé à un utilisateur.

getEmailsByUser($userEmail) : Récupère tous les emails envoyés à un utilisateur spécifique.

getAllEmails() : Récupère tous les emails envoyés.

# PayPalService
Le service PayPalService est utilisé pour gérer les paiements via PayPal.

# Méthodes
createOrder($amount) : Crée une commande PayPal avec un montant spécifié.

executePayment($orderId) : Exécute le paiement d'une commande PayPal.

# Utilisation

## Exemple d'utilisation pour EmailHistoryService
Pour utiliser ce service dans votre contrôleur ou autre service, vous pouvez l'injecter et l'utiliser comme suit :

php
use App\Service\EmailHistoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class EmailController extends AbstractController
{
    private $emailHistoryService;

    public function __construct(EmailHistoryService $emailHistoryService)
    {
        $this->emailHistoryService = $emailHistoryService;
    }

    public function sendEmail()
    {
        // Logique d'envoi de l'email...
        $this->emailHistoryService->saveEmail('user@example.com', 'Contenu de l\'email');
    }
}
## Exemple d'utilisation pour PayPalService
Pour utiliser ce service dans votre contrôleur ou autre service, vous pouvez l'injecter et l'utiliser comme suit :

php
use App\Service\PayPalService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends AbstractController
{
    private $payPalService;

    public function __construct(PayPalService $payPalService)
    {
        $this->payPalService = $payPalService;
    }

    public function createPayment(): Response
    {
        $order = $this->payPalService->createOrder(50.00);
        return $this->redirect($order->links[1]->href); // Rediriger vers PayPal pour finaliser le paiement
    }

    public function executePayment($orderId): Response
    {
        $result = $this->payPalService->executePayment($orderId);
        // Logique après l'exécution du paiement...
    }
}