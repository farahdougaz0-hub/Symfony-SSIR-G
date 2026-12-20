<?php

namespace App\Form;

use App\Entity\Entreprise;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotNull;

class EntrepriseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isNew = ($options['data'] ?? null)?->getId() === null;

        $constraints = [
            new File(
                maxSize: '2M',
                maxSizeMessage: 'Le logo ne doit pas dépasser 2 Mo.',
                mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                mimeTypesMessage: 'Logo accepté : JPEG, PNG ou WebP uniquement.',
            ),
        ];
        if ($isNew) {
            array_unshift($constraints, new NotNull(message: 'Le logo est obligatoire.'));
        }

        $builder
            ->add('nom')
            ->add('secteur')
            ->add('ville')
            ->add('description')
            ->add('siteWeb')
            ->add('email')
            ->add('logoFile', FileType::class, [
                'label' => 'Logo (JPEG, PNG ou WebP, 2 Mo max)',
                'mapped' => false,
                'required' => $isNew,
                'constraints' => $constraints,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Entreprise::class]);
    }
}