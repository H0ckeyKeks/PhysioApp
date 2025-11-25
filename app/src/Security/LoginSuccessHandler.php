<?php


namespace App\Security;

use App\Entity\User;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;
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
        // Get user that is currently logged in
        $user = $token->getUser();

        // Security: Check if user is instance of our user entity
        if (!$user instanceof User){
            // No user object -> return to standard route
            return new RedirectResponse($this->router->generate('overview'));
        }

        // Check if user needs to change password
        if ($user->isMustChangePassword()){
            return new RedirectResponse($this->router->generate('app_change_password'));
        }

        $roles = $token->getRoleNames();

        // Admin
        if (in_array('ROLE_ADMIN', $roles, true)) {
            return new RedirectResponse($this->router->generate('admin_dashboard'));
        }

        // Therapist (may change)
        if (in_array('ROLE_THERAPIST', $roles, true)) {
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
