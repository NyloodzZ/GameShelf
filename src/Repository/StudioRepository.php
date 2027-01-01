<?php

namespace App\Repository;

use App\Entity\Studio;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Studio>
 */
class StudioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Studio::class);
    }

    // Sans aucune date, la requête renvoie tous les studios
    public function findByDateFondation(?\DateTimeImmutable $debut, ?\DateTimeImmutable $fin): QueryBuilder
    {
        $qb = $this->createQueryBuilder('s')
            ->orderBy('s.nom', 'ASC');

        if ($debut !== null) {
            $qb->andWhere('s.dateFondation >= :start')
                ->setParameter('start', $debut, Types::DATE_IMMUTABLE);
        }

        if ($fin !== null) {
            $qb->andWhere('s.dateFondation <= :end')
                ->setParameter('end', $fin, Types::DATE_IMMUTABLE);
        }

        return $qb;
    }
}
