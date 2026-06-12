# TP2 compte rendu des questions

>Mohamed CHIBOUB
BUT RT 
Tiers Temps

### __**Exercice: 1**__
Les question de ce TP se deroulleron dans le controller tp2 route /t/p2

1-1)
On aura comme table


1-2)

Universite
 - id int (PK)
 - nom str
 - Logo str

IUT
 - id int (PK)
 - ville str
 - logo str
 - Universite (ManyTomany) --
 
Formation
 - id int (PK)
 - name str
 - intitule str 
 - logo str

IUTFormation
- id int  (PK)
- iut (FK) 
- formation (FK)


on fait la migration :
```
docker-compose exec php php bin/console doctrine:migration:migrate
```


on ajoute des variable :
```
     #[Route('/create', name: 'app_t_p1_ex1_q1')]
 public function create_product(ManagerRegistry $doctrine): Response
    {
        $entityManager = $doctrine->getManager();

        $product = new Universite();
        $product->setNom('Keyboard');
        $product->setLogo('test.png');
        //$product->setDescription('Ergonomic and stylish!');

        // tell Doctrine you want to (eventually) save the Product (no queries yet)
        $entityManager->persist($product);

        // actually executes the queries (i.e. the INSERT query)
        $entityManager->flush();

        return new Response('Saved new university with id '.$product->getId());
    }


}
```


```

