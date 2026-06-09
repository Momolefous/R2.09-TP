# TP2 compte rendu des questions

>Mohamed CHIBOUB
BUT RT 
Tiers Temps

### __**Exercice: 1**__
Les question de ce TP se deroulleron dans le controller tp2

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
