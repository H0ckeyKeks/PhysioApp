<?php

namespace App\Form;

use App\Entity\Role;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Check if user already exists (edit mode)
        $isEdit = $options['data']->getId() !== null;

        $builder
            // Use name instead of username because User.php (entity) has a field called name
            // FormType needs to use the same field name as the entity
            ->add('name', TextType::class, [
                'label' => 'Benutzername',
                'attr' => [
                    'placeholder' => 'z.B. Max Mustermann'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Bitte geben Sie einen Benutzernamen ein',
                    ]),
                    new Length([
                        'min' => 3,
                        'minMessage' => 'Der Benutzername muss mindestens {{ limit }} Zeichen lang sein',
                    ]),
                ],
            ])

            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                // Make sure plain passwords are not directly saved in the entity
                'mapped' => false,
                'required' => $isEdit,
                'first_options' => [
                    'label' => 'Passwort',
                    'attr' => [
                        'placeholder' => 'Mindestens 14 Zeichen inkl. Zahlen und Sonderzeichen',
                    ]
                ],
                'second_options' => [
                    'label' => 'Passwort wiederholen',
                    'attr' => [
                        'placeholder' => 'Passwort erneut eingeben'
                    ],
                ],
                'invalid_message' => 'Die Passwörter müssen übereinstimmen',
                'constraints' => $isEdit ? [] : [
                    new NotBlank([
                        'message' => 'Bitte geben Sie ein Passwort ein',
                    ]),
                    new Length([
                        'min' => 14,
                        'minMessage' => 'Das Passwort muss mindestens {{ limit }} Zeichen lang sein',
                    ]),
                ],
                'help'=> $isEdit ? 'Leer lassen, um Passwort nicht zu verändern' : null,
            ])

            // Using EntityType instead of select since EntityType prevents manipulation, validates data
            // EntityType also automatically converts the submitted ID to a Role entity object
            ->add('role', EntityType::class, [
                'class' => Role::class,
                'choice_label' => 'rolename',
                'label' => 'Rolle',
                'placeholder' => 'Bitte wählen ...',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Bitte wählen Sie eine Rolle aus',
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
