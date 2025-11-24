<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChangePasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('currentPassword', PasswordType::class, [
                'label' => 'Aktuelles Passwort',
                'mapped' => false,  // Not saved in Entity
                'attr' => [
                    'placeholder' => 'Ihr aktuelles Passwort',
                    'autocomplete' => 'current-password',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Bitte geben Sie Ihr aktuelles Passwort ein'
                    ]),
                ],
            ])

            // New password
            ->add('newPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'first_options' => [
                    'label' => 'Neues Passwort',
                    'attr' => [
                        'placeholder' => 'Mindestens 14 Zeichen',
                        'autocomplete' => 'new-password',
                    ]
                ],
                'second_options' => [
                    'label' => 'Neues Passwort wiederholen',
                    'attr' => [
                        'placeholder' => 'Mindestens 14 Zeichen',
                        'autocomplete' => 'new-password',
                    ],
                ],
                'invalid_message' => 'Die Passwörter müssen übereinstimmen',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Bitte geben Sie ein neues Passwort ein',
                    ]),
                    new Length([
                        'min' => 14,
                        'minMessage' => 'Das Passwort muss mindestens {{ limit }} Zeichen lang sein',
                    ]),
                ],
            ])
        ;
    }
}
