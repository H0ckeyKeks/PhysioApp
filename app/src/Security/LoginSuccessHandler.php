<?php


namespace App\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;
use Symfony\Component\Routing\RouterInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    private RouterInterface $router;

    public function __construct(RouterInterface $router)
    {
        $this->router = $router;
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): ?Response
    {
        $roles = $token->getRoleNames();

        // Admin
        if (in_array('ROLE_ADMIN', $roles, true)) {
            return new RedirectResponse($this->router->generate('admin_dashboard'));
        }

        // Therapist (may change)
        if (in_array('ROLE_THERAPEUT', $roles, true)) {
            return new RedirectResponse($this->router->generate('overview'));
        }

        // Assistant
        if (in_array('ROLE_ASSISTANT', $roles, true)) {
            return new RedirectResponse($this->router->generate('overview'));
        }

        // Fallback
        return new RedirectResponse($this->router->generate('overview'));
    }
}
