<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\{Work,Edition,Copy,Library};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,Response};
use Symfony\Component\Routing\Attribute\Route;

final class CatalogController extends AbstractController
{
    #[Route('/catalog',name:'app_catalog',methods:['GET'])]
    public function index(EntityManagerInterface $em,Request $request): Response
    {
        $q=trim((string)$request->query->get('q',''));
        $category=(string)$request->query->get('category','');
        $qb=$em->getRepository(Work::class)->createQueryBuilder('w')->orderBy('w.title','ASC')->setMaxResults(100);
        if ($q!=='') { $qb->andWhere('LOWER(w.title) LIKE :q')->setParameter('q','%'.mb_strtolower($q).'%'); }
        if (in_array($category,['book','comic','dvd'],true)) {
            $qb->andWhere('w.category = :category')->setParameter('category',$category);
        }
        return $this->render('catalog/index.html.twig',['works'=>$qb->getQuery()->getResult(),'q'=>$q,'category'=>$category]);
    }

    #[Route('/catalog/{id}',name:'app_work_show',requirements:['id'=>'\d+'],methods:['GET'])]
    public function show(Work $work,EntityManagerInterface $em): Response
    {
        $editions=$em->getRepository(Edition::class)->findBy(['work'=>$work]);
        $copies=[];
        foreach ($editions as $edition) {
            $copies=array_merge($copies,$em->getRepository(Copy::class)->findBy(['edition'=>$edition]));
        }
        return $this->render('catalog/show.html.twig',[
            'work'=>$work,'editions'=>$editions,'copies'=>$copies,
            'libraries'=>$em->getRepository(Library::class)->findAll(),
        ]);
    }
}
