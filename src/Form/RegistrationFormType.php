<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'help' => '2 caractères minimum.',
                'attr' => ['minlength' => 2, 'maxlength' => 255, 'autocomplete' => 'family-name'],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'help' => '2 caractères minimum.',
                'attr' => ['minlength' => 2, 'maxlength' => 255, 'autocomplete' => 'given-name'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse e-mail',
                'help' => 'Exemple : prenom.nom@exemple.com. Elle vous servira à vous connecter.',
                'attr' => ['maxlength' => 180, 'autocomplete' => 'email'],
            ])
            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'help' => 'Facultatif. 8 à 20 caractères : chiffres, « + » et espaces.',
                'attr' => [
                    'pattern' => '[0-9+\s]{8,20}',
                    'title' => '8 à 20 caractères : chiffres, + et espaces',
                    'maxlength' => 20,
                    'autocomplete' => 'tel',
                ],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'invalid_message' => 'Les mots de passe ne sont pas identiques.',
                'first_options' => [
                    'label' => 'Mot de passe',
                    'help' => '8 caractères minimum, avec au moins une lettre et un chiffre.',
                    'attr' => [
                        'autocomplete' => 'new-password',
                        'minlength' => 8,
                        'maxlength' => 4096,
                        'pattern' => '(?=.*[A-Za-z])(?=.*\d).{8,}',
                        'title' => '8 caractères minimum, avec au moins une lettre et un chiffre',
                        'data-password-rules' => '1',
                    ],
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'help' => 'Saisissez à nouveau exactement le même mot de passe.',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir un mot de passe.'),
                    new Length(min: 8, max: 4096, minMessage: 'Au moins {{ limit }} caractères.'),
                    new Regex(pattern: '/^(?=.*[A-Za-z])(?=.*\d).+$/', message: 'Au moins une lettre et un chiffre.'),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'label' => "J'accepte les conditions d'utilisation",
                'constraints' => [new IsTrue(message: 'Vous devez accepter les conditions.')],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => User::class]);
    }
}
