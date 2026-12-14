<?php

namespace App\Form;

use App\Entity\Car;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;

class CarType extends ApplicationType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('brand', TextType::class, $this->getConfiguration("Marque", "Ex : Volkswagen"))
            ->add('model', TextType::class, $this->getConfiguration("Modèle", "Ex : Golf 8"))
            ->add('coverImage', UrlType::class, $this->getConfiguration("Image de couverture (URL)", "https://exemple.com/voiture.jpg"))
            ->add('km', IntegerType::class, $this->getConfiguration("Kilométrage", "Ex : 54000"))
            ->add('price', MoneyType::class, $this->getConfiguration("Prix", "Ex : 18900"))
            ->add('owners', IntegerType::class, $this->getConfiguration("Nombre de propriétaires", "Ex : 1"))
            ->add('engineSize', IntegerType::class, $this->getConfiguration("Cylindrée (cm³)", "Ex : 1498"))
            ->add('power', IntegerType::class, $this->getConfiguration("Puissance (ch)", "Ex : 130"))
            ->add('fuel', ChoiceType::class, [
                'label' => "Carburant",
                'choices' => array_combine(Car::FUELS, Car::FUELS),
                'placeholder' => "Choisir un carburant",
            ])
            ->add('year', IntegerType::class, $this->getConfiguration("Année de mise en circulation", "Ex : 2021"))
            ->add('transmission', ChoiceType::class, [
                'label' => "Transmission",
                'choices' => array_combine(Car::TRANSMISSIONS, Car::TRANSMISSIONS),
                'placeholder' => "Choisir une transmission",
            ])
            ->add('description', TextareaType::class, $this->getConfiguration("Description", "Décrivez la voiture (état, historique, entretien...)"))
            ->add('options', TextareaType::class, $this->getConfiguration("Options", "Ex : GPS, caméra de recul...", [
                'required' => false,
            ]))
            ->add('images', CollectionType::class, [
            'entry_type' => ImageType::class,
            'allow_add' => true,
            'allow_delete' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Car::class,
        ]);
    }
}