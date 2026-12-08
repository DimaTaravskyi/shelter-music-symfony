<?php

namespace App\Controller;

use App\Repository\GenreRepository;
use App\Repository\TrackRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class ApiController extends AbstractController
{
    #[Route('/tracks', name: 'api_tracks', methods: ['GET'])]
    public function tracks(Request $request, GenreRepository $genreRepo, TrackRepository $trackRepo): JsonResponse
    {
        $genreName = $request->query->get('genre');

        if ($genreName === null || $genreName === '') {
            $genres = array_map(
                static fn($g) => ['id' => $g->getId(), 'name' => $g->getName(), 'tracks_count' => $g->getTracks()->count()],
                $genreRepo->findAll()
            );

            return $this->json([
                'project' => 'Shelter of Music API (Symfony 7)',
                'genres'  => $genres,
                'hint'    => 'Додайте ?genre=LO-FI для отримання треків жанру',
            ]);
        }

        $genre = $genreRepo->findOneBy(['name' => $genreName]);

        if ($genre === null) {
            return $this->json([
                'error'  => "Жанр «{$genreName}» не знайдено",
                'genre'  => null,
                'tracks' => [],
            ], 404);
        }

        $tracks = [];
        foreach ($genre->getTracks() as $track) {
            $tracks[] = [
                'id'       => $track->getId(),
                'title'    => $track->getTitle(),
                'artist'   => $track->getArtist(),
                'file'     => $track->getAudioFile(),
                'duration' => $track->getDurationSeconds(),
            ];
        }

        return $this->json([
            'genre'  => $genre->getName(),
            'count'  => count($tracks),
            'tracks' => $tracks,
        ]);
    }
}