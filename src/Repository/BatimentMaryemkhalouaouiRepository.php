<?php

namespace App\Repository;

use App\Entity\BatimentMaryemkhalouaoui;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class BatimentMaryemkhalouaouiRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BatimentMaryemkhalouaoui::class);
    }
}
