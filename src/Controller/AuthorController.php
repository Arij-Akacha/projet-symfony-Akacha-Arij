<?php

namespace App\Controller;

use App\Entity\Author;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\AuthorRepository; // ✅ importer ton repository
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Form\AuthorType;

final class AuthorController extends AbstractController
{
    private $authors;

    public function __construct()
    {
        $this->authors = [
            ['id' => 1, 'picture' => '/images/Victor-Hugo.jpg', 'username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com', 'nb_books' => 100],
            ['id' => 2, 'picture' => '/images/william-shakespeare.jpeg', 'username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200],
            ['id' => 3, 'picture' => '/images/Taha_Hussein.jpg', 'username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300],
        ];
    }

    // Afficher le nom de l'auteur
    #[Route('/showAuthor/{name}', name: 'author_name')]
    public function showAuthor($name): Response
    {
        return $this->render('author/show.html.twig', [
            'author_name' => $name,
        ]);
    }

    // Afficher la liste des auteurs
   

    // Recherche d'un auteur par ID
    private function searchById($id)
    {
        foreach ($this->authors as $author) {
            if ($author['id'] == $id) {
                return $author;
            }
        }
        return null;
    }

    #[Route('/authorsList', name: 'author_list')]
    public function listAuthors(AuthorRepository $repository): Response
    {
        // Récupérer tous les auteurs depuis la base de données
        $authors = $repository->findAll();

         $total = 0;
    foreach ($authors as $author) {
        $total += $author->getNbbook();
    }

        return $this->render('author/list.html.twig', [
            'authorsList' => $authors,
            'total' => $total, // <- maintenant Twig connaît 'total'
        ]);
    }

    #[Route('/authorDetails/{id}', name: 'author_details')]
    public function authorDetails(AuthorRepository $repository, int $id): Response
    {
        // Trouver un auteur par ID
        $author = $repository->find($id);

        if (!$author) {
            throw $this->createNotFoundException('Auteur non trouvé');
        }

        return $this->render('author/showAuthor.html.twig', [
            'author' => $author,
        ]);
    }
    #[Route('/getauthorsList', name: 'getauthor_list')]
    public function getlistAuthors(AuthorRepository $authrepo): Response
    {
        // Récupérer tous les auteurs depuis la base de données
        $sql = "select * from Author";
        $authors = $authrepo->findAll();

        return $this->render('author/list.html.twig', [
            'authorsList' => $authors,
        ]);
    }
   #[Route('/addauthor', name: 'addauthor')]
public function addAuthor(EntityManagerInterface $em): Response
{
    $author = new Author();
    $author->setName("abou el kassem el chebbi");
    $author->setEmail("kassem@gmail.com");
    $author->setNbbook(20); // Corrected method name

    $em->persist($author);
    $em->flush();

    return new Response('succès');
}

#[Route('/addAuthorForm', name: 'add_author_form')]
public function addAuthorForm(Request $request, EntityManagerInterface $em): Response
{
    $author = new Author();
    $form = $this->createForm(AuthorType::class, $author);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($author);
        $em->flush();

        return $this->redirectToRoute('author_list');
    }

    return $this->render('author/form.html.twig', [
        'form' => $form->createView(),
    ]);
}

#[Route('/editAuthorForm/{id}', name: 'edit_author_form')]
public function editAuthorForm(Request $request, EntityManagerInterface $em, AuthorRepository $repo, int $id): Response
{
    $author = $repo->find($id);

    if (!$author) {
        throw $this->createNotFoundException('Auteur non trouvé');
    }

    $form = $this->createForm(AuthorType::class, $author);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();

        return $this->redirectToRoute('author_list');
    }

    return $this->render('author/form.html.twig', [
        'form' => $form->createView(),
    ]);
}

#[Route('/deleteAuthor/{id}', name: 'delete_author')]
public function deleteAuthor(EntityManagerInterface $em, AuthorRepository $repo, int $id): Response
{
    $author = $repo->find($id);

    if (!$author) {
        throw $this->createNotFoundException('Auteur non trouvé');
    }

    $em->remove($author);
    $em->flush();

    return $this->redirectToRoute('author_list');
}

}
