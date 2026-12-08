<?php

namespace App\Middleware;

use App\Models\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class AuthMiddleware implements MiddlewareInterface
{
    public function process(Request $request, RequestHandler $handler): Response
    {
        // Pas de session → on envoie vers la page de connexion
        if (empty($_SESSION['user_id'])) {
            $response = new SlimResponse();
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        $user = User::findById((int) $_SESSION['user_id']);

        // Session présente mais utilisateur introuvable → on déconnecte
        if ($user === null) {
            $_SESSION = [];
            $response = new SlimResponse();
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        // On attache l'utilisateur à la requête pour le contrôleur
        $request = $request->withAttribute('user', $user);

        return $handler->handle($request);
    }
}
