<?php
declare(strict_types=1);

namespace App\Service\Statistics;

use App\Entity\{Copy,Loan};
use Doctrine\ORM\EntityManagerInterface;

final class LibraryStatisticsService
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    /** @return array{loans30:int,copies:int,rotation:float,popular:array,never:array} */
    public function overview(?\DateTimeImmutable $now=null): array
    {
        $now ??= new \DateTimeImmutable();
        $since=$now->modify('-30 days');
        $copies=$this->em->getRepository(Copy::class)->count([]);
        $last30=(int)$this->em->getRepository(Loan::class)->createQueryBuilder('l')
            ->select('COUNT(l.id)')->where('l.borrowedAt >= :since')
            ->setParameter('since',$since)->getQuery()->getSingleScalarResult();
        $conn=$this->em->getConnection();
        $popular=$conn->fetchAllAssociative(
            'SELECT w.title, COUNT(l.id) AS borrow_count
               FROM work w
               LEFT JOIN edition e ON e.work_id=w.id
               LEFT JOIN copy c ON c.edition_id=e.id
               LEFT JOIN loan l ON l.copy_id=c.id
               GROUP BY w.id,w.title HAVING COUNT(l.id)>0
               ORDER BY borrow_count DESC, w.title ASC LIMIT 10'
        );
        $never=$conn->fetchAllAssociative(
            'SELECT w.title FROM work w
               LEFT JOIN edition e ON e.work_id=w.id
               LEFT JOIN copy c ON c.edition_id=e.id
               LEFT JOIN loan l ON l.copy_id=c.id
               GROUP BY w.id,w.title HAVING COUNT(l.id)=0
               ORDER BY w.title ASC LIMIT 20'
        );
        return [
            'loans30'=>$last30,
            'copies'=>$copies,
            'rotation'=>$copies?round($last30/$copies,2):0.0,
            'popular'=>$popular,
            'never'=>$never,
        ];
    }
}
