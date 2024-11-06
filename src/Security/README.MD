# Project Symfony - Gestion de la Sécurité

Ce projet Symfony utilise divers composants de sécurité pour gérer l'authentification, la vérification des emails et autres mécanismes de sécurité. Ce document détaille la structure et l'utilisation de chaque composant de sécurité.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer

# Configurez votre base de données et vos services de messagerie dans le fichier .env :

# .env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/db_name?serverVersion=5.7"
MAILER_DSN=smtp://localhost

# Composants de Sécurité

# EmailVerifier
La classe EmailVerifier est utilisée pour envoyer et vérifier les emails de confirmation.

# Méthodes
sendEmailConfirmation(string $verifyEmailRouteName, UserInterface $user, TemplatedEmail $email) : Envoie un email de confirmation.

handleEmailConfirmation(Request $request, UserInterface $user) : Gère la confirmation de l'email à partir de l'URL de confirmation.

# LoginFormAuthenticator
La classe LoginFormAuthenticator est utilisée pour gérer l'authentification des utilisateurs via un formulaire de connexion.

# Méthodes
authenticate(Request $request) : Authentifie l'utilisateur en utilisant les informations fournies dans la requête.

onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName) : Gère la redirection après une authentification réussie.

getLoginUrl(Request $request) : Retourne l'URL de la page de connexion.

# Utilisation
Pour utiliser ces composants de sécurité dans votre application, vous devez configurer votre pare-feu de sécurité et vos routes correspondantes.

# Exemple de configuration de sécurité (config/packages/security.yaml)
yaml
security:
    enable_authenticator_manager: true
    firewalls:
        dev:
            pattern: ^/(_(profiler|wdt)|css|images|js)/
            security: false

        main:
            lazy: true
            provider: app_user_provider
            form_login:
                login_path: login_page
                check_path: login

            logout:
                path: app_logout
                target: home_page

            custom_authenticators:
                - App\Security\LoginFormAuthenticator

    access_control:
        - { path: ^/admin, roles: ROLE_ADMIN }
        - { path: ^/profile, roles: ROLE_USER }

# Exemple d'utilisation pour l'envoi de l'email de confirmation
php
use App\Security\EmailVerifier;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

// Dans votre contrôleur
public function register(Request $request, EmailVerifier $emailVerifier, MailerInterface $mailer)
{
    // Création de l'utilisateur et enregistrement en base de données...

    // Envoi de l'email de confirmation
    $email = (new TemplatedEmail())
        ->from(new Address('noreply@example.com', 'Acme Mail Bot'))
        ->to($user->getEmail())
        ->subject('Please Confirm your Email')
        ->htmlTemplate('emails/confirmation.html.twig');

    $emailVerifier->sendEmailConfirmation('app_verify_email', $user, $email);

    // Redirection ou autre réponse...
}

# Exemple d'utilisation pour la gestion de l'authentification
php
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'login_page')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        // controller can be blank: it will never be called!
        throw new \Exception('Don\'t forget to activate logout in security.yaml');
    }
}