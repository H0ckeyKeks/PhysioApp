<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\Room;
use App\Entity\Therapist;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $appointment = $options['appointment'] ?? null;

        $builder
            ->add('title', TextType::class, [
                'label' => 'Titel',
                'required' => true,
                'data' => $appointment ? $appointment->getTitle() : null, // Only to be set if appointment already exists
                'attr' => ['class' => 'form-control']
            ])
            ->add('therapist', EntityType::class, [
                'class' => Therapist::class,
                'choice_label' => 'user.name',
                'label' => 'Therapeut',
                // 'data' => $appointment ? $appointment->getTherapist() : null,
                'attr' => ['class' => 'form-control']
            ])
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'choice_label' => function(Patient $patient) {
                    return $patient->getSurname() . ', ' . $patient->getName();
                },
                'label' => 'Patient',
                // 'data' => $appointment ? $appointment->getPatient() : null,
                'attr' => ['class' => 'form-control']
            ])
            ->add('room', EntityType::class, [
                'class' => Room::class,
                'choice_label' => function(Room $room) {
                    return $room->getLabel();
                },
                'label' => 'Raum',
                // 'data' => $appointment ? $appointment->getRoom() : null,
                'attr' => ['class' => 'form-control']
            ])
            ->add('start', DateTimeType::class, [
                'label' => 'Start',
                'widget' => 'single_text',
                'data' => $appointment ? $appointment->getStart() : null,
                'attr' => ['class' => 'form-control']
            ])
            ->add('end', DateTimeType::class, [
                'label' => 'Ende',
                'widget' => 'single_text',
                'data' => $appointment ? $appointment->getEnd() : null,
                'attr' => ['class' => 'form-control']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Beschreibung',
                'required' => false,
                'data' => $appointment ? $appointment->getDescription() : null,
                'attr' => ['class' => 'form-control', 'rows' => 4]
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'data' => $appointment ? $appointment->getStatus() : 'geplant',
                'choices' => [
                    'Geplant' => 'geplant',
                    'Bestätigt' => 'bestätigt',
                    'Abgesagt' => 'abgesagt',
                    'Durchgeführt' => 'durchgeführt',
                    'Verschoben' => 'verschoben',
                    'Abgerechnet' => 'abgerechnet',
                ],
                'attr' => ['class' => 'form-control']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'appointment' => null,
        ]);
    }
}
