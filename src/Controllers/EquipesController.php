<?php

namespace App\Controllers;

use App\Models\Equipe;
use App\Models\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class EquipesController extends RenderController
{
    public function getAllEquipes(Request $request, Response $response): Response
    {
        /** @var User $user */
        $user = $request->getAttribute('user');

        if ($user->getRole() === 'admin') {
            $equipes = Equipe::findAll();
        } else {
            // Modérateur : uniquement son équipe
            $equipe = Equipe::findById((int) $user->getEquipeId());
            $equipes = $equipe !== null ? [$equipe] : [];
        }

        return $this->render($response, 'equipes', [
            'equipes' => $equipes,
        ]);
    }

    public function getEquipeById(Request $request, Response $response, array $args): Response
    {
        /** @var User $user */
        $user = $request->getAttribute('user');
        $id = (int) $args['id'];

        // Modérateur : interdit d'ouvrir une autre équipe
        if ($user->getRole() !== 'admin' && $id !== (int) $user->getEquipeId()) {
            $response->getBody()->write('Accès refusé');
            return $response->withStatus(403);
        }

        $equipe = Equipe::findById($id);

        if ($equipe === null) {
            $response->getBody()->write('Équipe introuvable');
            return $response->withStatus(404);
        }

        return $this->render($response, 'equipe', [
            'equipe' => $equipe,
            'joueurs' => $equipe->getJoueurs(),
            'vignettes' => $equipe->getVignettes(),
        ]);
    }
}
