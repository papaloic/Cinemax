<?php

namespace App\Controller\Admin;

use App\Entity\Spectacle;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;

class SpectacleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Spectacle::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            TextField::new('libelle'),
            TextEditorField::new('description'),
            MoneyField::new('prix')
                ->setCurrency('EUR')
                ->setStoredAsCents(false),
            TextField::new('metteur_en_scene'),
            DateTimeField::new('date'),
            TextField::new('salle'),
            IntegerField::new('nombre_de_place'),
            TextField::new('poster'),
            TextField::new('trailer'),
        ];
    }
    
}
