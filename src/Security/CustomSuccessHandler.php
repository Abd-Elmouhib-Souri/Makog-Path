<?php

namespace App\Security;

use App\Entity\Users;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class CustomSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    private $router;

    public function __construct(RouterInterface $router)
    {
        $this->router = $router;
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): RedirectResponse
    {
        $user = $token->getUser();

        // Vérifier si l'utilisateur est une instance de notre entité Users
        if ($user instanceof Users) {
            $email = $user->getEmail();

            // Rediriger les utilisateurs avec @makogadmin.tn vers le dashboard
            if (str_ends_with($email, '@makogadmin.tn')) {
                return new RedirectResponse($this->router->generate('app_dashboard'));
            }
        }

        // Rediriger les autres utilisateurs (ou si l'utilisateur n'est pas une instance de Users) vers la page d'accueil
        return new RedirectResponse($this->router->generate('app_home'));
    }
}