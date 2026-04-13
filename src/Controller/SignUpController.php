<?php

namespace App\Controller;

use App\Entity\Users;
use App\Repository\UsersRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

class SignUpController extends AbstractController
{
    private $tokenStorage;

    public function __construct(TokenStorageInterface $tokenStorage)
    {
        $this->tokenStorage = $tokenStorage;
    }

    #[Route('/signup', name: 'app_signup', methods: ['GET', 'POST'])]
    public function handleSignUp(
        Request $request,
        UsersRepository $usersRepository,
        UserPasswordHasherInterface $passwordHasher,
        ValidatorInterface $validator,
        CsrfTokenManagerInterface $csrfTokenManager
    ): Response {
        if ($request->isMethod('POST')) {
            // Validate CSRF token
            $token = $request->request->get('_csrf_token');
            if (!$csrfTokenManager->isTokenValid(new CsrfToken('signup', $token))) {
                $this->addFlash('error', 'Invalid security token');
                return $this->redirectToRoute('app_signup');
            }

            $userData = [
                'nom' => trim($request->request->get('nom')),
                'prenom' => trim($request->request->get('prenom')),
                'cin' => trim($request->request->get('cin')),
                'numTlf' => trim($request->request->get('numTlf')),
                'email' => trim($request->request->get('email')),
                'password' => $request->request->get('password'),
                'password_confirm' => $request->request->get('password_confirm'),
            ];

            // Check if user already exists
            if ($usersRepository->userExists($userData['email'], $userData['cin'])) {
                $this->addFlash('error', 'Un utilisateur avec cet email ou CIN existe déjà');
                return $this->redirectToRoute('app_signup');
            }

            // Validate password confirmation
            if ($userData['password'] !== $userData['password_confirm']) {
                $this->addFlash('error', 'Les mots de passe ne correspondent pas');
                return $this->redirectToRoute('app_signup');
            }

            try {
                $user = new Users();
                $user->setNom($userData['nom']);
                $user->setPrenom($userData['prenom']);
                $user->setCin((int)$userData['cin']);
                $user->setNumTlf((int)$userData['numTlf']);
                $user->setEmail($userData['email']);

                // Hash password
                $hashedPassword = $passwordHasher->hashPassword($user, $userData['password']);
                $user->setPassword($hashedPassword);

                // Validate entity
                $violations = $validator->validate($user);
                if (count($violations) > 0) {
                    foreach ($violations as $violation) {
                        $this->addFlash('error', $violation->getMessage());
                    }
                    return $this->redirectToRoute('app_signup');
                }

                // Save user
                $usersRepository->save($user, true);

                // Authenticate the user programmatically
                $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
                $this->tokenStorage->setToken($token);
                $request->getSession()->set('_security_main', serialize($token));

                // Redirect based on email
                if (str_ends_with($userData['email'], '@makogadmin.tn')) {
                    return $this->redirectToRoute('app_dashboard');
                }

                return $this->redirectToRoute('app_home');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur technique est survenue : ' . $e->getMessage());
                error_log($e->getMessage());
            }
        }

        return $this->render('signup/index.html.twig');
    }
}