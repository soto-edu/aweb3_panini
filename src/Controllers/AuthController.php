<?php

namespace App\Controllers;

use App\Models\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthController extends RenderController
{
    public function showLogin(Request $request, Response $response): Response
    {
        return $this->render($response, 'login', [
            'erreur' => null,
        ]);
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody() ?? [];
        $email = $data['email'];
        $password = $data['password'];

        $user = User::findByEmail($email);

        if ($user === null || !password_verify($password, $user->getPasswordHash())) {
            return $this->render($response, 'login', [
                'erreur' => 'Email ou mot de passe incorrect.',
            ]);
        }

        $_SESSION['user_id'] = $user->getId();

        return $response
            ->withHeader('Location', '/')
            ->withStatus(302);
    }

    public function logout(Request $request, Response $response): Response
    {
        $_SESSION = [];
        session_destroy();

        return $response
            ->withHeader('Location', '/login')
            ->withStatus(302);
    }
}
