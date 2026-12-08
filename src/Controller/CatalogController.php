<?php

namespace App\Controller;

use App\Entity\Genre;
use App\Repository\GenreRepository;
use App\Repository\TrackRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CatalogController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(GenreRepository $genreRepo, TrackRepository $trackRepo): Response
    {
        return $this->render('catalog/index.html.twig', [
            'genres' => $genreRepo->findAll(),
            'tracks' => $trackRepo->findAll(),
        ]);
    }

    #[Route('/genre/{id}', name: 'app_genre_show', requirements: ['id' => '\d+'])]
    public function showGenre(Genre $genre): Response
    {
        return $this->render('catalog/genre.html.twig', [
            'genre' => $genre,
        ]);
    }
}