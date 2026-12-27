<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Psr\Log\LoggerInterface;
use App\Repository\UserEntityRepository;
use App\Entity\UserEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use Throwable;
use DateTimeImmutable;

class AuthController extends AbstractController
{
    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request, 
        UserEntityRepository $userRepository, 
        EntityManagerInterface $entityManager, 
        LoggerInterface $logger, 
        ValidatorInterface $validator, 
        UserPasswordHasherInterface $passwordHasher,
        CsrfTokenManagerInterface $csrfTokenManager,
        VerifyEmailHelperInterface $verifyEmailHelper,
        MailerInterface $mailer
        ): Response
    {
        try {
             if($request->getMethod() === 'POST'){

                $data = $request->getPayload();
                $name = $data->get('name', '');
                $email = $data->get('email', '');
                $phoneNumber = $data->get('phone_number', '');
                $password = $data->get('password', '');
                $confirmPassword = $data->get('confirm_password', '');
                $timeZone = $data->get('timezone', '');
                $csrfToken = $data->get('csrf_token', '');

                if (!$csrfTokenManager->isTokenValid(new CsrfToken('register', $csrfToken))) {
                    return $this->json(['error' => 'Invalid session. Reload the page and try again.'], 403);
                }

                $fields = ['name' => $name, 'email' => $email, 'phone' => $phoneNumber, 'password' => $password, 'time_zone' => $timeZone];
                foreach ($fields as $field => $value) {
                    if (!isset($value) || !is_string($value) || trim($value) === '') {
                        return $this->json(['error' => "Missing or invalid field: $field"], 400);
                    }
                }

                if ($userRepository->findOneBy(['email' => $email])) {
                    return $this->json(['error' => 'Email already registered.'], 409);
                }

                $errors = $validator->validate($data);
                if(count($errors) > 0){
                    $errorMessages = [];
                    foreach ($errors as $error) {
                        $errorMessages[] = $error->getMessage();
                    }
                    return new JsonResponse(['errors' => $errorMessages], 422);
                }

                if($password !== $confirmPassword){
                    return $this->json(['error' => 'Passwords do not match'], 400);
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return $this->json(['error' => 'Please enter a valid email address.'], 400);
                }

                $id = uniqid();
                $timeStamp = new DateTimeImmutable();

                $user = new UserEntity();
                $id = $user->setId($id);
                $name = $user->setName($name);
                $email = $user->setEmail($email);
                $phoneNumber = $user->setPhoneNumber($phoneNumber);
                $password = $user->setPassword($passwordHasher->hashPassword($user, $password));
                $role = $user->setRole('ROLE_USER');
                $status = $user->setStatus('active');
                $timeZone = $user->setTimeZone($timeZone);
                $createdAt = $user->setCreatedAt($timeStamp);
                $updatedAt = $user->setUpdatedAt($timeStamp);  
                
                $entityManager->persist($user);
                $entityManager->flush($user);

                $this->json(['message' => 'User registered successfully'], 201);
                $signature = $verifyEmailHelper->generateSignature(
                    'app_verify_email',
                    $user->getId(),
                    $user->getEmail(),
                    ['id' => $user->getId()],
                );

                $email = (new TemplatedEmail())
                    ->from(new Address('adekelvin369@gmail.com', 'WishSpark'))
                    ->to($user->getEmail())
                    ->subject('Verify your WishSpark email')
                    ->text("Verify your email using this link:\n\n" . $signature->getSignedUrl() . "\n\nThis link will expire in 10minutes.");

                $mailer->send($email);

                return $this->json(['message' => 'Check your email for a verification link.'], 201);

                return $this->redirectToRoute('app_login');

            }
            
        } catch (\Throwable $e) {
            $logger->error('Registration failed: ', ['Exception' => $e->getMessage()]);
            return $this->json(['error' => 'Registration failed, Try again'], 400);
        }   

        return $this->render('auth/register.html.twig', [  
            'timezones' => \DateTimeZone::listIdentifiers()
            
        ]);
    }

    #[Route('/verify-email', name: 'app_verify_email')]
    public function verifyUserEmail(Request $request, UserEntityRepository $userRepository, EntityManagerInterface $entityManager, VerifyEmailHelperInterface $verifyEmailHelper): Response
    {
        $id = $request->query->get('id');
        $user = is_string($id) ? $userRepository->find($id) : null;

        if(!$user){
            return $this->json(['error' => 'User not found'], 404);
        }

         try {
            $verifyEmailHelper->validateEmailConfirmationFromRequest(
                $request,
                (string) $user->getId(),
                (string) $user->getEmail(),
            );
        } catch (VerifyEmailExceptionInterface) {
            return new Response('Verification link is invalid or expired.', 400);
        }

        $user->setIsVerified(true);
        $entityManager->flush();

        return $this->redirectToRoute('app_login');

    }

    #[Route('/login', name: 'app_login')]
    public function login(): Response
    {
        return $this->render('auth/login.html.twig');
    }

    #[Route('/forgot-password', name: 'app_forgot_password')]
    public function forgotPassword(): Response
    {
        return $this->render('auth/passwordRecovery.html.twig');
    }

    #[Route('/password-reset', name: 'app_password_reset')]
    public function passwordReset(): Response
    {
        return $this->render('auth/passwordReset.html.twig');
    }
}
