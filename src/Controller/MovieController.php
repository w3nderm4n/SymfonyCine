<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\TmdbApiService;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'app_movie_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'liste des films',
        ]);
    }

    #[Route('/movie/{id}', name: 'app_movie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'detail du film',
            'id' => $id,
        ]);
    }

    #[Route('/search-movie/{query}', name: 'app_movie_search', methods: ['GET'])]
    public function searchTMDB(string $query): Response
    {
        $tmdb = new TmdbApiService();

        return $this->render(
            'home/home.html.twig',
            [
                'welcomeMessage' => 'salut',
                'list_movies' => $tmdb->searchByName($query)->results,
            ]
        );
    }
    #[Route('/', name: 'Home')]
    public function home(): Response
    {
        // Utilisation du service slug
        $welcomeMessage = 'Bienvenue sur le site de recherche de films !';
        $tmdb = new TmdbApiService();

        // Rendu du template
        // On passe la variable $welcomeMessage au template
        return $this->render(
            'home/home.html.twig',
            [
                'welcomeMessage' => $welcomeMessage,
                'list_movies' => $tmdb->discover()->results,
            ]
        );
    }

    #[Route('/search-movie/info/{query}', name: 'app_movie_info', methods: ['GET'])]
    public function searchIdTMDB(string $query): Response
    {
        $tmdb = new TmdbApiService();


        return $this->render(
            'home/movie_info.html.twig',
            [
                'movie' => $tmdb->searchById($query),
            ]
        );
    }

    #[Route('/movie/new', name: 'app_movie_new', methods: ['GET', 'POST'])]
    public function new(): JsonResponse
    {
        return $this->json([
            'message' => 'ajouter un film',
        ]);
    }

    #[Route('/movie/{id}/edit', name: 'app_movie_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'modifier un film',
            'id' => $id,
        ]);
    }

    #[Route('/movie/{id}', name: 'app_movie_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'supprimer un film',
            'id' => $id,
        ]);
    }
}
